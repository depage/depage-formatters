<?php
/**
 * @file    Format.php
 * @brief   General purpose formatters (dates, numbers)
 *
 * Moved from Depage\Html\Html (see the @todo comments that were there).
 *
 * @author  Frank Hellenkamp <jonas@depage.net>
 */
namespace Depage\Formatters;

class Format
{
    // {{{ formatDate()
    /**
     * @brief format a date according to the given formats or pattern
     *
     * @param  \DateTime|int|string $date either a DateTime object, a timestamp or a date string
     * @param  mixed $date_format IntlDateFormatter constant (e.g. \IntlDateFormatter::LONG) or an ICU pattern; a non-integer value is treated as $pattern
     * @param  int   $time_format IntlDateFormatter constant
     * @param  string $pattern    ICU pattern, only used when $date_format is an integer
     * @return string
     **/
    public static function formatDate($date, $date_format = \IntlDateFormatter::LONG, $time_format = \IntlDateFormatter::SHORT, $pattern = null)
    {
        if (!is_integer($date_format)) {
            $pattern = $date_format;
            $date_format = \IntlDateFormatter::LONG;
        }

        $fmt = self::getDateFormatter($date_format, $time_format, $pattern);

        if ($date instanceof \DateTimeInterface) {
            $timestamp = $date->getTimestamp();
        } elseif (is_string($date)) {
            $timestamp = strtotime($date);
        } else {
            $timestamp = $date;
        }

        return $fmt->format($timestamp);
    }
    // }}}

    // {{{ formatNumber()
    /**
     * @brief format a number according to the given NumberFormatter style
     *
     * @param  mixed $number
     * @param  int   $format NumberFormatter style constant (e.g. \NumberFormatter::DECIMAL)
     * @return string
     **/
    public static function formatNumber($number, $format = \NumberFormatter::DECIMAL)
    {
        $locale = self::getIcuLocale();

        // NumberFormatter rejects the "C"/"POSIX" locale on some PHP
        // versions — getIcuLocale() already maps those to "en_US".
        try {
            $fmt = new \NumberFormatter($locale, $format);
        } catch (\ValueError $e) {
            $fmt = new \NumberFormatter("en_US", $format);
        }

        return $fmt->format($number);
    }
    // }}}

    // {{{ getDateFormatter()
    /**
     * @brief create an IntlDateFormatter for the current locale
     *
     * @param  int    $dateFormat IntlDateFormatter date type constant
     * @param  int    $timeFormat IntlDateFormatter time type constant
     * @param  string $pattern    ICU pattern
     * @return \IntlDateFormatter
     **/
    public static function getDateFormatter($dateFormat, $timeFormat, $pattern)
    {
        $locale = self::getIcuLocale();

        // IntlDateFormatter::create() returns false on failure, unlike
        // `new` which may leave an unconstructed object behind on some
        // PHP/ICU combinations (e.g. PHP 8.3 with the "C" locale, see
        // https://github.com/php/php-src/issues/12943).
        $fmt = \IntlDateFormatter::create($locale, $dateFormat, $timeFormat, null, null, $pattern);
        if ($fmt === false) {
            // fall back to a locale that ICU always supports
            $fmt = \IntlDateFormatter::create("en_US", $dateFormat, $timeFormat, null, null, $pattern);
            if ($fmt === false) {
                throw new \RuntimeException("Failed to create IntlDateFormatter for locale '$locale'");
            }
        }

        return $fmt;
    }
    // }}}

    // {{{ getIcuLocale()
    /**
     * @brief determine a locale string that ICU accepts
     *
     * setlocale(LC_ALL, null) returns "C" or "POSIX" when no locale is
     * configured (e.g. in CI containers). ICU does not accept those as
     * valid locales and IntlDateFormatter may create an unconstructed
     * object or throw, depending on the PHP/ICU version (see
     * https://github.com/php/php-src/issues/12943).
     *
     * This helper canonicalizes the locale and falls back to "en_US"
     * when the current locale is not usable with ICU.
     *
     * @return string a locale string accepted by IntlDateFormatter
     **/
    public static function getIcuLocale()
    {
        // there is no getlocale(), so use setlocale with null
        $locale = setlocale(LC_ALL, null);

        if ($locale === false || $locale === "") {
            return "en_US";
        }

        // strip charset suffixes (e.g. "C.UTF-8" => "C", "en_US.UTF-8" => "en_US")
        // ICU rejects POSIX-style charset specifiers in some PHP versions
        $locale = preg_replace('/\..*$/', '', $locale);

        // "C" and "POSIX" are not valid ICU locales
        if (strcasecmp($locale, "C") === 0 || strcasecmp($locale, "POSIX") === 0) {
            return "en_US";
        }

        return $locale;
    }
    // }}}
}
/* vim:set ft=php sw=4 sts=4 fdm=marker et : */