<?php
/**
 * @file    Tests/TimeAbsoluteTest.php
 * @brief   tests for the absolute time formatter
 *
 * @author  Frank Hellenkamp <jonas@depage.net>
 */

namespace Depage\Formatters\Tests;

use PHPUnit\Framework\TestCase;
use Depage\Formatters\TimeAbsolute;

/**
 * Tests for the absolute time formatter.
 **/
class TimeAbsoluteTest extends TestCase
{
    // {{{ testFormatMinutesSeconds()
    /**
     * @brief seconds are formatted as mm:ss
     **/
    public function testFormatMinutesSeconds(): void
    {
        $ta = new TimeAbsolute();

        $this->assertSame("00:00", $ta->format(0));
        $this->assertSame("00:05", $ta->format(5));
        $this->assertSame("00:59", $ta->format(59));
        $this->assertSame("01:00", $ta->format(60));
        $this->assertSame("01:01", $ta->format(61));
        $this->assertSame("09:05", $ta->format(545));
        $this->assertSame("10:00", $ta->format(600));
    }
    // }}}
    // {{{ testFormatLongDurations()
    /**
     * @brief hours are currently not supported, the minutes keep counting
     *
     * this documents the current behaviour; the class has a @todo for hour
     * support.
     **/
    public function testFormatLongDurations(): void
    {
        $ta = new TimeAbsolute();

        $this->assertSame("60:00", $ta->format(3600));
        $this->assertSame("90:30", $ta->format(5430));
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
