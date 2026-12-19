<?php

namespace App\Helpers\Public;

use DateTimeImmutable;
use InvalidArgumentException;

class DateHelper
{
    public function display(string $isoDate): string
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $isoDate);

        if ($date === false) {
            throw new InvalidArgumentException('Blog dates must use the Y-m-d format.');
        }

        return $date->format('j F Y');
    }
}
