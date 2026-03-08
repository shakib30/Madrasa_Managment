<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send an SMS to a specific phone number.
     *
     * @param string $phone
     * @param string $message
     * @return bool
     */
    public static function sendSms(string $phone, string $message): bool
    {
        // Check if SMS sending is globally active
        if (Setting::get('sms_is_active', '0') !== '1') {
            Log::info("SMS System is disabled. Did not send message to {$phone}");
            return false;
        }

        $apiUrl = Setting::get('sms_api_url');
        $apiKey = Setting::get('sms_api_key');
        $senderId = Setting::get('sms_sender_id');

        if (empty($apiUrl) || empty($apiKey) || empty($phone) || empty($message)) {
            Log::error("SMS Configuration incomplete or missing phone/message. Cannot send to {$phone}");
            return false;
        }

        try {
            // Most BD SMS providers use standard GET or POST requests.
            // Adjust the payload structure based on your specific provider (BulkSMSBD, Greenweb, etc.)

            // Example for BulkSMSBD (GET method is common):
            // http://bulksmsbd.net/api/smsapi?api_key=YOUR_API_KEY&type=text&number=NUMBER&senderid=SENDER_ID&message=MESSAGE

            // Generic POST example (adjust keys as per provider documentation):
            $response = Http::post($apiUrl, [
                'api_key' => $apiKey,
                'senderid' => $senderId,
                'number' => $phone,
                'message' => $message,
                'type' => 'text' // Common parameter
            ]);

            if ($response->successful()) {
                Log::info("SMS sent successfully to {$phone}");
                return true;
            } else {
                Log::error("Failed to send SMS to {$phone}. API Response: " . $response->body());
                return false;
            }

        } catch (\Exception $e) {
            Log::error("Exception while sending SMS to {$phone}: " . $e->getMessage());
            return false;
        }
    }
}
