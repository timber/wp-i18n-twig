<?php

namespace Timber\WpI18nTwig\Twig\NodeVisitor;

use ArrayIterator;
use Timber\WpI18nTwig\TwigCodeExtractor;
use Twig\Environment;
use Twig\Node\Expression\ConstantExpression;
use Twig\Node\Expression\FunctionExpression;
use Twig\Node\Node;
use Twig\NodeVisitor\AbstractNodeVisitor;

// @phpstan-ignore class.extendsDeprecatedClass
final class TranslationNodeVisitor extends AbstractNodeVisitor {

	private $functions = [];

	/**
	 * @var array<int, array{
	 *   'name': string,
	 *   'line': int,
	 *   'comments': list<array{'comment': string, 'lineno': int}>
	 * }>
	 */
	private $calls = [];

	/**
	 * The translation function calls found in the tokens, in source order, with the
	 * comments that apply to each.
	 *
	 * @param list<array{
	 *   'name': string,
	 *   'line': int,
	 *   'comments': list<array{'comment': string, 'lineno': int}>
	 * }> $calls
	 */
	public function setCalls( array $calls ) {
		$this->calls = $calls;
	}

	public function getFunctions(): array {
		return $this->functions;
	}

	protected function doEnterNode( Node $node, Environment $env ): Node {
		if (
			$node instanceof FunctionExpression
			&& in_array( $node->getAttribute( 'name' ), array_keys( TwigCodeExtractor::$options['functions'] ), true )
		) {
			// Taken before the argument check, so that every call uses up its own entry.
			$comments       = $this->takeComments( (string) $node->getAttribute( 'name' ), $node->getTemplateLine() );
			$node_arguments = $node->getNode( 'arguments' );

			if ( $node_arguments->getIterator() instanceof ArrayIterator && $node_arguments->getIterator()->current() instanceof ConstantExpression ) {
				$this->functions[] = [
					$node->getAttribute( 'name' ), // function name
					$node->getTemplateLine(), // line
					[
						$this->getReadMessageFromArguments( $node_arguments, 0 ),
						$this->getReadDomainFromArguments( $node_arguments, 1 ),
						$this->getReadDomainFromArguments( $node_arguments, 2 ),
						$this->getReadDomainFromArguments( $node_arguments, 3 ),
						$this->getReadDomainFromArguments( $node_arguments, 4 ),
					],
					$comments,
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

	private function getReadMessageFromArguments( Node $arguments, int $index ): ?string {
		if ( $arguments->hasNode( (string) $index ) ) {
			$argument = $arguments->getNode( (string) $index );
		} else {
			return null;
		}

		return $this->getReadMessageFromNode( $argument );
	}

	private function getReadMessageFromNode( Node $node ): ?string {
		if ( $node instanceof ConstantExpression ) {
			return $node->getAttribute( 'value' );
		}

		return null;
	}

	private function getReadDomainFromArguments( Node $arguments, int $index ): ?string {
		if ( $arguments->hasNode( (string) $index ) ) {
			$argument = $arguments->getNode( (string) $index );
		} else {
			return null;
		}

		return $this->getReadDomainFromNode( $argument );
	}

	private function getReadDomainFromNode( Node $node ): ?string {
		if ( $node instanceof ConstantExpression ) {
			return $node->getAttribute( 'value' );
		}

		return '';
	}

	/**
	 * Takes the comments of the first call not yet visited with this name and line.
	 *
	 * Nodes are visited in source order, so the n-th call to a function on a line is
	 * the n-th one found in the tokens.
	 *
	 * @return list<array{
	 *   'comment': string,
	 *   'lineno': int
	 * }>|null
	 */
	private function takeComments( string $name, int $line ) {
		foreach ( $this->calls as $index => $call ) {
			if ( $call['name'] === $name && $call['line'] === $line ) {
				unset( $this->calls[ $index ] );
				return count( $call['comments'] ) ? $call['comments'] : null;
			}
		}
		return null;
	}
}
