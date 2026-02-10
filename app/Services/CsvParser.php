<?php

namespace App\Services;

class CsvParser
{
    public static function parse($file): array
    {
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($rows);

        return array_map(function($row) use($header) {
            return array_combine($header, $row);
        }, $rows);
    }
}
