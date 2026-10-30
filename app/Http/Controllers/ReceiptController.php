<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;

class ReceiptController extends Controller
{
    // Step 1: Parse the receipt via OpenAI and return JSON to auto-fill the form
    public function parseAjax(Request $request)
    {
        // 1. Ensure the file was actually uploaded
        if (!$request->hasFile('receipt_photo')) {
            return response()->json(['error' => 'No receipt photo detected in request.'], 422);
        }

        $file = $request->file('receipt_photo');

        if (!$file->isValid()) {
            return response()->json(['error' => 'The uploaded file is invalid.'], 422);
        }

        // 2. Ensure OpenAI API key exists
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'OpenAI API key is missing from your .env file.'], 500);
        }

        // 3. Store and encode the image
        $path = $file->store('receipts', 'public');
        $base64Image = base64_encode(file_get_contents($file->getRealPath()));
        $mimeType = $file->getMimeType();
        $dataUri = "data:{$mimeType};base64,{$base64Image}";

        // 4. Send request to OpenAI
        $response = Http::withoutVerifying()
                        ->withToken($apiKey)
                        ->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Extract merchant name as "title", total amount as float "amount", date as "date" (YYYY-MM-DD format if found, otherwise leave blank), and category (Events, Supplies, Equipment, Transportation, Print, Food, Others) as "category". Return strict JSON format: {"title": "", "amount": 0.00, "date": "", "category": ""}'
                ],
                [
                    'role' => 'user',
                    'content' => [
                        ['type' => 'text', 'text' => 'Extract data from this receipt image:'],
                        ['type' => 'image_url', 'image_url' => ['url' => $dataUri]]
                    ]
                ]
            ]
        ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'AI parsing failed from OpenAI', 
                'details' => $response->json()
            ], 500);
        }

        $content = json_decode($response->json('choices.0.message.content'), true);
        $content['path'] = $path;

        return response()->json($content);
    }
}