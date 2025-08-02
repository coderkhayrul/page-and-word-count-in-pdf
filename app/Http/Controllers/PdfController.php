<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;

class PdfController extends Controller
{
    public function analyzePdf(Request $request)
    {
        // Validate PDF upload
        $request->validate([
            'pdf' => 'required|file|mimes:pdf|max:10000',
        ]);

        // Store uploaded file in public/pdfs
        $file = $request->file('pdf');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('pdfs'), $filename);

        // Absolute path to the PDF in public folder
        $absolutePath = public_path('pdfs/' . $filename);

        // Parse the PDF
        $pdfParser = new Parser();
        $pdf = $pdfParser->parseFile($absolutePath);

        // Count pages
        $pages = count($pdf->getPages());

        // Extract text & count words
        $text = $pdf->getText();
        $wordCount = str_word_count($text);

        // Return result
        return response()->json([
            'pages' => $pages,
            'word_count' => $wordCount,
        ]);

    }
}
