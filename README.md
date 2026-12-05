# depage-formatters

**Locale aware date, number and size formatting.**

depage-formatters formats dates, numbers, file sizes and durations for the
locale of the application. It is a thin, opinionated layer over the `intl`
extension, with the formatting rules in one place instead of scattered through
the templates.

## Features

- **Dates.** `Format::formatDate()` formats a date and a time with the
  `IntlDateFormatter` presets or with a pattern of your own.
- **Numbers.** `Format::formatNumber()` formats a number as a decimal, a
  percent, a currency or a scientific number, with the grouping of the locale.
- **Natural dates.** `DateNatural` renders a date the way a person would say
  it — "today", "yesterday", "last Thursday" — and falls back to a formatted
  date for anything older.
- **Natural times.** `TimeNatural` renders a duration the way a person would
  say it — "3 days", "in 2 hours".
- **Absolute times.** `TimeAbsolute` renders a duration as `1:02:03`.
- **File sizes.** `FileSize` renders a byte count with the right unit, either
  with 1024 or with 1000 as the base.
- **Locale aware.** Every formatter reads the locale of the process, which
  [depage/intl](https://github.com/depage/depage-intl) sets.

## Requirements

- **PHP >= 8.3** with the `intl` extension

## Installation

```sh
composer require depage/formatters
```

## Usage

Set the locale first — `intl` needs the locale of the process, not of the call:

```php
Depage\Intl\Intl::setLocale('de');
```

Dates and numbers:

```php
use Depage\Formatters\Format;

// a long date and a short time, in the locale of the process
echo Format::formatDate(new \DateTime('2026-06-01 14:30'));

// a preset instead of the default
echo Format::formatDate($date, \IntlDateFormatter::SHORT);

// date only, time only, or none of them
echo Format::formatDate($date, \IntlDateFormatter::SHORT, \IntlDateFormatter::NONE);
echo Format::formatDate($date, \IntlDateFormatter::NONE, \IntlDateFormatter::SHORT);

// an ICU pattern of your own
echo Format::formatDate($date, 'Y-m-d H:i');

// numbers
echo Format::formatNumber(1234567.891);
echo Format::formatNumber(0.75, \NumberFormatter::PERCENT);
```

Natural dates and durations:

```php
use Depage\Formatters\DateNatural;
use Depage\Formatters\TimeNatural;
use Depage\Formatters\TimeAbsolute;

$date = new DateNatural();

// a timestamp or a DateTime
echo $date->format(time());                       // "now"
echo $date->format(strtotime("yesterday"));       // "Yesterday"
echo $date->format(time() - 300);                 // "5 minutes ago"
echo $date->format(strtotime("yesterday"), true); // "Yesterday, 12:00"

$time = new TimeNatural();
echo $time->format(45);                           // "45 sec"
echo $time->format(3 * 24 * 3600);                // "3.0 days"

$absolute = new TimeAbsolute();
echo $absolute->format(3723);                     // "62:03"
```

`DateNatural` renders the recent past the way a person would say it and falls
back to a formatted date for anything older. `TimeAbsolute` renders a duration
as `minutes:seconds`; it does not roll over into hours.

File sizes:

```php
use Depage\Formatters\FileSize;

$size = new FileSize();
echo $size->format(1536);          // "1.5KiB"

// with 1024 as the base and one digit after the point
$size = new FileSize(1024, 1);
echo $size->format(1536);          // "1.5KiB"

// with 1000 as the base, the way a hard disk is sold
$si = new FileSize(1000, 1);
echo $si->format(1536);            // "1.5KB"
```

## Development

```sh
make test       # run the PHPUnit test suite
make cs         # check the code style
make compat     # check the PHP version compatibility
make doc        # generate the API documentation
```

## License (dual)

- GPL-2.0: <https://www.gnu.org/licenses/gpl-2.0.html>
- MIT: <https://opensource.org/licenses/MIT>