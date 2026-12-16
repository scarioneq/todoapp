<?php

namespace App\Support;

class PluralRu
{

    public static function pluralize(int $count, string $one, string $few, string $many): string
    {
        $count = abs($count) % 100;
        $last = $count % 10;

        if ($count > 10 && $count < 20) {
            return $many;
        }

        if ($last > 1 && $last < 5) {
            return $few;
        }

        if ($last === 1) {
            return $one;
        }

        return $many;
    }
}
