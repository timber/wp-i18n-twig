<?php

namespace Timber\WpI18nTwig\Twig\NodeVisitor;

use ArrayIterator;
use Twig\Environment;
use Twig\Node\Expression\ConstantExpression;
use Twig\Node\Expression\FunctionExpression;
use Twig\Node\Node;
use Twig\NodeVisitor\AbstractNodeVisitor;

// @phpstan-ignore class.extendsDeprecatedClass
final class TranslationNodeVisitor extends AbstractNodeVisitor {

	/**
	 * @var list<string>
	 */
	private $valid_functions;

	/**
	 * @var list<array{
	 *   'name': string,
	 *   'line': int,
	 *   'arguments': list<mixed>,
	 *   'comments': list<string>
	 * }>
	 */
	private $functions = [];

	/**
	 * @var array<int, array{
	 *   'name': string,
	 *   'line': int,
	 *   'comments': list<string>
	 * }>
	 */
	private $calls = [];

	/**
	 * @param list<string> $valid_functions Names of the functions to look for.
	 */
	public function __construct( array $valid_functions ) {
		$this->valid_functions = $valid_functions;
	}

	/**
	 * The translation function calls found in the tokens, in source order, with the
	 * comments that apply to each.
	 *
	 * @param list<array{
	 *   'name': string,
	 *   'line': int,
	 *   'comments': list<string>
	 * }> $calls
	 */
	public function setCalls( array $calls ) {
		$this->calls = $calls;
	}

	/**
	 * The translation function calls found so far.
	 *
	 * Arguments keep their position. Those that are not a literal are `null`, as
	 * gettext's PHP scanner reports them.
	 *
	 * @return list<array{
	 *   'name': string,
	 *   'line': int,
	 *   'arguments': list<mixed>,
	 *   'comments': list<string>
	 * }>
	 */
	public function getFunctions(): array {
		return $this->functions;
	}

	protected function doEnterNode( Node $node, Environment $env ): Node {
		if (
			$node instanceof FunctionExpression
			&& in_array( $node->getAttribute( 'name' ), $this->valid_functions, true )
		) {
			// Taken before the argument check, so that every call uses up its own entry.
			$comments       = $this->takeComments( (string) $node->getAttribute( 'name' ), $node->getTemplateLine() );
			$node_arguments = $node->getNode( 'arguments' );

			if ( $node_arguments->getIterator() instanceof ArrayIterator && $node_arguments->getIterator()->current() instanceof ConstantExpression ) {
				$arguments = [];
				$index     = 0;
				while ( $node_arguments->hasNode( (string) $index ) ) {
					$argument    = $node_arguments->getNode( (string) $index );
					$arguments[] = $argument instanceof ConstantExpression ? $argument->getAttribute( 'value' ) : null;
					++$index;
				}

				$this->functions[] = [
					'name'      => (string) $node->getAttribute( 'name' ),
					'line'      => $node->getTemplateLine(),
					'arguments' => $arguments,
					'comments'  => $comments,
				];
			}
		}

		return $node;
	}

	protected function doLeaveNode( Node $node, Environment $env ): Node {
		return $node;
	}

	public function getPriority(): int {
		return 0;
	}

	/**
	 * Takes the comments of the first call not yet visited with this name and line.
	 *
	 * Nodes are visited in source order, so the n-th call to a function on a line is
	 * the n-th one found in the tokens.
	 *
	 * @return list<string>
	 */
	private function takeComments( string $name, int $line ): array {
		foreach ( $this->calls as $index => $call ) {
			if ( $call['name'] === $name && $call['line'] === $line ) {
				unset( $this->calls[ $index ] );
				return $call['comments'];
			}
		}
		return [];
	}
}
