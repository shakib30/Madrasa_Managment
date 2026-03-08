<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class WhatsAppController extends Controller
{
    public function index()
    {
        return view('admin.whatsapp.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'message' => 'required|string',
        ]);

        $result = self::sendMessage($request->phone, $request->message);

        if ($result) {
            return redirect()->back()->with('success', 'Message sent successfully.');
        }

        return redirect()->back()->with('error', 'Failed to send message. Please check API settings.');
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'phones' => 'required|string',
            'message' => 'required|string',
        ]);

        $phones = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $request->phones)));
        $sent = 0;

        foreach ($phones as $phone) {
            if (self::sendMessage($phone, $request->message)) {
                $sent++;
            }
            usleep(500000);
        }

        return redirect()->back()->with('success', "Messages sent: {$sent}/" . count($phones));
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $result = self::sendEmailMessage($request->email, $request->subject, $request->message);

        if ($result['success']) {
            return redirect()->back()->with('success', 'Email sent successfully.');
        }

        return redirect()->back()->with('error', $result['error'] ?: 'Failed to send email. Please check mail settings.');
    }

    public function bulkEmail(Request $request)
    {
        $request->validate([
            'emails' => 'required|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $emails = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $request->emails)));
        $validEmails = array_values(array_filter($emails, fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL)));
        $sent = 0;
        $lastError = null;

        if (count($validEmails) === 0) {
            return redirect()->back()->with('error', 'No valid email address found in the list.');
        }

        foreach ($validEmails as $email) {
            $result = self::sendEmailMessage($email, $request->subject, $request->message);
            if ($result['success']) {
                $sent++;
            } else {
                $lastError = $result['error'];
            }
            usleep(300000);
        }

        if ($sent === count($validEmails)) {
            return redirect()->back()->with('success', "Emails sent: {$sent}/" . count($validEmails));
        }

        return redirect()->back()->with('error', "Emails sent: {$sent}/" . count($validEmails) . ($lastError ? " | Last error: {$lastError}" : ''));
    }

    public static function sendMessage($phone, $message)
    {
        $apiUrl = Setting::get('whatsapp_api_url');
        $apiToken = Setting::get('whatsapp_api_token');

        if (empty($apiUrl) || empty($apiToken)) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $apiToken,
            ])->post($apiUrl, [
                        'target' => $phone,
                        'message' => $message,
                    ]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function sendEmailMessage($email, $subject, $message)
    {
        $mailConfig = self::applySmtpConfigurationFromSettings();
        $mailConfigError = $mailConfig['error'];
        if ($mailConfigError) {
            return ['success' => false, 'error' => $mailConfigError];
        }

        try {
            Mail::mailer('smtp')->raw($message, function ($mail) use ($email, $subject, $mailConfig) {
                $mail->from($mailConfig['from_address'], $mailConfig['from_name']);
                $mail->to($email)->subject($subject);
            });

            return ['success' => true, 'error' => null];
        } catch (\Throwable $e) {
            Log::error('Bulk sender email failed', [
                'message' => $e->getMessage(),
                'target_email' => $email,
                'smtp_host' => config('mail.mailers.smtp.host'),
                'smtp_port' => config('mail.mailers.smtp.port'),
                'smtp_username' => config('mail.mailers.smtp.username'),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function sendMailable($email, \Illuminate\Mail\Mailable $mailable)
    {
        $mailConfig = self::applySmtpConfigurationFromSettings();
        $mailConfigError = $mailConfig['error'];
        if ($mailConfigError) {
            return ['success' => false, 'error' => $mailConfigError];
        }

        try {
            Mail::mailer('smtp')->to($email)->send($mailable);
            return ['success' => true, 'error' => null];
        } catch (\Throwable $e) {
            Log::error('Mailable send failed', [
                'message' => $e->getMessage(),
                'target_email' => $email,
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private static function applySmtpConfigurationFromSettings()
    {
        $host = trim((string) Setting::get('smtp_host'));
        $port = (int) Setting::get('smtp_port', 587);
        $username = trim((string) Setting::get('smtp_username'));
        $password = (string) Setting::get('smtp_password');
        $fromAddress = trim((string) Setting::get('email'));
        $fromName = trim((string) Setting::get('site_name_en'));
        $encryption = $port === 465 ? 'ssl' : 'tls';

        if ($host === '' && str_ends_with(strtolower($username), '@gmail.com')) {
            $host = 'smtp.gmail.com';
        }

        if ($host === '') {
            return ['error' => 'SMTP host is missing. Go to Settings > Email (SMTP) and set SMTP Host.'];
        }

        if ($username === '' || $password === '') {
            return ['error' => 'SMTP username or password is missing.'];
        }

        if ($fromAddress === '' || str_ends_with(strtolower($fromAddress), '@example.com')) {
            $fromAddress = $username;
        }

        if ($fromName === '') {
            $fromName = trim((string) Setting::get('site_name', 'Madrasa Management'));
        }

        // Avoid raw MIME encoded-word display issues in some clients by preferring ASCII sender name.
        if (preg_match('/[^\x20-\x7E]/', $fromName)) {
            $fromName = 'Madrasa Management';
        }

        if ($fromAddress === '') {
            return ['error' => 'From email address is missing in settings.'];
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => $port,
            'mail.mailers.smtp.encryption' => $encryption,
            'mail.mailers.smtp.username' => $username,
            'mail.mailers.smtp.password' => $password,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);

        app('mail.manager')->forgetMailers();

        return [
            'error' => null,
            'from_address' => $fromAddress,
            'from_name' => $fromName,
        ];
    }
}
