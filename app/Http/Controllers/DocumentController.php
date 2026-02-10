<?php

namespace App\Http\Controllers;

use App\Services\CsvParser;
use App\Services\PdfGenerator;
use App\Services\TemplateManager;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        return view('index', [
            'templates' => TemplateManager::all()
        ]);
    }

    public function form($template)
    {
        return response()->json(
            TemplateManager::load($template)
        );
    }

    public function generate(Request $request, $template)
    {
        $config = TemplateManager::load($template);
        $rows = CsvParser::parse($request->file('csv'));

        $data = $request->except('csv');
        $data['rows'] = $rows;

        $pdf = PdfGenerator::make(
            TemplateManager::view($template),
            $data
        );

        return $pdf->download('document.pdf');
    }
}
