<?php

namespace Timber\WpI18nTwig\Tests;

use Gettext\Translation;
use PHPUnit\Framework\TestCase;
use Timber\WpI18nTwig\TwigCodeExtractor;
use WP_CLI\I18n\Translations;

/**
 * Runs the extractor against i18n-command's own `Translations`, without WP-CLI
 * bootstrapped, so a change in i18n-command's API shows up here before Behat.
 */
class TwigCodeExtractorTest extends TestCase {

	public function testExtractsContextAndPlural(): void {
		$translations = $this->extract(
			implode(
				"\n",
				[
					"{{ __( 'hello', 'foo' ) }}",
					"{{ _x( 'Post', 'noun', 'foo' ) }}",
					"{{ _nx( 'one', 'many', count, 'things', 'foo' ) }}",
				]
			)
		);

		$this->assertNotNull( $translations->find( null, 'hello' ) );
		$this->assertNotNull( $translations->find( 'noun', 'Post' ) );
		$this->assertSame( 'many', $this->get( $translations, 'things', 'one' )->getPlural() );
	}

	public function testSkipsOtherDomains(): void {
		$translations = $this->extract( "{{ __( 'hello', 'bar' ) }}\n{{ __( 'dynamic', domain ) }}" );

		$this->assertCount( 0, $translations );
	}

	public function testAddsReferences(): void {
		$translations = $this->extract( "<p>filler</p>\n{{ __( 'hello', 'foo' ) }}" );

		$this->assertSame(
			[ 'views/index.twig' => [ 2 ] ],
			$this->get( $translations, null, 'hello' )->getReferences()->toArray()
		);
	}

	public function testFlagsPlaceholders(): void {
		$translations = $this->extract( "{{ __( 'Hello %s', 'foo' ) }}" );

		$this->assertTrue( $this->get( $translations, null, 'Hello %s' )->getFlags()->has( 'php-format' ) );
	}

	public function testKeepsTheTranslatorCommentClosestToTheCall(): void {
		$translations = $this->extract(
			"{# translators: boo #} {# translators: closest #} {# some other comment #} {{ __( 'hello', 'foo' ) }}"
		);

		$this->assertSame(
			[ 'translators: closest' ],
			$this->get( $translations, null, 'hello' )->getExtractedComments()->toArray()
		);
	}

	public function testIgnoresCommentsWithoutTheTranslatorsPrefix(): void {
		$translations = $this->extract( "{# just a note #}\n{{ __( 'hello', 'foo' ) }}" );

		$this->assertSame( [], $this->get( $translations, null, 'hello' )->getExtractedComments()->toArray() );
	}

	private function extract( string $code ): Translations {
		$translations = Translations::create( 'foo' );

		TwigCodeExtractor::scan(
			$code,
			$translations,
			[
				'file'          => 'views/index.twig',
				'addReferences' => true,
			] + TwigCodeExtractor::$options
		);

		return $translations;
	}

	private function get( Translations $translations, ?string $context, string $original ): Translation {
		$translation = $translations->find( $context, $original );
		$this->assertNotNull( $translation, "No translation for '{$original}'." );

		return $translation;
	}
}
