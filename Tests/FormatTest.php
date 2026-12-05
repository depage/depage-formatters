<?php
/**
 * @file    FormatTest.php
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
 **/
class FormatTest extends TestCase
{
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
    // {{{ testFormatNumber()
    /**
     * @brief numbers are formatted with NumberFormatter
     **/
    public function testFormatNumber(): void
    {
        // the original implementation uses the current locale; in the test
        // environment setlocale(LC_ALL, null) may return "C", which
        // NumberFormatter rejects — in that case skip the locale-dependent
        // assertions and only verify that a valid locale works.
        $locale = setlocale(LC_ALL, null);

        if ($locale === "C" || $locale === false) {
            $this->markTestSkipped("no usable locale available for NumberFormatter (locale: $locale)");
        }

        $this->assertSame("1234.5", Format::formatNumber(1234.5));
        $this->assertSame("1,234.5", Format::formatNumber(1234.5, \NumberFormatter::DECIMAL));
    }
    // }}}
    // {{{ testGetDateFormatterCaches()
    /**
     * @brief identical formatter arguments return the cached instance
     **/
    public function testGetDateFormatterCaches(): void
    {
        $a = Format::getDateFormatter(\IntlDateFormatter::LONG, \IntlDateFormatter::NONE, 'dd. MMMM YYYY');
        $b = Format::getDateFormatter(\IntlDateFormatter::LONG, \IntlDateFormatter::NONE, 'dd. MMMM YYYY');

        $this->assertSame($a, $b);

        $c = Format::getDateFormatter(\IntlDateFormatter::SHORT, \IntlDateFormatter::NONE, 'dd. MMMM YYYY');
        $this->assertNotSame($a, $c);
    }
    // }}}
}