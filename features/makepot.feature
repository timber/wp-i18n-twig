Feature: Generate a POT file of a WordPress project with Twig files

  Background:
    Given a WP install

  Scenario: Skips Twig files
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
        {{ __( 'Hello World from Twig', 'foo-theme' ) }}
      """
    When I run `wp i18n make-pot foo-theme foo-theme.pot --skip-twig`
    Then STDOUT should be:
      """
      Success: POT file successfully generated.
      """
    And the foo-theme.pot file should not contain:
      """
      msgid "Hello World from Twig"
      """

  Scenario: Extract all supported functions
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
        {{ __( '__', 'foo-theme' )|e }}
        {{ esc_attr__( 'esc_attr__', 'foo-theme' ) }}
        {{ esc_html__( 'esc_html__', 'foo-theme' ) }}
        {{ esc_xml__( 'esc_xml__', 'foo-theme' ) }}
        {{ _e( '_e', 'foo-theme' ) }}
        {{ esc_attr_e( 'esc_attr_e', 'foo-theme' ) }}
        {{ esc_html_e( 'esc_html_e', 'foo-theme' ) }}
        {{ esc_xml_e( 'esc_xml_e', 'foo-theme' ) }}
        {{ _x( '_x', '_x_context', 'foo-theme' ) }}
        {{ _ex( '_ex', '_ex_context', 'foo-theme' ) }}
        {{ esc_attr_x( 'esc_attr_x', 'esc_attr_x_context', 'foo-theme' ) }}
        {{ esc_html_x( 'esc_html_x', 'esc_html_x_context', 'foo-theme' ) }}
        {{ esc_xml_x( 'esc_xml_x', 'esc_xml_x_context', 'foo-theme' ) }}
        {{ _n( '_n_single', '_n_plural', number, 'foo-theme' ) }}
        {{ _nx( '_nx_single', '_nx_plural', number, '_nx_context', 'foo-theme' ) }}
        {{ _n_noop( '_n_noop_single', '_n_noop_plural', 'foo-theme' ) }}
        {{ _nx_noop( '_nx_noop_single', '_nx_noop_plural', '_nx_noop_context', 'foo-theme' ) }}
        {{ _n( '_n_single', '_n_plural', number, 'foo-theme' ) }}

        // Compat.
        {{ _( '_', 'foo-theme' ) }}

        // Deprecated.
        {{ _c( '_c', 'foo-theme' ) }}
        {{ _nc( '_nc_single', '_nc_plural', number, 'foo-theme' ) }}
        {{ __ngettext( '__ngettext_single', '__ngettext_plural', number, 'foo-theme' ) }}
        {{ __ngettext_noop( '__ngettext_noop_single', '__ngettext_noop_plural', 'foo-theme' ) }}

        {{ __unsupported_func( '__unsupported_func', 'foo-theme' ) }}
        {{ __( 'wrong-domain', 'wrong-domain' ) }}
      """

    When I run `wp i18n make-pot foo-theme`
    Then STDOUT should be:
      """
      Success: POT file successfully generated.
      """
    And the foo-theme/foo-theme.pot file should exist
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "__"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_attr__"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_html__"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_xml__"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_e"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_attr_e"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_html_e"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_xml_e"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_x"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "_x_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_ex"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "_ex_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_attr_x"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "esc_attr_x_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_html_x"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "esc_html_x_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "esc_xml_x"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "esc_xml_x_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_n_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "_n_plural"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_nx_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "_nx_plural"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "_nx_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_n_noop_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "_n_noop_plural"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_nx_noop_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "_nx_noop_plural"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "_nx_noop_context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_c"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "_nc_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "_nc_plural"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "__ngettext_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "__ngettext_plural"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "__ngettext_noop_single"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "__ngettext_noop_plural"
      """
    And the foo-theme/foo-theme.pot file should not contain:
      """
      msgid "__unsupported_func"
      """
    And the foo-theme/foo-theme.pot file should not contain:
      """
      msgid "wrong-domain"
      """

  Scenario: Extract functions that could contain function calls
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
        {{ _n( 'Single with attribute', 'Plural with attribute', attribute(obj, 'prop'), 'foo-theme' ) }}
        {{ _n( 'Single with filter', 'Plural with filter', array|count, 'foo-theme' ) }}
        {{ _nx( 'Single with unknown function and context', 'Plural with unknown function and context', func('param'), 'unknown function context', 'foo-theme' ) }}
      """
    When I run `wp i18n make-pot foo-theme`
    Then the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Single with attribute"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "Plural with attribute"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Single with filter"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "Plural with filter"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Single with unknown function and context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid_plural "Plural with unknown function and context"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgctxt "unknown function context"
      """

  Scenario: Extract translator comments
    Given I run `echo "\t"`
    And save STDOUT as {TAB}
    And an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
      {# translators: Translators 1! #}
      {{ __( 'hello world', 'foo-theme' ) }}

      {# Translators: Translators 2! #}
      {{ __( 'foo', 'foo-theme' ) }}

      {# translators: this should get extracted. #} {{ __( 'baba', 'foo-theme' ) }}

      {# translators: boo #} {# translators: this should get extracted too. #} {# some other comment #} {{__( 'bubu', 'foo-theme' ) }}

      {#- translators: whitespace control. -#}
      {{ __( 'trimmed', 'foo-theme' ) }}

      {## translators: documentation comment. ##}
      {{ __( 'documented', 'foo-theme' ) }}
      """

    When I run `wp i18n make-pot foo-theme`
    Then STDOUT should be:
      """
      Success: POT file successfully generated.
      """
    And the foo-theme/foo-theme.pot file should exist
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: Translators 1!
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. Translators: Translators 2!
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: this should get extracted.
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: this should get extracted too.
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: whitespace control.
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: documentation comment.
      """

  Scenario: Handle unknown tests
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
        {% if form is not rootform %}
          {{ __( 'Foo', 'foo-theme' ) }}
        {% endif %}
      """
    When I run `wp i18n make-pot foo-theme`
    Then the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Foo"
      """

  Scenario: Handle Twig tests
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
        {% if form is same as(true) %}
          {{ __( 'Foo', 'foo-theme' ) }}
        {% endif %}
        {% if number is divisible by(3) %}
          {{ __( 'Bar', 'foo-theme' ) }}
        {% endif %}
      """
    When I run `wp i18n make-pot foo-theme`
    Then the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Foo"
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Bar"
      """

  Scenario: Subtract strings found in Twig files
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
        {{ __( 'Kept', 'foo-theme' ) }}
        {{ __( 'Subtracted', 'foo-theme' ) }}
      """
    And a exception.pot file:
      """
      msgid "Subtracted"
      msgstr ""
      """
    When I run `wp i18n make-pot foo-theme --subtract=exception.pot`
    Then the foo-theme/foo-theme.pot file should contain:
      """
      msgid "Kept"
      """
    And the foo-theme/foo-theme.pot file should not contain:
      """
      msgid "Subtracted"
      """

  Scenario: Audit PHP and Twig strings once
    Given an empty foo-theme directory
    And a foo-theme/functions.php file:
      """
      <?php
      __( 'PHP %s', 'foo-theme' );
      """
    And a foo-theme/views/index.twig file:
      """
      {{ __( 'Twig %s', 'foo-theme' ) }}
      """
    When I try `wp i18n make-pot foo-theme`
    Then STDERR should be:
      """
      Warning: The string "PHP %s" contains placeholders but has no "translators:" comment to clarify their meaning. (functions.php:2)
      Warning: The string "Twig %s" contains placeholders but has no "translators:" comment to clarify their meaning. (views/index.twig:1)
      """

  Scenario: Attach translator comments to the calls that follow them
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
      {# translators: %s: user
         name #}
      {{ __( 'Hello %s', 'foo-theme' ) }}
      {{ __( 'A', 'foo-theme' ) }} {# translators: for B #}
      {{ __( 'B', 'foo-theme' ) }}
      """
    When I run `wp i18n make-pot foo-theme`
    Then the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: %s: user name
      #: views/index.twig:3
      """
    And the foo-theme/foo-theme.pot file should contain:
      """
      #. translators: for B
      #: views/index.twig:5
      """
    And the foo-theme/foo-theme.pot file should not contain:
      """
      #. translators: for B
      #: views/index.twig:4
      """

  Scenario: Merge subtracted Twig strings into the exception file
    Given an empty foo-theme directory
    And a foo-theme/views/index.twig file:
      """
      {{ __( 'Kept', 'foo-theme' ) }}
      {{ __( 'Subtracted', 'foo-theme' ) }}
      """
    And a exception.pot file:
      """
      msgid "Subtracted"
      msgstr ""
      """
    When I run `wp i18n make-pot foo-theme --subtract=exception.pot --subtract-and-merge`
    Then the foo-theme/foo-theme.pot file should not contain:
      """
      msgid "Subtracted"
      """
    And the exception.pot file should contain:
      """
      #: views/index.twig:2
      msgid "Subtracted"
      """
