<?php

/**
 * Bootstrap for the depage-formatters tests.
 *
 * The package has no runtime dependencies of its own, but DateNatural
 * delegates the "older dates" branch to Depage\Html\Html::formatDate(), so
 * the test environment needs depage/html available. When the package is
 * installed as a dependency, html comes along with it; when it is tested
 * standalone, the sibling checkout is used if present.
 *
 * The translation functions _() and ngettext() used by the formatters are
 * provided by the gettext extension of php and fall back to the original
 * strings when no translation is loaded, which is the case in the tests.
 **/

if (!class_exists(\Depage\Html\Html::class)) {
    $sibling = __DIR__ . '/../../depage-html/vendor/autoload.php';
    if (file_exists($sibling)) {
        require_once($sibling);
    }
}

require_once(__DIR__ . '/../vendor/autoload.php');
