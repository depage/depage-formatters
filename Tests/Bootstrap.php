<?php

/**
 * Bootstrap for the depage-formatters tests.
 *
 * The package has no runtime dependencies of its own — the formatters
 * are self-contained (they use the intl extension directly).
 *
 * The translation functions _() and ngettext() used by the formatters are
 * provided by the gettext extension of php and fall back to the original
 * strings when no translation is loaded, which is the case in the tests.
 **/

require_once(__DIR__ . '/../vendor/autoload.php');