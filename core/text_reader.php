<?php
use Smalot\PdfParser\Parser;

class TextReader {
    public static function extractPDFText($filePath) {
        $parser = new Parser();
        $pdf = $parser->parseFile($filePath);
        return $pdf->getText();
    }
}
