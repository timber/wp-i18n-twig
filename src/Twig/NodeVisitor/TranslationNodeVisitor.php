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
	 *   'comments': list<array{'comment': string, 'lineno': int}>
	 * }>
	 */
	private $functions = [];

	/**
	 * @var list<array{
	 *   'comment': string,
	 *   'lineno': int
	 * }>
	 */
	private $comments = [];

	/**
	 * @param list<string> $valid_functions Names of the functions to look for.
	 */
	public function __construct( array $valid_functions ) {
		$this->valid_functions = $valid_functions;
	}

	/**
	 * @param list<array{
	 *   'comment': string,
	 *   'lineno': int
	 * }> $comments
	 */
	public function setComments( array $comments ) {
		$this->comments = $comments;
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
	 *   'comments': list<array{'comment': string, 'lineno': int}>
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
					'comments'  => $this->getComments( $node ),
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
	 * Get the comments for a node.
	 *
	 * Only comments starting on the same line as the function call, or the line before, apply to it.
	 *
	 * @param Node $node
	 * @return list<array{
	 *   'comment': string,
	 *   'lineno': int
	 * }>
	 */
	private function getComments( Node $node ): array {
		$lineno   = $node->getTemplateLine();
		$comments = [];
		foreach ( $this->comments as $comment ) {
			if ( in_array( $comment['lineno'], [ $lineno, $lineno - 1 ], true ) ) {
				$comments[] = $comment;
			}
		}
		return $comments;
	}
}
