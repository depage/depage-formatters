<?php
/**
 * @file    Tests/DateNaturalTest.php
 * @brief   tests for the natural date formatter
 *
 * @author  Frank Hellenkamp <jonas@depage.net>
 */

namespace Depage\Formatters\Tests;

use PHPUnit\Framework\TestCase;
use Depage\Formatters\DateNatural;

/**
 * Tests for the natural date formatter.
 *
 * The formatter compares against "now", so the tests use dates relative to
 * the current time to stay independent of when the suite runs.
 **/
class DateNaturalTest extends TestCase
{
    // {{{ testFormatNow()
    /**
     * @brief a timestamp of now is "now"
     **/
    public function testFormatNow(): void
    {
        $dn = new DateNatural();

        $this->assertSame("now", $dn->format(time()));
    }
    // }}}
    // {{{ testFormatJustNow()
    /**
     * @brief a date a few seconds in the past is "just now"
     **/
    public function testFormatJustNow(): void
    {
        $dn = new DateNatural();

        $this->assertSame("just now", $dn->format(time() - 30));
    }
    // }}}
    // {{{ testFormatMinutesAgo()
    /**
     * @brief dates within the last hour are formatted as minutes ago
     **/
    public function testFormatMinutesAgo(): void
    {
        $dn = new DateNatural();

        $this->assertSame("1 minute ago", $dn->format(time() - 60));
        $this->assertSame("5 minutes ago", $dn->format(time() - 300));
    }
    // }}}
    // {{{ testFormatHoursAgo()
    /**
     * @brief dates within the last day are formatted as hours ago
     **/
    public function testFormatHoursAgo(): void
    {
        $dn = new DateNatural();

        $this->assertSame("1 hour ago", $dn->format(time() - 3600));
        $this->assertSame("3 hours ago", $dn->format(time() - 10800));
    }
    // }}}
    // {{{ testFormatYesterday()
    /**
     * @brief dates from yesterday are formatted as "Yesterday"
     **/
    public function testFormatYesterday(): void
    {
        $dn = new DateNatural();

        $yesterday = new \DateTime("yesterday 12:00");
        $this->assertSame("Yesterday", $dn->format($yesterday));
        $this->assertSame("Yesterday, 12:00", $dn->format($yesterday, true));
    }
    // }}}
    // {{{ testFormatWeekday()
    /**
     * @brief dates within the last week are formatted as weekday
     **/
    public function testFormatWeekday(): void
    {
        $dn = new DateNatural();

        // three days ago is always within the last week
        $threeDaysAgo = new \DateTime("-3 days");
        $result = $dn->format($threeDaysAgo);

        // the result is the localized weekday name, so only check that it
        // is not one of the other branches
        $this->assertNotSame("Yesterday", $result);
        $this->assertNotSame("now", $result);
        $this->assertNotSame("just now", $result);
    }
    // }}}
    // {{{ testFormatWeeksAgo()
    /**
     * @brief dates older than a week but within 8 days are weeks ago
     *
     * note that the boundary is 691200 seconds, i.e. 8 days, not 7
     **/
    public function testFormatWeeksAgo(): void
    {
        $dn = new DateNatural();

        // the weeks branch ends at exactly 691200 seconds (8 days), so use
        // a date just below that boundary
        $sevenDaysAndSomeHours = new \DateTime("-7 days -12 hours");
        $this->assertSame("1 week ago", $dn->format($sevenDaysAndSomeHours));
    }
    // }}}
    // {{{ testFormatThisYear()
    /**
     * @brief dates from earlier this year are formatted as "d. MMMM"
     **/
    public function testFormatThisYear(): void
    {
        $dn = new DateNatural();

        // a date 30 days ago, but at least two weeks in the past so it is
        // not caught by the weeks branch
        $date = new \DateTime("-30 days");
        if ($date->format("Y") === date("Y")) {
            $result = $dn->format($date);
            $this->assertNotSame("1 weeks ago", $result);
            $this->assertMatchesRegularExpression('/^\d{1,2}\. \w+$/', $result);
        } else {
            $this->markTestSkipped("test date falls into the previous year");
        }
    }
    // }}}
    // {{{ testFormatPreviousYear()
    /**
     * @brief dates from earlier years are formatted as "dd. MMMM YYYY"
     **/
    public function testFormatPreviousYear(): void
    {
        $dn = new DateNatural();

        $lastYear = new \DateTime("-2 years");
        $result = $dn->format($lastYear);
        $this->assertMatchesRegularExpression('/^\d{2}\. \w+ \d{4}$/', $result);
    }
    // }}}
    // {{{ testFormatWithTime()
    /**
     * @brief the time can be appended to the formatted date
     **/
    public function testFormatWithTime(): void
    {
        $dn = new DateNatural();

        $lastYear = new \DateTime("-2 years 06:15");
        $this->assertSame(
            $dn->format($lastYear) . ", 06:15",
            $dn->format($lastYear, true)
        );
    }
    // }}}
    // {{{ testFormatDateTimeObject()
    /**
     * @brief DateTime objects are accepted as well as timestamps
     **/
    public function testFormatDateTimeObject(): void
    {
        $dn = new DateNatural();

        $now = new \DateTime();
        $this->assertSame("now", $dn->format($now));

        $fiveMinutesAgo = new \DateTime("-5 minutes");
        $this->assertSame("5 minutes ago", $dn->format($fiveMinutesAgo));
    }
    // }}}
    // {{{ testFormatInvalidInput()
    /**
     * @brief anything that is not a timestamp or DateTime throws
     **/
    public function testFormatInvalidInput(): void
    {
        $dn = new DateNatural();

        $this->expectException(\InvalidArgumentException::class);
        $dn->format("not a date");
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
