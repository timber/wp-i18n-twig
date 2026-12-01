<?php

namespace Timber\WpI18nTwig\Utils;

use Gettext\Scanner\FunctionsScannerInterface;
use Gettext\Scanner\ParsedFunction;
use ReflectionClass;
use Timber\WpI18nTwig\Twig\NodeVisitor\TranslationNodeVisitor;
use Timber\WpI18nTwig\Twig\StubbedEnvironment;
use Twig\Lexer;
use Twig\Source;

/**
 * Finds translation function calls and the comments next to them in Twig templates.
 */
class TwigFunctionsScanner implements FunctionsScannerInterface {

	/**
	 * @var list<string>
	 */
	protected $valid_functions;

	/**
	 * @param list<string> $valid_functions Names of the functions to look for.
	 */
	public function __construct( array $valid_functions ) {
		$this->valid_functions = $valid_functions;
	}

	/**
	 * {@inheritdoc}
	 *
	 * @return ParsedFunction[]
	 */
	public function scan( string $code, string $filename ): array {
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
			 *   'lineno': int
			 * }>
			 */
			private $comments = [];

			/**
			 * @return list<array{
			 *   'comment': string,
			 *   'lineno': int
			 * }>
			 */
			public function getComments(): array {
				return $this->comments;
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

				// Drop the marker of `-#}`, `~#}` or `##}`, but only when it touches the
				// closing tag: in `e.g. - #}` the dash belongs to the comment.
				$comment = (string) preg_replace( '/[-~#]\z/', '', $comment );
				// Before Twig 3.29, `{##` is lexed as `{#` followed by a `#`.
				$comment = (string) preg_replace( '/\A#/', '', $comment );

				$this->comments[] = [
					'comment' => trim( $comment ),
					'lineno'  => $lineno,
				];
			}
		};
		// @codingStandardsIgnoreEnd

		$twig->setLexer( $lexer );

		$visitor = new TranslationNodeVisitor( $this->valid_functions );
		$twig->addNodeVisitor( $visitor );
		$token_stream = $twig->tokenize( new Source( $code, $filename ) );
		// Comments are available only after tokenization
		$visitor->setComments( $lexer->getComments() );
		$twig->parse( $token_stream );

		$functions = [];

		foreach ( $visitor->getFunctions() as $function ) {
			$parsed = new ParsedFunction( $function['name'], $filename, $function['line'] );

			foreach ( $function['arguments'] as $argument ) {
				$parsed->addArgument( $argument );
			}

			foreach ( $function['comments'] as $comment ) {
				$parsed->addComment( $comment['comment'] );
			}

			$functions[] = $parsed;
		}

		return $functions;
	}
}
