<?php
/**
 * @file    Tests/FileSizeTest.php
 * @brief   tests for the filesize formatter
 *
 * @author  Frank Hellenkamp <jonas@depage.net>
 */

namespace Depage\Formatters\Tests;

use PHPUnit\Framework\TestCase;
use Depage\Formatters\FileSize;

/**
 * Tests for the filesize formatter.
 **/
class FileSizeTest extends TestCase
{
    // {{{ testFormatBytes()
    /**
     * @brief sizes below 1024 are formatted as bytes
     **/
    public function testFormatBytes(): void
    {
        $fs = new FileSize();

        $this->assertSame("0B", $fs->format(0));
        $this->assertSame("1B", $fs->format(1));
        $this->assertSame("512B", $fs->format(512));
        $this->assertSame("1023B", $fs->format(1023));
    }
    // }}}
    // {{{ testFormatKilobytes()
    /**
     * @brief sizes between 1 KiB and 1 MiB are formatted as kilobytes
     **/
    public function testFormatKilobytes(): void
    {
        $fs = new FileSize();

        $this->assertSame("1KiB", $fs->format(1024));
        $this->assertSame("1.5KiB", $fs->format(1536));
        $this->assertSame("1023KiB", $fs->format(1023 * 1024));
    }
    // }}}
    // {{{ testFormatMegabytes()
    /**
     * @brief sizes between 1 MiB and 1 GiB are formatted as megabytes
     **/
    public function testFormatMegabytes(): void
    {
        $fs = new FileSize();

        $this->assertSame("1MiB", $fs->format(1024 * 1024));
        $this->assertSame("1.5MiB", $fs->format(1536 * 1024));
    }
    // }}}
    // {{{ testFormatGigabytes()
    /**
     * @brief larger sizes use the bigger units
     **/
    public function testFormatGigabytes(): void
    {
        $fs = new FileSize();

        $this->assertSame("1GiB", $fs->format(1024 ** 3));
        $this->assertSame("1TiB", $fs->format(1024 ** 4));
        $this->assertSame("1PiB", $fs->format(1024 ** 5));
    }
    // }}}
    // {{{ testFormatDecimalBase()
    /**
     * @brief with base 1000 the suffix is "B" instead of "iB"
     **/
    public function testFormatDecimalBase(): void
    {
        $fs = new FileSize(1000);

        $this->assertSame("1KB", $fs->format(1000));
        $this->assertSame("1MB", $fs->format(1000 ** 2));
    }
    // }}}
    // {{{ testFormatPrecision()
    /**
     * @brief the precision option controls the number of decimals
     **/
    public function testFormatPrecision(): void
    {
        $fs = new FileSize(1024, 0);
        $this->assertSame("2KiB", $fs->format(1536));

        $fs = new FileSize(1024, 4);
        $this->assertSame("1.5KiB", $fs->format(1536));
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
