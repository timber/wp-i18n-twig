<?php

namespace Timber\WpI18nTwig;

use Gettext\Translation;
use WP_CLI;
use WP_CLI\I18n\MakePotCommand as BaseMakePotCommand;
use WP_CLI\I18n\PotGenerator;
use WP_CLI\Utils;

class MakePotCommand extends BaseMakePotCommand {

	/**
	 * @var bool
	 */
	protected $skip_twig = false;

	// Dummy override so longdesc is preferred to parent Docblock
	// @codingStandardsIgnoreLine
	public function __invoke( $args, $assoc_args ) {
		parent::__invoke( $args, $assoc_args );
	}

	public function handle_arguments( $args, $assoc_args ) {
		$this->skip_twig = (bool) Utils\get_flag_value( $assoc_args, 'skip-twig', $this->skip_twig );
		parent::handle_arguments( $args, $assoc_args );
	}

	protected function extract_strings() {
		// The parent subtracts exceptions and audits strings before Twig strings exist,
		// so hold both back until they are in.
		$exceptions       = $this->exceptions;
		$skip_audit       = $this->skip_audit;
		$this->exceptions = [];
		$this->skip_audit = true;

		try {
			$translations = parent::extract_strings();
		} finally {
			$this->exceptions = $exceptions;
			$this->skip_audit = $skip_audit;
		}

		try {
			if ( ! $this->skip_twig ) {
				$options = [
					'include'       => $this->include,
					'exclude'       => $this->exclude,
					'extensions'    => [ 'twig' ],
					'addReferences' => $this->location,
				];
				TwigCodeExtractor::fromDirectory( $this->source, $translations, $options );
			}
		} catch ( \Exception $e ) {
			WP_CLI::error( $e->getMessage() );
		}

		foreach ( $this->exceptions as $file => $exception_translations ) {
			/** @var Translation $exception_translation */
			foreach ( $exception_translations as $exception_translation ) {
				$translation = $translations->find( $exception_translation->getContext(), $exception_translation->getOriginal() );

				if ( ! $translation ) {
					continue;
				}

				if ( $this->subtract_and_merge ) {
					$exception_translations->add( $exception_translation->mergeWith( $translation ) );
				}

				$translations->remove( $translation );
			}

			if ( $this->subtract_and_merge ) {
				PotGenerator::toFile( $exception_translations, $file );
			}
		}

		if ( ! $this->skip_audit ) {
			$this->audit_strings( $translations );
		}

		return $translations;
	}
}
