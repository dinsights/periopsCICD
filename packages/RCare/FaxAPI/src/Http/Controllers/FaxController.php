<?php
namespace RCare\FaxAPI\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\FaxAPI\Models\FaxVendor;
use RCare\FaxAPI\Models\FaxLogHistory;
use RCare\FaxAPI\Models\FaxRetryHistory;
use RCare\FaxAPI\Models\VendorReferalOrder;
use RCare\FaxAPI\Models\WebhookEventRecevied;
use Carbon\Carbon;
use DB;
use DataTables;
use Session;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Str;
use Exception;
use RCare\API\Models\ApiException; 
use Illuminate\Support\Facades\Http;

class FaxController  extends Controller {

  public function getFaxAccounts(Request $request)
    {
        // Hardcoded Bearer Token for Fax.Plus API (replace with your actual token)
       // $accessToken = 'alohi_pat_TQPFjRibEtRFFG55pFww8L_3GSoT5ufgGCMWT2cls6r9Blbd2orcyRVCtHOKq4bcdWWvR96Fpnk2cG6w31';
       $accessToken = config('services.fax_plus.token');
        // Optional client_id header
        $clientId = $request->input('client_id');

        $headers = [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $accessToken,
        ];

        if (!empty($clientId)) {
            $headers['x-fax-clientid'] = $clientId;
        }

        try {
            $client = new Client();

            $response = $client->request('GET', 'https://restapi.fax.plus/v3/accounts', [
                'headers' => $headers,
            ]);

            $body = $response->getBody()->getContents();

            // Return decoded JSON response with 200 status
            return response()->json(json_decode($body), 200);

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Log::error('Fax API Error: ' . $e->getMessage());

            $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
            $errorBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

            return response()->json([
                'error' => 'Failed to fetch fax accounts.',
                'details' => json_decode($errorBody) ?? $errorBody,
            ], $statusCode);
        }
    }

    public function getFaxUserIdFromToken()
{
    $accessToken = config('services.fax_plus.token'); // Or however you're passing it

    try {
        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', 'https://restapi.fax.plus/v3/accounts/self', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        return response()->json($data, 200);

        // Return the UID from the response
        // return response()->json([
        //     'uid' => $data['uid'] ?? null,
        //     'account_type' => $data['account_type'] ?? null,
        //     'email' => $data['email'] ?? null
        // ], 200);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        Log::error('Failed to get Fax.Plus UID: ' . $e->getMessage());

        $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
        $errorBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

        return response()->json([
            'error' => 'Failed to fetch user data.',
            'details' => json_decode($errorBody) ?? $errorBody,
        ], $statusCode);
    }
}


// public function getFaxById($faxId)
// {
    

//     $faxTrimId = trim($faxId); // ← Fix newline issue here


//     $accessToken = config('services.fax_plus.token'); // Store this in config/services.php

//     $headers = [
//         'Accept' => 'application/json',
//         'Authorization' => 'Bearer ' . $accessToken,
//     ];

//     try {
//         $client = new Client();

//         $response = $client->request('GET', "https://restapi.fax.plus/v3/accounts/self/faxes/{$faxTrimId}", [
//             'headers' => $headers,
//         ]);

//         $body = $response->getBody()->getContents();

//         // $data = json_decode($response->getBody(), true);

//         $data = json_decode($body, true);

//         return $data['status'] ?? 'unknown';


//        // return response()->json(['status' => $status], 200); // it giving only status as response

//        // return response()->json(json_decode($body), 200); // it giving all details 

//     } catch (\GuzzleHttp\Exception\RequestException $e) {
//         Log::error('Fax API Error: ' . $e->getMessage());

//         $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
//         $errorBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

//          return 'error';

//         // return response()->json([
//         //     'error' => 'Failed to fetch fax.',
//         //     'details' => json_decode($errorBody) ?? $errorBody,
//         // ], $statusCode);
//     }
// }




public static function uploadPdfFaxFile($fax_file_base64){
       $accessToken = config('services.fax_plus.token');
    try {
        // ✅ Step 2: Get the user ID (uid)
        $userClient = new \GuzzleHttp\Client();
        $userResponse = $userClient->get('https://restapi.fax.plus/v3/accounts/self', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
        ]);

        $uid = json_decode($userResponse->getBody(), true)['uid'] ?? 'self';

        // ✅ Step 3: Convert base64 to a temp file
        $base64 = $fax_file_base64;//equest->input('fax_file_base64');

        // Clean base64 (remove prefix if present)
        if (str_contains($base64, ',')) {
            [$meta, $base64] = explode(',', $base64);
        }

        $decodedData = base64_decode($base64);

        if (!$decodedData) {
            return response()->json(['error' => 'Invalid base64 string'], 422);
        }

        // Detect MIME (optional but useful)
        $finfo = finfo_open();
        $mimeType = finfo_buffer($finfo, $decodedData, FILEINFO_MIME_TYPE);
        finfo_close($finfo);

        // Set extension (default to PDF)
        $extension = ($mimeType === 'image/tiff') ? 'tiff' : 'pdf';
        $filename = 'fax_' . now()->timestamp . '.' . $extension;

        // Save to temporary file
        $tempPath = storage_path('app/temp_' . $filename);
        file_put_contents($tempPath, $decodedData);

        // ✅ Step 4: Send the file to Fax.Plus
        $client = new \GuzzleHttp\Client();
        $uploadResponse = $client->request('POST', "https://restapi.fax.plus/v3/accounts/{$uid}/files", [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
            'multipart' => [
                [
                    'name'     => 'fax_file',
                    'contents' => fopen($tempPath, 'r'),
                    'filename' => $filename,
                    'headers'  => [
                        'Content-Type' => $mimeType,
                    ],
                ],
            ],
        ]);

        // ✅ Clean up temp file
        unlink($tempPath);

        // ✅ Return success response
        $uploadData = json_decode($uploadResponse->getBody(), true);

        return response()->json([
            'message'   => 'File uploaded successfully via base64.',
            'file_path' => $uploadData['path'] ?? null,
            'uid'       => $uid,
        ], 200);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        return response()->json([
            'error'   => 'Failed to upload fax file.',
            'details' => json_decode($e->getResponse()?->getBody()?->getContents()) ?? $e->getMessage(),
        ], $e->getResponse()?->getStatusCode() ?? 500);
    }
}



public static function sendVendorFax(
    string $to,
    string $fileId,
    array $cover_page = [],
    array $options = [],
    ?string $comment = null,
    int $physician_id,
    int $vendor_id,
    int $referral_id,
    bool $return_ids = true,
    ?string $order_type = null,
    ?string $order_status = null
) {



    $from = '+18337250874'; // Your Fax.Plus number
    $apiToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://restapi.fax.plus/v3/',
            'headers'  => [
                'Authorization' => 'Bearer ' . $apiToken,
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ],
        ]);

        // ✅ Get Fax.Plus user UID
        $userRes = $client->get('accounts/self');
        $uid = data_get(json_decode($userRes->getBody(), true), 'uid', 'self');
        // dd($fileId);
        if ($fileId == null || $fileId == "null") {
            //throw new \Exception('File ID is required to send a fax.');
            return response()->json(['success' => false, 'message' => 'File ID is required to send a fax.']);
        }

        // ✅ Prepare payload as required
        $payload = [
            'from'       => $from,
            'to'         => [$to],
            'files'      => [$fileId], // ✅ Must be a flat array
            'return_ids' => $return_ids,
        ];


        if (!empty($cover_page)) {
            $payload['cover_page'] = $cover_page;
        }

        if (!empty($options)) {
            $payload['options'] = $options;
        }

        if (!empty($comment)) {
            $payload['comment'] = ['text' => $comment];
        }

        \Log::info('📤 Sending Fax Payload', $payload);

        $faxRes = $client->post("accounts/{$uid}/outbox", [
            'body' => json_encode($payload),
        ]);


        $faxData = json_decode($faxRes->getBody(), true);

        // ✅ Extract the fax ID from the response
        $faxId = $faxData['ids'][$to] ?? null;
       \Log::info('📬 Fax sent. Response:', $faxData);
        
        // ✅ Log in DB
        FaxLogHistory::create([
            'vendor_id'    =>  $vendor_id,
            'physician_id' =>  $physician_id,
            'fax_id'       =>  $faxId,
            'status'       =>  'Pending',
            'log'          =>  json_encode($faxData),
            'fax_from'     =>  $from,
            'fax_to'       =>  $to,
            'patient_referral_id' =>  $referral_id,
            'order_id' => (string) Str::uuid(),
            'order_type' => $order_type,
            'order_status' => 'Pending',
        ]);


        return [
            'success' => true,
            'message' => 'Fax sent successfully.',
            'fax_id'  => $faxId,
            'status'  =>  'Pending',
            'fax_ids' => $faxData['ids'] ?? [],
        ];

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        $status = $e->getResponse()?->getStatusCode() ?? 500;
        $errorBody = $e->getResponse()?->getBody()?->getContents() ?? $e->getMessage();

        \Log::error('❌ Fax send failed (RequestException)', [
            'status' => $status,
            'error'  => $errorBody,
        ]);

        FaxLogHistory::create([
            'vendor_id'    => $vendor_id,
            'physician_id' => $physician_id,
            'status'       => $status ?? 'error',
            'log'          => $errorBody,
            'fax_from'     =>  $from,
            'fax_to'     =>  $to,
            'patient_referral_id' =>  $referral_id,

        ]);

        // return [
        //     'success' => false,
        //     'error'   => json_decode($errorBody) ?? $errorBody,
        //     'status'  => $status,
        // ];
        
        return response()->json(['success' => false, 'message' => json_decode($errorBody) ?? $errorBody, 'status'  => $status]);

    } catch (\Exception $e) {
        \Log::error('❌ General Fax Error', ['message' => $e->getMessage()]);

        FaxLogHistory::create([
            'vendor_id'    => $vendor_id,
            'physician_id' => $physician_id,
            'status'       => 'error',
            'log'          => $e->getMessage(),
        ]);

        // return [
        //     'success' => false,
        //     'error'   => $e->getMessage(),
        //     'status'  => 500,
        // ];
        return response()->json(['success' => false, 'message' => $e->getMessage(), 'status'  => 500]);

    }
}

//Send Fax Status Check API --------- 1 check
public function checkFaxStatus($faxId, Request $request)
{
    $request->headers->set('Accept', 'application/json');

    $accessToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://restapi.fax.plus/v3/',
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
            ],
        ]);

        Log::info('Checking fax status', [
            'fax_id' => $faxId,
            'request_url' => "https://restapi.fax.plus/v3/faxes/{$faxId}",
        ]);

        // Fetch from Fax.Plus
        $response = $client->get("faxes/{$faxId}");
        $faxStatus = json_decode($response->getBody(), true);

        // Step 1: Find matching fax log
        $faxLog = FaxLogHistory::where('fax_id', $faxId)->first();

        if ($faxLog) {
            // Step 2: Count failed retries
            $failedRetries = FaxRetryHistory::where('fax_log_id', $faxLog->id)
                ->where('status', 'failed')
                ->count();

            if ($failedRetries >= 2 && !str_starts_with($faxLog->status, 'Failed')) {
                // Step 3: Update final status
                $lastError = FaxRetryHistory::where('fax_log_id', $faxLog->id)
                    ->where('status', 'failed')
                    ->latest()
                    ->value('error');

                $finalStatus = "Failed after 3 attempts: " . ($lastError ?: 'Unknown error');

                $faxLog->update([
                    'status' => $finalStatus,
                ]);

                Log::warning("Fax {$faxId} marked as failed after 3 attempts.", [
                    'fax_log_id' => $faxLog->id,
                    'error' => $lastError,
                ]);
            }
        }

        return response()->json([
            'message' => 'Fax status retrieved.',
            'status' => $faxStatus['status'],
            'data'   => $faxStatus,
        ]);

    } catch (\Exception $e) {
        $status = $e->getResponse()?->getStatusCode();
        $body = $e->getResponse()?->getBody()?->getContents();

        Log::error('Fax.Plus API error', [
            'fax_id' => $faxId,
            'status' => $status,
            'error_body' => $body,
        ]);

        return response()->json([
            'error'   => 'Failed to fetch fax status.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


//Retry API Endpoint ----------- 2 check ----- succesful run this api
public function retryFax($faxId)
{
    $faxLog = FaxLogHistory::where('fax_id', $faxId)->first(); 

    if (!$faxLog) {
        return response()->json(['error' => 'Fax not found.'], 404);
    }

    // Get existing retry row (should only ever be one per fax_log)
    $retryEntry = FaxRetryHistory::where('fax_log_id', $faxLog->id)->first();

    if ($retryEntry) {
        // Already retried before
        $currentRetryNum = $retryEntry->retry_num;

        if ($currentRetryNum >= 3) {
            return response()->json(['error' => 'Retry limit reached (3 attempts made).'], 422);
        }

        $retryNumber = $currentRetryNum + 1;
        $retryEntry->update([
            'retry_num'    => $retryNumber,
            'status'       => 'pending',
            'attempted_at' => now()->addMinutes(15),
        ]);
    } else {
        // First retry
        FaxRetryHistory::create([
            'fax_log_id'   => $faxLog->id,
            'retry_num'    => 1,
            'status'       => 'pending',
            'attempted_at' => now()->addMinutes(15),
        ]);

        $retryNumber = 1;
    }

    // ✅ If retry_num reaches 3 AND it's failed, update FaxLogHistory
    if (isset($retryEntry) && $retryEntry->retry_num == 3) {
        if ($retryEntry->status === 'failed' && !str_starts_with($faxLog->status, 'Failed')) {
            $lastError = $retryEntry->error ?? 'Unknown error';

            $finalStatus = "Failed after 3 attempts: {$lastError}";

            $faxLog->update([
                'status' => $finalStatus,
            ]);

            Log::warning("Fax {$faxId} marked as failed after 3 attempts.", [
                'fax_log_id' => $faxLog->id,
                'error' => $lastError,
            ]);
        }
    }

    return response()->json([
        'message' => "Retry #{$retryNumber} scheduled.",
    ]);
}


//Webhook Handler API --------- 3 check ----- succesful run this api
public function faxWebhook(Request $request)
{
    // Force JSON response in request headers (if you want)
    $request->headers->set('Accept', 'application/json');

    // Load access token (if needed for any use in webhook)
    $accessToken = config('services.fax_plus.token');

    $data = $request->all();

    $faxId = $data['fax_id'] ?? null;
    $status = $data['status'] ?? null;

    if (!$faxId || !$status) {
        return response()->json(['error' => 'Invalid webhook payload.'], 422);
    }

    // Using raw query to find faxLog where 'log' JSON contains 'fax_id' as a value inside 'ids' object
    $faxLog = \DB::table('ren_core.fax_log_history')
        ->whereRaw("EXISTS (
            SELECT 1 FROM jsonb_each_text(log->'ids') as kv(key, value)
            WHERE value = ?
        )", [$faxId])
        ->first();

    if ($faxLog) {
        // Update the record
        \DB::table('ren_core.fax_log_history')
            ->where('id', $faxLog->id)
            ->update([
                'status' => $status,
                'log' => json_encode($data),
            ]);
    }

    return response()->json(['message' => 'Status updated.']);
}



//Received Fax Status API -------- 4 check 
public function receivedFaxes(Request $request)
{
    // ✅ Force JSON response
    $request->headers->set('Accept', 'application/json');

    $accessToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://restapi.fax.plus/v3/',
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
            ],
        ]);

        // Get user ID first
        $userRes = $client->get('accounts/self');
        $userData = json_decode($userRes->getBody(), true);
        $userId = $userData['uid'] ?? null;

        

        if (!$userId) {
            return response()->json([
                'error' => 'Failed to retrieve user ID from Fax.Plus.',
            ], 500);
        }

        // Get inbox faxes
        $response = $client->get("accounts/{$userId}/inbox");

        $faxes = json_decode($response->getBody(), true);

        return response()->json([
            'message' => 'Received faxes retrieved.',
            'data' => $faxes,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to fetch received faxes.',
            'details' => $e->getMessage(),
        ], 500);
    }
}

//get specific fax details and resceived fax status 
public function getReceivedFaxById(Request $request, $faxId)
{
    // Set Accept header to expect JSON
    $request->headers->set('Accept', 'application/json');

    $accessToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://restapi.fax.plus/v3/',
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
        ]);

        // Call the Fax.Plus API to get the received fax
        $response = $client->get("accounts/self/faxes/{$faxId}");
        $faxDetails = json_decode($response->getBody(), true);

        return response()->json([
            'message' => 'Received fax details retrieved.',
            'data'    => $faxDetails,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error'   => 'Failed to fetch received fax.',
            'details' => $e->getMessage(),
        ], 500);
    }
}

//download fax file 
public function downloadFaxFile($faxId, Request $request)
{
    // Set the Accept header for Laravel's internal request handling
    $request->headers->set('Accept', 'application/json');

    $accessToken = config('services.fax_plus.token'); // Your Fax.Plus token

    // Read optional format from query parameter (default to PDF)
    $format = strtolower($request->query('format', 'pdf'));

    // Validate format
    if (!in_array($format, ['pdf', 'tiff'])) {
        return response()->json(['error' => 'Invalid format. Allowed: pdf, tiff'], 422);
    }

    // Set appropriate MIME type for the requested format
    $mimeType = $format === 'tiff' ? 'image/tiff' : 'application/pdf';

    try {
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://restapi.fax.plus/v3/',
        ]);

        $response = $client->get("accounts/self/files/{$faxId}", [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => $mimeType,
            ],
            'query' => [
                'user_id' => 'self',
            ],
            'stream' => true,
        ]);

          // ✅ Update the fax record's status to "fax_read"
        FaxLogHistory::where('fax_id', $faxId)->update([
            'status' => 'fax_read',
        ]);

        // Get file name from headers, fallback if not found
        $disposition = $response->getHeader('Content-Disposition')[0] ?? '';
        preg_match('/filename="(.+?)"/', $disposition, $matches);
        $filename = $matches[1] ?? "fax_{$faxId}.{$format}";

        return response($response->getBody(), 200)
            ->header('Content-Type', $response->getHeader('Content-Type')[0] ?? $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');

    } catch (\Exception $e) {
        Log::error('Failed to download fax file', [
            'fax_id' => $faxId,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'error' => 'Unable to download fax file.',
            'details' => $e->getMessage(),
        ], 500);
    }
}

//Send Vendor Portal 
 public static function sendVendorPortal( int $vendor_id,
    int $physician_id,
    ?int $patient_referral_id = null,
    ?string $order_type = null,
    ?string $order_status = null)
    {
        $order = VendorReferalOrder::create([
        'order_id' => (string) Str::uuid(),
        'vendor_id' => $vendor_id,
        'physician_id' => $physician_id,
        'patient_referral_id' => $patient_referral_id,
        'fax_from' => null, // optional: remove or set dynamically
        'fax_to' => null,   // optional: remove or set dynamically
        'status' => 'Pending',
        'log' => null,
        'order_type' => $order_type,
        'order_status' => 'Pending',
    ]);

        return response()->json([
            'success' => true,
            'message' => 'Vendor portal order saved successfully.',
            'data' => $order
        ]);
    }

    //Handle Send Vendor
public function handleSendVendor(
    string $method_type,
    int $vendor_id,
    int $physician_id,
    ?int $patient_referral_id = null,
    ?string $order_type = null,
    ?string $order_status = null,
    ?string $to = null,
    ?string $file_id = null,
    array $cover_page = [],
    array $options = [],
    ?string $comment = null,
) {
    try {
        if ($method_type === 'fax') {
            if (!$to || !$file_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fax requires "to" and "file_id" parameters.'
                ], 422);
            }

            $result = self::sendVendorFax(
                $to,
                $file_id,
                $cover_page,
                $options,
                $comment,
                $physician_id,
                $vendor_id,
                $patient_referral_id ?? 0,
                true
            );

            return response()->json($result);
        }

        if ($method_type === 'portal') {
            $result = $this->sendVendorPortal(
                $vendor_id,
                $physician_id,
                $patient_referral_id,
                $order_type,
                $order_status ?? 'pending'
            );

            return $result; // This already returns a JSON response
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid method_type. Allowed values: fax, portal.',
        ], 422);

    } catch (\Exception $e) {
        \Log::error('Error in handleSendVendor: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while sending.',
            'error'   => $e->getMessage(),
        ], 500);
    }
}



// public function registerWebhook(Request $request)
// {
//     $events = ['fax_received', 'fax_sent', 'fax_page_received'];

//     $accessToken = config('services.fax_plus.token');
//     $targetUrl = url('/FaxAPI/webhook/receive'); // Must be public & HTTPS

//     $responses = [];

//     foreach ($events as $event) {
//         $response = Http::withHeaders([
//             'Authorization' => 'Bearer ' . $accessToken,
//             'Accept' => 'application/json',
//             'Content-Type' => 'application/json',
//         ])->post('https://restapi.fax.plus/v3/hooks', [
//             'target' => $targetUrl,
//             'event' => $event,
//         ]);

//         $responses[$event] = $response->json();
//     }

//     return response()->json([
//         'message' => 'Webhooks registered',
//         'responses' => $responses,
//     ]);
// }

public function registerWebhook(Request $request)
{
    $events = ['fax_received', 'fax_sent', 'fax_page_received'];
    $accessToken = config('services.fax_plus.token');
    $targetUrl = url('/FaxAPI/webhook/receive'); // Must be public & HTTPS

    $responses = [];

    try {
        // ✅ Get currently registered webhooks
        $existingHooksResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Accept'        => 'application/json',
        ])->get('https://restapi.fax.plus/v3/hooks');

        $existingEvents = collect($existingHooksResponse->json() ?? [])
            ->pluck('event')
            ->all();

        foreach ($events as $event) {
            if (in_array($event, $existingEvents)) {
                $responses[$event] = 'Already registered';
                continue;
            }

            // ✅ Register the webhook for the missing event
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ])->post('https://restapi.fax.plus/v3/hooks', [
                'target' => $targetUrl,
                'event'  => $event,
            ]);

            $responses[$event] = $response->json();

        }


        return response()->json([
            'message'   => 'Webhook registration completed.',
            'responses' => $responses,
        ]);

    } catch (\Exception $e) {
        \Log::error('❌ Failed to register webhooks', [
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'error'   => 'Failed to register webhooks.',
            'details' => $e->getMessage(),
        ], 500);
    }
}



public function handleWebhook(Request $request)
{
    // Log full incoming request
    Log::info('📩 Webhook Received:', $request->all());

    $data = $request->all();

    $latestRow  = FaxLogHistory::latest('id')->first();

    if ($latestRow) {
        $faxId = $latestRow->fax_id;
    }

    try {

        if($faxId == $data['data']['id'])
        {
        // Prepare data for insertion
        WebhookEventRecevied::create([
            'hook_id'      => $data['hook']['id'] ?? null, // fallback to UUID if not provided
            'event'        => $data['hook']['event'] ?? null,
            'event_time'   => $data['hook']['event_time'] ?? null,
            'target'       => $data['hook']['target'] ?? null,
            'fax_id'       => $data['data']['id'] ?? null,                 // nested fax_id in data.id
            'uid'          => $data['data']['uid'] ?? null,
            'pages'        => $data['data']['pages'] ?? null,
            'from_number'  => $data['data']['from'] ?? null,
            'to_number'    => $data['data']['to'] ?? null,
            'start_time'   => isset($data['data']['start_time']) ? now()->parse($data['data']['start_time']) : null,
            'file_id'      => $data['data']['file'] ?? null,
            'file_name'    => $data['data']['file_name'] ?? null,
            'status'       => $data['data']['status'] ?? null,
            'cost'         => $data['data']['cost'] ?? null,
            'raw_payload'  => $data,  // store full request payload for auditing
            'received_at'  => now(),
        ]);

        $latestRow->update([
        'status' => $data['hook']['event'] ?? 'Unknown',
            ]);

        return response()->json(['message' => 'Webhook received and stored'], 200);
    }

    } catch (\Exception $e) {
        Log::error('❌ Failed to store webhook event', ['error' => $e->getMessage()]);

        return response()->json(['error' => 'Failed to store webhook event'], 500);
    }
}



}  
