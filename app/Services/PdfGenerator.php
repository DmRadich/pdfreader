<?php

namespace App\Services;

use PDF;

class PdfGenerator
{
    public static function make(string $view, array $data)
    {
        return Pdf::loadView($view, $data);
    }
}
