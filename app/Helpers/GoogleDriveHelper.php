<?php

namespace App\Helpers;

use GuzzleHttp\Client;
use App\Models\Setting;

class GoogleDriveHelper
{
    public static function upload($filePath, $fileName)
    {
        $clientId = Setting::get('backup_google_client_id');
        $clientSecret = Setting::get('backup_google_client_secret');
        $refreshToken = Setting::get('backup_google_refresh_token');
        $folderId = Setting::get('backup_google_folder_id');

        if (!$clientId || !$clientSecret || !$refreshToken) {
            return ['success' => false, 'message' => 'Google Drive credentials missing.'];
        }

        try {
            $client = new Client();

            // 1. Get Access Token
            $response = $client->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'refresh_token' => $refreshToken,
                    'grant_type' => 'refresh_token',
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            $accessToken = $data['access_token'] ?? null;

            if (!$accessToken) {
                \Illuminate\Support\Facades\Log::error("GD Token Refresh Failed", ['response' => $data]);
                return ['success' => false, 'message' => 'Failed to obtain Access Token from Refresh Token.'];
            }

            // 2. Upload File (Multipart/Related for GD v3)
            $boundary = "-------" . uniqid();
            $metadata = [
                'name' => $fileName,
            ];
            if ($folderId) {
                $metadata['parents'] = [$folderId];
            }

            \Illuminate\Support\Facades\Log::info("GD Uploading file: $fileName using multipart/related");

            $elements = [
                [
                    'name' => 'metadata',
                    'contents' => json_encode($metadata),
                    'headers' => ['Content-Type' => 'application/json; charset=UTF-8']
                ],
                [
                    'name' => 'media',
                    'contents' => fopen($filePath, 'r'),
                    'headers' => ['Content-Type' => 'application/octet-stream']
                ]
            ];

            $body = new \GuzzleHttp\Psr7\MultipartStream($elements, $boundary);

            $response = $client->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart', [
                'headers' => [
                    'Authorization' => 'Bearer ' . trim($accessToken),
                    'Content-Type' => 'multipart/related; boundary=' . $boundary,
                ],
                'body' => $body
            ]);

            $uploadData = json_decode($response->getBody(), true);
            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                return ['success' => true, 'data' => $uploadData];
            }

            return ['success' => false, 'message' => 'GD Upload failed with status: ' . $response->getStatusCode()];

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $errorBody = json_decode($response->getBody()->getContents(), true);
            $errorMessage = $errorBody['error']['message'] ?? $e->getMessage();
            return ['success' => false, 'message' => 'GD Client Error: ' . $errorMessage];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'GD Unexpected Error: ' . $e->getMessage()];
        }
    }
}
