<?php

namespace Timber\WpI18nTwig\Utils;

use ReflectionClass;
use Timber\WpI18nTwig\Twig\NodeVisitor\TranslationNodeVisitor;
use Timber\WpI18nTwig\Twig\StubbedEnvironment;
use Timber\WpI18nTwig\TwigCodeExtractor;
use Twig\Lexer;
use Twig\Source;
use Twig\Token;
use WP_CLI\I18n\PhpFunctionsScanner;

class TwigFunctionsScanner extends PhpFunctionsScanner {

	protected $functions = [];

	public function __construct( $code ) {
		$twig = new StubbedEnvironment();

		if ( ! class_exists( 'Twig\i18nLexer' ) ) {
			// Dirty hack to make all lexer methods/properties public and grab Twig comments.
			$lexer_ref  = new ReflectionClass( Lexer::class );
			$lexer_path = $lexer_ref->getFileName();
			$lexer_code = file_get_contents( (string) $lexer_path );
			if ( false === $lexer_code ) {
				throw new \RuntimeException( 'Could not read Twig Lexer source code.' );
			}
			$lexer_code = str_replace( '<?php', '', $lexer_code );
			$lexer_code = preg_replace( '/(private) (\$[a-zA-Z]+|function)/m', 'public $2', $lexer_code );
			$lexer_code = str_replace( 'class Lexer', 'class i18nLexer extends Lexer', (string) $lexer_code );

			// @codingStandardsIgnoreStart
			eval( $lexer_code );
		}

		$lexer = new class($twig) extends \Twig\i18nLexer {
			/**
			 * @var list<array{
			 *   'comment': string,
			 *   'lineno': int,
			 *   'line': int,
			 *   'token': int
			 * }>
			 */
			private $comments = [];

			/**
			 * The comments found, each with the lines it starts and ends on and the index
			 * of the token that follows it.
			 *
			 * @return list<array{
			 *   'comment': string,
			 *   'lineno': int,
			 *   'line': int,
			 *   'token': int
			 * }>
			 */
			public function getComments(): array {
				return $this->comments;
			}

			/**
			 * The tokens of the last template lexed.
			 *
			 * @return list<Token>
			 */
			public function getTokens(): array {
				return $this->tokens;
			}

			/**
			 * Collect the comment Twig just lexed.
			 *
			 * Variadic on purpose: Twig 3.29 added an `$isDocumentation` argument to
			 * `lexComment()`, and a declaration mismatch here is a fatal error rather
			 * than something that can be caught and worked around. Letting Twig do the
			 * lexing also keeps the comment syntax its business, not ours.
			 *
			 * @param mixed ...$args
			 */
			public function lexComment( ...$args ): void {
				$lineno = $this->lineno;
				$start  = $this->cursor;

				parent::lexComment( ...$args );

				// Twig moved the cursor past the closing tag, so drop it back off.
				$raw     = substr( $this->code, $start, $this->cursor - $start );
				$end     = strrpos( $raw, $this->options['tag_comment'][1] );
				$comment = false === $end ? $raw : substr( $raw, 0, $end );
				// Counted up to the closing tag: `-#}` also swallows the line breaks after it.
				$end_line = $lineno + substr_count( $comment, "\n" );

				// Drop the marker of `-#}`, `~#}` or `##}`, but only when it touches the
				// closing tag: in `e.g. - #}` the dash belongs to the comment.
				$comment = (string) preg_replace( '/[-~#]\z/', '', $comment );
				// Before Twig 3.29, `{##` is lexed as `{#` followed by a `#`.
				$comment = (string) preg_replace( '/\A#/', '', $comment );

				$this->comments[] = [
					'comment' => trim( $comment ),
					'lineno'  => $lineno,
					'line'    => $end_line,
					'token'   => count( $this->tokens ),
				];
			}
		};
		// @codingStandardsIgnoreEnd

		$twig->setLexer( $lexer );

		$visitor = new TranslationNodeVisitor();
		$twig->addNodeVisitor( $visitor );
		$token_stream = $twig->tokenize( new Source( $code, '' ) );
		// Comments are available only after tokenization
		$visitor->setCalls( $this->getCalls( $lexer->getTokens(), $lexer->getComments() ) );
		$twig->parse( $token_stream );
		$this->functions = $visitor->getFunctions();
	}

	/**
	 * Finds the translation function calls in the tokens, in source order, with the
	 * comments that apply to each.
	 *
	 * Twig nodes only know their line, so whether a comment comes before or after a
	 * call on the same line can only be told from the tokens. A comment applies to the
	 * calls that come after it, on the line the comment ends on or the next one.
	 *
	 * @param list<Token> $tokens
	 * @param list<array{
	 *   'comment': string,
	 *   'lineno': int,
	 *   'line': int,
	 *   'token': int
	 * }> $comments
	 * @return list<array{
	 *   'name': string,
	 *   'line': int,
	 *   'comments': list<array{'comment': string, 'lineno': int}>
	 * }>
	 */
	private function getCalls( array $tokens, array $comments ): array {
		$function_names = array_keys( TwigCodeExtractor::$options['functions'] );
		$calls          = [];

		foreach ( $tokens as $index => $token ) {
			if (
				! $token->test( Token::NAME_TYPE, $function_names )
				|| ! isset( $tokens[ $index + 1 ] )
				|| ! $this->isPunctuation( $tokens[ $index + 1 ], [ '(' ] )
				// `x|__` is a filter and `x.__()` a method, not function calls.
				|| ( isset( $tokens[ $index - 1 ] ) && $this->isPunctuation( $tokens[ $index - 1 ], [ '|', '.' ] ) )
			) {
				continue;
			}

			$line          = $token->getLine();
			$call_comments = [];
			foreach ( $comments as $comment ) {
				if ( $comment['token'] <= $index && in_array( $line, [ $comment['line'], $comment['line'] + 1 ], true ) ) {
					$call_comments[] = [
						'comment' => $comment['comment'],
						'lineno'  => $comment['lineno'],
					];
				}
			}

			$calls[] = [
				'name'     => (string) $token->getValue(),
				'line'     => $line,
				'comments' => $call_comments,
			];
		}

		return $calls;
	}

	/**
	 * Twig lexes `(`, `|` and `.` as punctuation up to 3.20 and as operators since.
	 *
	 * @param list<string> $values
	 */
	private function isPunctuation( Token $token, array $values ): bool {
		return $token->test( Token::PUNCTUATION_TYPE, $values ) || $token->test( Token::OPERATOR_TYPE, $values );
	}

	/**
	 * {@inheritdoc}
	 */
	public function getFunctions( array $constants = [] ) {
		return array_map( [ $this, 'convertComments' ], $this->functions );
	}

	/**
	 * Convert comments to ParsedComment objects.
	 *
	 * @param array $func
	 * @return array
	 */
	private function convertComments( array $func ) {
		if ( ! isset( $func[3] ) ) {
			return $func;
		}

		foreach ( $func[3] as $k => $extracted_comment ) {
			$comment = $this->parsePhpComment( $extracted_comment['comment'], $extracted_comment['lineno'] );
			unset( $func[3][ $k ] );
			if ( $comment ) {
				// Get the last valid comment.
				$func[3][0] = $comment;
			}
		}

		return $func;
	}
}
