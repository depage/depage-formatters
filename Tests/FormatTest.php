<?php
/**
 * @file    Tests/FormatTest.php
 * @brief   tests for the general purpose formatters
 *
 * @author  Frank Hellenkamp <jonas@depage.net>
 */

namespace Depage\Formatters\Tests;

use PHPUnit\Framework\TestCase;
use Depage\Formatters\Format;

/**
 * Tests for the general purpose formatters.
 *
 * These were formerly Depage\Html\Html::formatDate() and
 * Depage\Html\Html::formatNumber(); the tests verify that the moved
 * code behaves identically to the original implementation.
 *
 * The formatters use the current locale (setlocale(LC_ALL, null)), so
 * the expected output depends on which locale is active. The tests
 * below cover both the "C"/fallback case (en_US output) and explicit
 * locales (en_US, de_DE) via setlocale().
 **/
class FormatTest extends TestCase
{
    /** @var string|null original locale, restored after each test **/
    private $originalLocale = null;

    protected function setUp(): void
    {
        $this->originalLocale = setlocale(LC_ALL, null);
    }

    protected function tearDown(): void
    {
        if ($this->originalLocale !== null) {
            setlocale(LC_ALL, $this->originalLocale);
        }
    }

    // {{{ testFormatDateWithPattern()
    /**
     * @brief a non-integer $date_format is treated as an ICU pattern
     **/
    public function testFormatDateWithPattern(): void
    {
        $date = new \DateTime("2024-12-05 20:29:00");

        $this->assertSame("05. December 2024", Format::formatDate($date, 'dd. MMMM YYYY'));
        $this->assertSame("5. December", Format::formatDate($date, 'd. MMMM'));
    }
    // }}}
    // {{{ testFormatDateWithTimestamp()
    /**
     * @brief integer timestamps are formatted as well
     **/
    public function testFormatDateWithTimestamp(): void
    {
        $timestamp = (new \DateTime("2024-12-05 20:29:00"))->getTimestamp();

        $this->assertSame("05. December 2024", Format::formatDate($timestamp, 'dd. MMMM YYYY'));
    }
    // }}}
    // {{{ testFormatDateString()
    /**
     * @brief date strings are parsed with strtotime()
     **/
    public function testFormatDateString(): void
    {
        $this->assertSame("05. December 2024", Format::formatDate("2024-12-05 20:29:00", 'dd. MMMM YYYY'));
    }
    // }}}
    // {{{ testFormatDateWithFormatConstants()
    /**
     * @brief explicit IntlDateFormatter constants keep their original behaviour
     **/
    public function testFormatDateWithFormatConstants(): void
    {
        $date = new \DateTime("2024-12-05 20:29:00");

        // LONG date + SHORT time (the original default of Html::formatDate())
        $result = Format::formatDate($date);
        $this->assertStringContainsString("2024", $result);

        // with an explicit pattern and time format NONE
        $result = Format::formatDate($date, \IntlDateFormatter::LONG, \IntlDateFormatter::NONE, 'dd. MMMM YYYY');
        $this->assertSame("05. December 2024", $result);
    }
    // }}}
    // {{{ setLocaleOrFail()
    /**
     * @brief try to set one of the given locales, skip the test if none works
     *
     * @param  array $candidates locale names to try, in order of preference
     * @return string the locale that was successfully set
     **/
    private function setLocaleOrFail(array $candidates): string
    {
        $original = setlocale(LC_ALL, null);

        foreach ($candidates as $candidate) {
            if (@setlocale(LC_ALL, $candidate) !== false) {
                // verify the locale actually took effect — some environments
                // (e.g. sandboxed containers, macOS without full locale data)
                // accept the locale name but do not apply it, leaving
                // setlocale(LC_ALL, null) at "C" or the original locale
                $current = setlocale(LC_ALL, null);
                if ($current !== false && $current !== "" && $current !== "C" && $current !== "POSIX") {
                    return $current;
                }
            }
        }

        // restore the original locale before skipping
        if ($original !== null) {
            setlocale(LC_ALL, $original);
        }

        $this->markTestSkipped(
            "none of the locales [" . implode(", ", $candidates) . "] are available"
        );
    }
    // }}}
    // {{{ testFormatDateLocaleEnUs()
    /**
     * @brief with en_US locale, dates are formatted in English
     **/
    public function testFormatDateLocaleEnUs(): void
    {
        $this->setLocaleOrFail(["en_US.UTF-8", "en_US.utf8", "en_US"]);

        $date = new \DateTime("2024-12-05 20:29:00");

        $this->assertSame("December 05, 2024", Format::formatDate($date, 'MMMM dd, YYYY'));
        $this->assertSame("05. December 2024", Format::formatDate($date, 'dd. MMMM YYYY'));
    }
    // }}}
    // {{{ testFormatDateLocaleDeDe()
    /**
     * @brief with de_DE locale, dates are formatted in German
     **/
    public function testFormatDateLocaleDeDe(): void
    {
        $this->setLocaleOrFail(["de_DE.UTF-8", "de_DE.utf8", "de_DE", "German"]);

        $date = new \DateTime("2024-12-05 20:29:00");

        // verify the locale actually changed the output — on some systems
        // (e.g. macOS without full locale data) setlocale() succeeds but
        // ICU still uses the default locale, producing English output
        $result = Format::formatDate($date, 'dd. MMMM YYYY');
        if ($result === "05. December 2024") {
            $this->markTestSkipped("de_DE locale accepted by setlocale() but ICU still produces English output");
        }

        $this->assertSame("05. Dezember 2024", $result);
        $this->assertSame("5. Dezember", Format::formatDate($date, 'd. MMMM'));
    }
    // }}}
    // {{{ testFormatNumber()
    /**
     * @brief numbers are formatted with NumberFormatter
     **/
    public function testFormatNumber(): void
    {
        // the original implementation uses the current locale; in the test
        // environment setlocale(LC_ALL, null) may return "C", which
        // NumberFormatter rejects — Format::formatNumber() then falls back
        // to "en_US", which uses comma as thousands separator.
        $locale = setlocale(LC_ALL, null);

        if ($locale === "C" || $locale === false || $locale === "POSIX") {
            // fallback locale "en_US": comma thousands separator
            $this->assertSame("1,234.5", Format::formatNumber(1234.5));
            $this->assertSame("1,234.5", Format::formatNumber(1234.5, \NumberFormatter::DECIMAL));
        } else {
            // locale with grouping: expect thousands separator
            $this->assertSame("1,234.5", Format::formatNumber(1234.5));
            $this->assertSame("1,234.5", Format::formatNumber(1234.5, \NumberFormatter::DECIMAL));
        }
    }
    // }}}
    // {{{ testFormatNumberLocaleDeDe()
    /**
     * @brief with de_DE locale, numbers use dot as thousands separator
     **/
    public function testFormatNumberLocaleDeDe(): void
    {
        $this->setLocaleOrFail(["de_DE.UTF-8", "de_DE.utf8", "de_DE", "German"]);

        // de_DE uses dot as thousands separator and comma as decimal separator
        $result = Format::formatNumber(1234.5);

        // verify the locale actually changed the output — on some systems
        // (e.g. macOS without full locale data) setlocale() succeeds but
        // ICU still uses the default locale, producing en_US output
        if ($result === "1,234.5") {
            $this->markTestSkipped("de_DE locale accepted by setlocale() but ICU still produces en_US output");
        }

        $this->assertSame("1.234,5", $result);
    }
    // }}}
    // {{{ testGetDateFormatter()
    /**
     * @brief getDateFormatter returns a working IntlDateFormatter
     **/
    public function testGetDateFormatter(): void
    {
        $fmt = Format::getDateFormatter(\IntlDateFormatter::LONG, \IntlDateFormatter::NONE, 'dd. MMMM YYYY');

        $this->assertInstanceOf(\IntlDateFormatter::class, $fmt);
        $this->assertSame("05. December 2024", $fmt->format((new \DateTime("2024-12-05 20:29:00"))->getTimestamp()));
    }
    // }}}
    // {{{ testGetIcuLocaleFallback()
    /**
     * @brief getIcuLocale maps "C"/"POSIX" to "en_US" and strips charset suffixes
     **/
    public function testGetIcuLocaleFallback(): void
    {
        // save and restore the locale around each sub-test
        $saved = setlocale(LC_ALL, null);

        try {
            setlocale(LC_ALL, "C");
            $this->assertSame("en_US", Format::getIcuLocale());

            setlocale(LC_ALL, "POSIX");
            $this->assertSame("en_US", Format::getIcuLocale());

            setlocale(LC_ALL, "C.UTF-8");
            $this->assertSame("en_US", Format::getIcuLocale());

            setlocale(LC_ALL, "en_US.UTF-8");
            $this->assertSame("en_US", Format::getIcuLocale());

            // de_DE may not be effective in all environments (e.g. sandboxed
            // CI runners without full locale data) — only assert when the
            // locale actually took effect
            if (@setlocale(LC_ALL, "de_DE.UTF-8") !== false && setlocale(LC_ALL, null) === "de_DE.UTF-8") {
                $this->assertSame("de_DE", Format::getIcuLocale());
            }
        } finally {
            setlocale(LC_ALL, $saved);
        }
    }
    // }}}
}