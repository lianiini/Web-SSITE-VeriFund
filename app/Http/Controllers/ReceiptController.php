<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Transaction;
use Symfony\Component\Process\Process;

class ReceiptController extends Controller
{
    // Display Add Expense page
    public function index()
    {
        $balance = Transaction::where('type', 'balance')->sum('amount');
        $expense = Transaction::where('type', 'expense')->sum('amount');

        $remaining = $balance - $expense;

        return view('add-expense', compact('remaining'));
    }

    // 1. Upload and store receipt BEFORE OCR
    public function upload(Request $request)
    {
        $request->validate([
            'receipt' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        try {
            $image = $request->file('receipt');

            // Store image in storage/app/public/receipts
            $path = $image->store('receipts', 'public');

            return response()->json([
                'success' => true,
                'message' => 'Receipt uploaded successfully.',
                'path' => $path
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Receipt upload failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 2. Scan the previously uploaded receipt
    public function parse(Request $request)
    {
        $request->validate([
            'path' => 'required|string'
        ]);

        $path = $request->input('path');

        // Only allow files inside the receipts folder
        if (
            !str_starts_with($path, 'receipts/') ||
            str_contains($path, '..') ||
            !Storage::disk('public')->exists($path)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Receipt file not found.'
            ], 404);
        }

        $imagePath = Storage::disk('public')->path($path);

        $tesseract = 'C:\\Program Files\\Tesseract-OCR\\tesseract.exe';

        try {

            // First OCR scan: Extract receipt text
            $process = new Process([
                $tesseract,
                $imagePath,
                'stdout',
                '-l',
                'eng',
                '--psm',
                '6'
            ]);

            $process->setTimeout(60);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }

            $text = trim($process->getOutput());

            // Second OCR scan: Focus on invoice numbers
            $invoiceProcess = new Process([
                $tesseract,
                $imagePath,
                'stdout',
                '-l',
                'eng',
                '--psm',
                '6',
                '-c',
                'tessedit_char_whitelist=0123456789SI#'
            ]);

            $invoiceProcess->setTimeout(60);
            $invoiceProcess->run();

            $invoiceText = $invoiceProcess->isSuccessful()
                ? $invoiceProcess->getOutput()
                : '';

            // Extract receipt information
            $receiptData = $this->parseReceipt(
                $text . "\n" . $invoiceText
            );

            return response()->json([
                'success' => true,
                'message' => 'Receipt scanned successfully!',
                'amount' => $receiptData['total'],
                'date' => $receiptData['date'],
                'reference' => $receiptData['invoice_number'],
                'path' => $path
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'OCR processing failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 3. Extract receipt information
    private function parseReceipt($text)
    {
        // DATE
        $date = null;

        if (preg_match(
            '/\b(\d{1,2}[\/-]\d{1,2}[\/-]\d{4})\b/',
            $text,
            $match
        )) {
            try {
                $format = str_contains($match[1], '-')
                    ? 'm-d-Y'
                    : 'm/d/Y';

                $date = \Carbon\Carbon::createFromFormat(
                    $format,
                    $match[1]
                )->format('Y-m-d');

            } catch (\Exception $e) {
                $date = null;
            }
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
                $total = $this->normalizeAmount($match[1]);
                break;
            }
        }

        return [
            'invoice_number' => $invoice,
            'date' => $date,
            'total' => $total
        ];
    }

    // 4. Normalize OCR amounts
    private function normalizeAmount($amount)
    {
        $amount = preg_replace('/\s+/', '', $amount);

        $amount = str_replace(',', '', $amount);

        if (preg_match('/^(\d+)\.(\d{2})\d*$/', $amount, $match)) {
            $amount = $match[1] . '.' . $match[2];
        }

        if (!is_numeric($amount)) {
            return null;
        }

        return (float) $amount;
    }
}
