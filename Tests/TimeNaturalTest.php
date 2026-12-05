<?php
/**
 * @file    Tests/TimeNaturalTest.php
 * @brief   tests for the natural time formatter
 *
 * @author  Frank Hellenkamp <jonas@depage.net>
 */

namespace Depage\Formatters\Tests;

use PHPUnit\Framework\TestCase;
use Depage\Formatters\TimeNatural;

/**
 * Tests for the natural time formatter.
 **/
class TimeNaturalTest extends TestCase
{
    // {{{ testFormatSeconds()
    /**
     * @brief values below a minute are formatted as seconds
     **/
    public function testFormatSeconds(): void
    {
        $tn = new TimeNatural();

        $this->assertSame("0 sec", $tn->format(0));
        $this->assertSame("45 sec", $tn->format(45));
        $this->assertSame("59 sec", $tn->format(59));
    }
    // }}}
    // {{{ testFormatAboutAMinute()
    /**
     * @brief values around a minute get the special strings
     **/
    public function testFormatAboutAMinute(): void
    {
        $tn = new TimeNatural();

        $this->assertSame("about a minute", $tn->format(75));
        $this->assertSame("over a minute", $tn->format(100));
    }
    // }}}
    // {{{ testFormatMinutes()
    /**
     * @brief values below an hour are formatted as minutes
     **/
    public function testFormatMinutes(): void
    {
        $tn = new TimeNatural();

        $this->assertSame("2 min", $tn->format(120));
        $this->assertSame("59 min", $tn->format(3540));
    }
    // }}}
    // {{{ testFormatHours()
    /**
     * @brief values below a day are formatted as hours
     **/
    public function testFormatHours(): void
    {
        $tn = new TimeNatural();

        $this->assertSame("1.0 h", $tn->format(3600));
        $this->assertSame("2.5 h", $tn->format(9000));
        $this->assertSame("23.9 h", $tn->format(86040));
    }
    // }}}
    // {{{ testFormatDays()
    /**
     * @brief values of a day or more are formatted as days
     **/
    public function testFormatDays(): void
    {
        $tn = new TimeNatural();

        $this->assertSame("1.0 days", $tn->format(86400));
        $this->assertSame("2.0 days", $tn->format(172800));
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
