<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class ReceiptController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'receipt' => 'required|image|mimes:jpg,jpeg,png|max:10240'
        ]);

        $image = $request->file('receipt');

        $tesseract = 'C:\\Program Files\\Tesseract-OCR\\tesseract.exe';

        // Run Tesseract using PSM 6.
        $process = new Process([
            $tesseract,
            $image->getRealPath(),
            'stdout',
            '-l',
            'eng',
            '--psm',
            '6',
            
        ]);

        $process->setTimeout(60);
        $process->run();

        if (!$process->isSuccessful()) {
            return response()->json([
                'success' => false,
                'message' => 'OCR processing failed.',
                'error' => $process->getErrorOutput()
            ], 500);
        }

        $text = trim($process->getOutput());

        // ==========================================
        // SECOND OCR SCAN FOR SALES INVOICE
        // ==========================================

        $invoiceProcess = new Process([
            $tesseract,
            $image->getRealPath(),
            'stdout',
            '-l',
            'eng',
            '--psm',
            '6',
            '-c',
            'tessedit_char_whitelist=0123456789SI#',
        ]);

        $invoiceProcess->setTimeout(60);
        $invoiceProcess->run();

        $invoiceText = $invoiceProcess->isSuccessful()
            ? $invoiceProcess->getOutput()
            : '';

        // Extract information from the OCR text.
        $receiptData = $this->parseReceipt($text, $invoiceText);

        return response()->json([
        'success' => true,
        'message' => 'Receipt scanned successfully!',
        'extracted_text' => $text,
        'receipt_data' => $receiptData
    ]);
    }
    
    private function parseReceipt($text)
    {
        // DATE
        $date = null;

        if (preg_match(
            '/\b(\d{1,2}[\/-]\d{1,2}[\/-]\d{4})\b/',
            $text,
            $match
        )) {
            $date = $match[1];
        }

        // SALES INVOICE NUMBER
        $invoice = null;

        if (preg_match(
            '/\b(?:Sales\s+Invoice|SI)\s*[#:]?\s*([A-Z0-9][A-Z0-9\/-]{3,})/i',
            $text,
            $match
        )) {
            $invoice = $match[1];
        }

        // TOTAL
        $total = null;

        $lines = preg_split('/\r\n|\r|\n/', $text);

        foreach ($lines as $line) {

            if (preg_match(
                '/(?<![A-Z])TOTAL(?:\s+DUE)?\s*[:\-]?\s*([\d,]+\.\d{2})/i',
                $line,
                $match
            )) {
                $total = (float) str_replace(',', '', $match[1]);
                break;
            }
        }

        return [
            'invoice_number' => $invoice,
            'date' => $date,
            'total' => $total
        ];
    }
    // Convert OCR amounts into PHP numbers.
    
    private function normalizeAmount($amount)
    {
        // Remove spaces.
        $amount = preg_replace('/\s+/', '', $amount);

        // Remove thousands separators.
        $amount = str_replace(',', '', $amount);

        // Keep only the first two decimal digits.
        if (preg_match('/^(\d+)\.(\d{2})\d*$/', $amount, $match)) {
            $amount = $match[1] . '.' . $match[2];
        }

        if (!is_numeric($amount)) {
            return null;
        }

        return (float) $amount;
    }

}
