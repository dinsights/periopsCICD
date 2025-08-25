<?php
namespace RCare\FaxAPI\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\FaxAPI\Models\FaxVendor;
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

        // Return the UID from the response
        return response()->json([
            'uid' => $data['uid'] ?? null,
            'account_type' => $data['account_type'] ?? null,
            'email' => $data['email'] ?? null
        ], 200);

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

public function uploadFaxFile(Request $request)
{
    // Step 1: Validate incoming request
    $request->validate([
        'fax_file' => 'required|file|mimes:pdf,tiff,tif|max:10240', // 10MB max
    ]);

    // Step 2: Retrieve the personal access token (PAT) from config or env
    $accessToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client();

        // Step 3: Get UID of the user associated with the token
        $userResponse = $client->request('GET', 'https://restapi.fax.plus/v3/accounts/self', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
        ]);

        $userData = json_decode($userResponse->getBody()->getContents(), true);
        $uid = $userData['uid'] ?? 'self'; // Use 'self' as fallback (not recommended for corp users)

        // Step 4: Prepare file for upload (multipart/form-data)
        $multipart = [
            [
                'name'     => 'fax_file',
                'contents' => fopen($request->file('fax_file')->getRealPath(), 'r'),
                'filename' => $request->file('fax_file')->getClientOriginalName(),
                'headers'  => [
                    'Content-Type' => $request->file('fax_file')->getMimeType(),
                ],
            ],
        ];

        // Step 5: Upload the file to Fax.Plus
        $uploadResponse = $client->request('POST', "https://restapi.fax.plus/v3/accounts/{$uid}/files", [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
            'multipart' => $multipart,
        ]);

        $uploadData = json_decode($uploadResponse->getBody()->getContents(), true);

        // Step 6: Return a success response with the file path
        return response()->json([
            'message' => 'File uploaded successfully.',
            'file_path' => $uploadData['path'] ?? null,  // 'path' is the correct key from response
            'uid' => $uid,
        ], 200);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        Log::error('Fax Upload Error: ' . $e->getMessage());

        $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
        $errorBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

        return response()->json([
            'error' => 'Failed to upload fax file.',
            'details' => json_decode($errorBody) ?? $errorBody,
        ], $statusCode);
    }
}

public function sendFax(Request $request)
{
    // Step 1: Validate incoming request
    $request->validate([
        'to'         => 'required|array',
        'to.*'       => 'string|starts_with:+', // Ensure valid fax numbers
        'file_path'  => 'required|string',
        'from'       => 'nullable|string', // Optional, default to 'no_number' for corp
    ]);

    $accessToken = config('services.fax_plus.token');

    try {
        $client = new \GuzzleHttp\Client();

        // Step 2: Get UID from token (same as in upload logic)
        $userResponse = $client->request('GET', 'https://restapi.fax.plus/v3/accounts/self', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
            ],
        ]);

        $userData = json_decode($userResponse->getBody()->getContents(), true);
        $uid = $userData['uid'] ?? 'self';

        // Step 3: Prepare payload for sending fax
        $payload = [
            'from'  => $request->input('from', 'no_number'), // 'no_number' if corp account has none
            'to'    => $request->input('to'),                // Array of destination numbers
            'files' => [$request->input('file_path')],       // File path from upload
        ];

        // Step 4: Send POST request to Fax.Plus Outbox
        $response = $client->request('POST', "https://restapi.fax.plus/v3/accounts/{$uid}/outbox", [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ],
            'body' => json_encode($payload),
        ]);

        $responseData = json_decode($response->getBody()->getContents(), true);

        return response()->json([
            'message' => 'Fax sent successfully.',
            'fax_ids' => $responseData['ids'] ?? [],
        ], 200);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        Log::error('Fax Send Error: ' . $e->getMessage());

        $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
        $errorBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

        return response()->json([
            'error' => 'Failed to send fax.',
            'details' => json_decode($errorBody) ?? $errorBody,
        ], $statusCode);
    }
}



 


}  
