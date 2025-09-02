<?php
namespace RCare\FaxAPI\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\FaxAPI\Models\FaxVendor;
use RCare\FaxAPI\Models\FaxLogHistory;
use RCare\FaxAPI\Models\FaxRetryHistory;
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

// public function uploadFaxFile(Request $request)
// {
//     dd($request);
//     // Step 1: Validate incoming request
//     $request->validate([
//         'fax_file' => 'required|file|mimes:pdf,tiff,tif|max:10240', // 10MB max
//     ]);

//     // Step 2: Retrieve the personal access token (PAT) from config or env
//     $accessToken = config('services.fax_plus.token');

//     try {
//         $client = new \GuzzleHttp\Client();

//         // Step 3: Get UID of the user associated with the token
//         $userResponse = $client->request('GET', 'https://restapi.fax.plus/v3/accounts/self', [
//             'headers' => [
//                 'Authorization' => 'Bearer ' . $accessToken,
//                 'Accept'        => 'application/json',
//             ],
//         ]);

//         $userData = json_decode($userResponse->getBody()->getContents(), true);
//         $uid = $userData['uid'] ?? 'self'; // Use 'self' as fallback (not recommended for corp users)

//         // Step 4: Prepare file for upload (multipart/form-data)
//         $multipart = [
//             [
//                 'name'     => 'fax_file',
//                 'contents' => fopen($request->file('fax_file')->getRealPath(), 'r'),
//                 'filename' => $request->file('fax_file')->getClientOriginalName(),
//                 'headers'  => [
//                     'Content-Type' => $request->file('fax_file')->getMimeType(),
//                 ],
//             ],
//         ];

//         // Step 5: Upload the file to Fax.Plus
//         $uploadResponse = $client->request('POST', "https://restapi.fax.plus/v3/accounts/{$uid}/files", [
//             'headers' => [
//                 'Authorization' => 'Bearer ' . $accessToken,
//                 'Accept'        => 'application/json',
//             ],
//             'multipart' => $multipart,
//         ]);

//         $uploadData = json_decode($uploadResponse->getBody()->getContents(), true);

//         // Step 6: Return a success response with the file path
//         return response()->json([
//             'message' => 'File uploaded successfully.',
//             'file_path' => $uploadData['path'] ?? null,  // 'path' is the correct key from response
//             'uid' => $uid,
//         ], 200);

//     } catch (\GuzzleHttp\Exception\RequestException $e) {
//         Log::error('Fax Upload Error: ' . $e->getMessage());

//         $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
//         $errorBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

//         return response()->json([
//             'error' => 'Failed to upload fax file.',
//             'details' => json_decode($errorBody) ?? $errorBody,
//         ], $statusCode);
//     }
// }

public function uploadFaxFile(Request $request)
{
    $request->headers->set('Accept', 'application/json');

    // ✅ Step 1: Validate the incoming base64 string
    $request->validate([
        'fax_file_base64' => 'required|string',
    ]);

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
        $base64 = $request->input('fax_file_base64');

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








// public function sendFax(Request $request)
// {
//     // Force JSON response
//     $request->headers->set('Accept', 'application/json');

//     // Validate input
//     $validated = $request->validate([
//         'to'           => 'required|string',
//         'files'        => 'required|string',
//         'from'         => 'nullable|string',
//         'cover_page'   => 'required|string',
//         'options'      => 'nullable|string',
//         'comment'      => 'nullable|string',
//         'return_ids'   => 'nullable|boolean',
//         'vendor_id'    => 'nullable|integer',
//         'physician_id' => 'nullable|integer',
//     ]);

//     // Decode JSON fields
//     $decodedFields = [
//         'to'         => json_decode($validated['to'], true),
//         'files'      => json_decode($validated['files'], true),
//         'cover_page' => json_decode($validated['cover_page'], true),
//         'options'    => isset($validated['options']) ? json_decode($validated['options'], true) : null,
//         'comment'    => isset($validated['comment']) ? json_decode($validated['comment'], true) : null,
//     ];

//     // Validate decoded fields
//     if (!is_array($decodedFields['to']) || !is_array($decodedFields['files']) || !is_array($decodedFields['cover_page'])) {
//         return response()->json([
//             'error' => 'Invalid JSON format for "to", "files", or "cover_page".',
//         ], 422);
//     }

//     $accessToken = config('services.fax_plus.token');

//     try {
//         $client = new \GuzzleHttp\Client([
//             'base_uri' => 'https://restapi.fax.plus/v3/',
//             'headers'  => [
//                 'Authorization' => 'Bearer ' . $accessToken,
//                 'Accept'        => 'application/json',
//                 'Content-Type'  => 'application/json',
//             ],
//         ]);

//         // Get user ID (uid)
//         $userRes = $client->get('accounts/self');
//         $uid = data_get(json_decode($userRes->getBody(), true), 'uid', 'self');

//         // Prepare payload
//         $payload = [
//             'from'       => $validated['from'] ?? 'no_number',
//             'to'         => $decodedFields['to'],
//             'files'      => $decodedFields['files'],
//             'cover_page' => $decodedFields['cover_page'],
//         ];

//         if ($decodedFields['options']) {
//             $payload['options'] = $decodedFields['options'];
//         }

//         if ($decodedFields['comment']) {
//             $payload['comment'] = $decodedFields['comment'];
//         }

//         if (!empty($validated['return_ids'])) {
//             $payload['return_ids'] = true;
//         }

//         // Send fax
//         $faxRes = $client->post("accounts/{$uid}/outbox", [
//             'body' => json_encode($payload),
//         ]);

//         $faxData = json_decode($faxRes->getBody(), true);

//         // ✅ Log success
//         FaxLogHistory::create([
//             'vendor_id'    => $validated['vendor_id'] ?? null,
//             'physician_id' => $validated['physician_id'] ?? null,
//             'status'       => 'success',
//             'log'          => json_encode($faxData),
//         ]);

//         return response()->json([
//             'message' => 'Fax sent successfully.',
//             'fax_ids' => $faxData['ids'] ?? [],
//         ]);

//     } catch (\GuzzleHttp\Exception\RequestException $e) {
//         $status = $e->getResponse()?->getStatusCode() ?? 500;
//         $error  = $e->getResponse()?->getBody()->getContents() ?? $e->getMessage();

//         // ❌ Log failure
//         FaxLogHistory::create([
//             'vendor_id'    => $validated['vendor_id'] ?? null,
//             'physician_id' => $validated['physician_id'] ?? null,
//             'status'       => 'error',
//             'log'          => $error,
//         ]);

//         return response()->json([
//             'error'   => 'Failed to send fax.',
//             'details' => json_decode($error) ?? $error,
//         ], $status);
//     }
// }
public function sendVendorFax(
    string $to,
    string $base64File,
    int $physician_id,
    int $vendor_id,
    bool $return_ids = true
) {
    $from = '+18337250874';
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

        // ✅ Get account UID
        $userRes = $client->get('accounts/self');
        $userJson = json_decode($userRes->getBody()->getContents(), true);
        $uid = data_get($userJson, 'uid', 'self');

        // ✅ Prepare payload (Fax.Plus expects array of objects for files)
        $payload = [
            'from'  => $from,
            'to'    => [$to],
            'files' => [[
                'name' => 'vendor_referral.pdf',
                'data' => $base64File,
            ]],
        ];

        if ($return_ids) {
            $payload['return_ids'] = true;
        }

        // ✅ Send fax
        $faxRes = $client->post("accounts/{$uid}/outbox", [
            'body' => json_encode($payload),
        ]);

        $faxData = json_decode($faxRes->getBody()->getContents(), true);
        $faxId   = $faxData['ids'][0] ?? null;

        // ✅ Log success
        FaxLogHistory::create([
            'vendor_id'    => $vendor_id,
            'physician_id' => $physician_id,
            'fax_id'       => $faxId,
            'status'       => 'success',
            'log'          => json_encode($faxData),
        ]);

        return [
            'success' => true,
            'fax_ids' => $faxData['ids'] ?? [],
        ];
    } catch (\GuzzleHttp\Exception\RequestException $e) {
        $status = $e->getResponse()?->getStatusCode() ?? 500;
        $error  = $e->getResponse()?->getBody()->getContents() ?? $e->getMessage();

        $errorJson = json_decode($error, true) ?? ['message' => $error];

        // ❌ Log failure
        FaxLogHistory::create([
            'vendor_id'    => $vendor_id,
            'physician_id' => $physician_id,
            'status'       => 'error',
            'log'          => json_encode($errorJson),
        ]);

        return [
            'success' => false,
            'error'   => $errorJson,
            'status'  => $status,
        ];
    }
}


public function sendFax(Request $request)
{ 
    // Force JSON response
    $request->headers->set('Accept', 'application/json');

    // Validate input
    $validated = $request->validate([
        'to'           => 'required|string',
        'files'        => 'required|string',
        'from'         => 'nullable|string',
        'cover_page'   => 'required|string',
        'options'      => 'nullable|string',
        'comment'      => 'nullable|string',
        'return_ids'   => 'nullable|boolean',
        'vendor_id'    => 'nullable|integer',
        'physician_id' => 'nullable|integer',
    ]);

    // Decode JSON fields
    $decodedFields = [
        'to'         => json_decode($validated['to'], true),
        'files'      => json_decode($validated['files'], true),
        'cover_page' => json_decode($validated['cover_page'], true),
        'options'    => isset($validated['options']) ? json_decode($validated['options'], true) : null,
        'comment'    => isset($validated['comment']) ? json_decode($validated['comment'], true) : null,
    ];

    // Validate decoded fields
    if (!is_array($decodedFields['to']) || !is_array($decodedFields['files']) || !is_array($decodedFields['cover_page'])) {
        return response()->json([
            'error' => 'Invalid JSON format for "to", "files", or "cover_page".',
        ], 422);
    }

    $accessToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://restapi.fax.plus/v3/',
            'headers'  => [
                'Authorization' => "Bearer {$apiToken}",
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ],
        ]);

        // Get user ID (uid)
        $userRes = $client->get('accounts/self');
        $uid = data_get(json_decode($userRes->getBody(), true), 'uid', 'self');

        // Prepare payload
        $payload = [
            'from'       => $validated['from'] ?? 'no_number',
            'to'         => $decodedFields['to'],
            'files'      => $decodedFields['files'],
            'cover_page' => $decodedFields['cover_page'],
        ];

        if ($decodedFields['options']) {
            $payload['options'] = $decodedFields['options'];
        }

        if ($decodedFields['comment']) {
            $payload['comment'] = $decodedFields['comment'];
        }

        if (!empty($validated['return_ids'])) {
            $payload['return_ids'] = true;
        }

        // Send fax
        $faxRes = $client->post("accounts/{$uid}/outbox", [
            'body' => json_encode($payload),
        ]);

        $faxData = json_decode($faxRes->getBody(), true);

        $faxId = reset($faxData['ids']) ?? null;


        // ✅ Log success with fax_id
        FaxLogHistory::create([
            'vendor_id'    => $validated['vendor_id'] ?? null,
            'physician_id' => $validated['physician_id'] ?? null,
            'fax_id'       => $faxId, // ✅ Store this
            'status'       => 'success',
            'log'          => json_encode($faxData),
        ]);

        return response()->json([
            'message' => 'Fax sent successfully.',
            'fax_ids' => $faxData['ids'] ?? [],
        ]);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        $status = $e->getResponse()?->getStatusCode() ?? 500;
        $error  = $e->getResponse()?->getBody()->getContents() ?? $e->getMessage();

        // ❌ Log failure
        FaxLogHistory::create([
            'vendor_id'    => $validated['vendor_id'] ?? null,
            'physician_id' => $validated['physician_id'] ?? null,
            'status'       => 'error',
            'log'          => $error,
        ]);

        return response()->json([
            'error'   => 'Failed to send fax.',
            'details' => json_decode($error) ?? $error,
        ], $status);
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
        dd($userData);
        $userId = $userData['uid'] ?? null;

        

        if (!$userId) {
            return response()->json([
                'error' => 'Failed to retrieve user ID from Fax.Plus.',
            ], 500);
        }

        // Get inbox faxes
        $response = $client->get("accounts/{$userId}/inbox");

        dd($response);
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

        // Get file name from headers, fallback if not found
        $disposition = $response->getHeader('Content-Disposition')[0] ?? '';
        preg_match('/filename="(.+?)"/', $disposition, $matches);
        $filename = $matches[1] ?? "fax_{$faxId}.{$format}";

        return response($response->getBody(), 200)
            ->header('Content-Type', $response->getHeader('Content-Type')[0] ?? $mimeType)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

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






}  
