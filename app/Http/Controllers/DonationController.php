<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\FundSource;
use App\Models\Income;
use App\Models\PaymentMethod;
use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:donation-manage')->except(['publicForm', 'storePublic']);
    }

    public function history(Request $request)
    {
        $query = Donation::query()->whereIn('status', ['approved', 'rejected']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('donor_name', 'like', "%{$search}%")
                    ->orWhere('receipt_no', 'like', "%{$search}%")
                    ->orWhere('donor_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        $perPage = $request->input('per_page', 10);
        $donations = $query->latest('date')->latest('id')->paginate($perPage);

        $fundSources = FundSource::where('status', true)->orderBy('name')->get();
        // Keep stats basic for history or omitted if needed. We'll pass them down.
        $grandTotal = Donation::where('status', 'approved')->sum('amount');
        $fundStats = [];

        foreach ($fundSources as $source) {
            $collected = Donation::whereRaw('LOWER(category) = ?', [mb_strtolower($source->name)])
                ->where('status', 'approved')
                ->sum('amount');

            $allocated = \App\Models\ScholarshipFundTransaction::whereRaw('LOWER(source) = ?', [mb_strtolower($source->name)])
                ->where('type', 'credit')
                ->sum('amount');

            $fundStats[] = (object) [
                'name' => $source->name,
                'collected' => $collected,
                'allocated' => $allocated,
                'balance' => $collected - $allocated
            ];
        }

        $settings = Setting::all()->pluck('value', 'key');

        return view('admin.donations.history', compact('donations', 'grandTotal', 'fundSources', 'fundStats', 'settings'));
    }

    public function index(Request $request)
    {
        $query = Donation::query();

        // Advanced Filtering Logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('donor_name', 'like', "%{$search}%")
                    ->orWhere('receipt_no', 'like', "%{$search}%")
                    ->orWhere('donor_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        $perPage = $request->input('per_page', 10);
        $donations = $query->latest('date')->latest('id')->paginate($perPage);
        $grandTotal = Donation::where('status', 'approved')->sum('amount');

        $fundSources = FundSource::where('status', true)->orderBy('name')->get();
        $fundStats = [];

        foreach ($fundSources as $source) {
            $collected = Donation::whereRaw('LOWER(category) = ?', [mb_strtolower($source->name)])
                ->where('status', 'approved')
                ->sum('amount');

            $allocated = \App\Models\ScholarshipFundTransaction::whereRaw('LOWER(source) = ?', [mb_strtolower($source->name)])
                ->where('type', 'credit')
                ->sum('amount');

            $fundStats[] = (object) [
                'name' => $source->name,
                'collected' => $collected,
                'allocated' => $allocated,
                'balance' => $collected - $allocated,
            ];
        }

        $receiptWhatsappEnabled = $this->isReceiptWhatsappEnabled();
        $receiptEmailEnabled = $this->isReceiptEmailEnabled();
        $receiptSmsEnabled = $this->isReceiptSmsEnabled();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->whereIn('assign_to', ['All', 'Donation'])
            ->orderBy('method_name')
            ->get();

        return view('admin.donations.index', compact(
            'donations',
            'grandTotal',
            'fundStats',
            'fundSources',
            'receiptWhatsappEnabled',
            'receiptEmailEnabled',
            'receiptSmsEnabled',
            'paymentMethods'
        ));
    }

    public function publicForm()
    {
        $settings = Setting::getAll();
        $paymentMethods = PaymentMethod::where('is_active', true)
            ->whereIn('assign_to', ['All', 'Donation'])
            ->orderBy('method_name')
            ->get();
        $fundSources = FundSource::where('status', true)->orderBy('name')->get();

        return view('public.donation', compact('settings', 'paymentMethods', 'fundSources'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'category' => 'required|exists:fund_sources,name',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'donor_email' => 'nullable|email|required_if:send_email,1',
            'payment_method' => 'nullable|string|max:100',
            'payment_number' => 'nullable|string|max:100',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        $data = $request->only([
            'donor_name',
            'donor_phone',
            'donor_email',
            'donor_address',
            'category',
            'payment_method',
            'payment_number',
            'transaction_id',
            'amount',
            'date',
            'note',
        ]);

        $data['receipt_no'] = 'DON-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        $data['status'] = 'approved';
        $data['note'] = trim((string) ($data['note'] ?? ''));

        $donation = Donation::create($data);

        Income::create([
            'category' => 'Donation',
            'source_name' => $donation->donor_name,
            'amount' => $donation->amount,
            'date' => $donation->date,
            'description' => "Donation Receipt: {$donation->receipt_no} ({$donation->category})",
        ]);

        if ($request->boolean('send_whatsapp') && $this->isReceiptWhatsappEnabled() && $donation->donor_phone) {
            $message = $this->buildReceiptMessage($donation);
            try {
                \App\Http\Controllers\WhatsAppController::sendMessage($donation->donor_phone, $message);
            } catch (\Throwable $e) {
                // Do not block create flow for notification failure.
            }
        }

        if ($request->boolean('send_sms') && $this->isReceiptSmsEnabled() && $donation->donor_phone) {
            $message = $this->buildReceiptMessage($donation);
            try {
                SmsService::sendSms($donation->donor_phone, $message);
            } catch (\Throwable $e) {
                // Do not block create flow for notification failure.
            }
        }

        if ($request->boolean('send_email') && $this->isReceiptEmailEnabled() && $donation->donor_email) {
            $this->sendApprovedEmail($donation);
        }

        return redirect()->back()->with('success', 'Donation saved successfully and receipt dispatched.');
    }

    public function storePublic(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_phone' => 'required|string|max:50',
            'contact_info' => 'required|string|max:255',
            'category' => 'required|exists:fund_sources,name',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string|max:100',
            'payment_number' => 'required|string|max:100',
            'transaction_id' => 'required|string|max:100',
            'receipt_via' => 'required|in:whatsapp,email,sms',
        ]);

        $availableMethods = $this->getAvailableReceiptMethods();
        if (empty($availableMethods)) {
            return redirect()->back()->withErrors([
                'receipt_via' => 'Receipt delivery is currently disabled by admin.',
            ])->withInput();
        }

        $defaultReceiptMethod = $availableMethods[0];
        $receiptVia = $request->input('receipt_via', $defaultReceiptMethod);
        if (!in_array($receiptVia, $availableMethods, true)) {
            return redirect()->back()->withErrors([
                'receipt_via' => 'Selected receipt delivery method is currently unavailable.',
            ])->withInput();
        }

        $contactInfo = trim((string) $request->input('contact_info', ''));
        $donorEmail = filter_var($contactInfo, FILTER_VALIDATE_EMAIL) ? $contactInfo : null;

        if ($receiptVia === 'email' && !$donorEmail) {
            return redirect()->back()->withErrors([
                'contact_info' => 'For email receipt, contact field must contain a valid email address.',
            ])->withInput();
        }

        if ($receiptVia === 'whatsapp' && $donorEmail) {
            return redirect()->back()->withErrors([
                'contact_info' => 'For WhatsApp receipt, contact field cannot be an email address.',
            ])->withInput();
        }

        if ($receiptVia === 'whatsapp') {
            $digits = preg_replace('/\D+/', '', $contactInfo);
            if (strlen($digits) < 6) {
                return redirect()->back()->withErrors([
                    'contact_info' => 'For WhatsApp receipt, contact field must contain a valid phone/number.',
                ])->withInput();
            }
        }

        $data = $request->only([
            'donor_name',
            'donor_phone',
            'donor_address',
            'category',
            'payment_method',
            'payment_number',
            'transaction_id',
            'amount',
        ]);

        $data['donor_email'] = $donorEmail;
        $data['date'] = now();
        $data['receipt_no'] = 'DON-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        $data['status'] = 'pending';

        $noteParts = ["Receipt via: {$receiptVia}"];
        if ($contactInfo !== '') {
            $noteParts[] = "Contact info: {$contactInfo}";
        }
        $data['note'] = implode(' | ', $noteParts);

        Donation::create($data);

        $availableMethods = $this->getAvailableReceiptMethods();
        $emailEnabled = in_array('email', $availableMethods, true);

        // Notify user that request is pending
        if ($emailEnabled && $donorEmail) {
            try {
                $this->sendPendingEmail($data);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Donation Pending Email Failed: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Your donation has been submitted successfully. Receipt will be sent after verification & approval.');
    }

    public function approve($id)
    {
        $donation = Donation::findOrFail($id);

        if ($donation->status === 'approved') {
            return redirect()->back()->with('info', 'This donation is already approved.');
        }

        $donation->status = 'approved';
        $donation->save();

        Income::create([
            'category' => 'Donation',
            'source_name' => $donation->donor_name,
            'amount' => $donation->amount,
            'date' => $donation->date ?? now(),
            'description' => "Donation Receipt: {$donation->receipt_no} ({$donation->category}) - Approved via Online",
        ]);

        $availableMethods = $this->getAvailableReceiptMethods();
        $emailEnabled = in_array('email', $availableMethods, true);
        $whatsappEnabled = in_array('whatsapp', $availableMethods, true);
        $smsEnabled = in_array('sms', $availableMethods, true);

        try {
            if ($emailEnabled && $donation->donor_email) {
                $this->sendApprovedEmail($donation);
            }
            if ($whatsappEnabled && $donation->donor_phone) {
                $message = $this->buildReceiptMessage($donation);
                \App\Http\Controllers\WhatsAppController::sendMessage($donation->donor_phone, $message);
            }
            if ($smsEnabled && $donation->donor_phone) {
                $message = $this->buildReceiptMessage($donation);
                SmsService::sendSms($donation->donor_phone, $message);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Donation Approval Email/WA/SMS Failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Donation approved and receipt dispatched.');
    }

    public function reject(Request $request, $id)
    {
        $donation = Donation::findOrFail($id);

        if ($donation->status === 'rejected') {
            return redirect()->back()->with('info', 'This donation is already rejected.');
        }

        $donation->status = 'rejected';
        if ($request->filled('rejection_note')) {
            $donation->rejection_note = $request->rejection_note;
        }
        $donation->save();

        // Find existing income and remove it since it was rejected
        Income::where('description', 'like', "%{$donation->receipt_no}%")->delete();

        $availableMethods = $this->getAvailableReceiptMethods();
        $emailEnabled = in_array('email', $availableMethods, true);

        try {
            if ($emailEnabled && $donation->donor_email) {
                $this->sendRejectedEmail($donation);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Donation Rejection Email Failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Donation marked as rejected, and notification dispatched.');
    }

    public function reverse($id)
    {
        $donation = Donation::findOrFail($id);

        if ($donation->status === 'pending') {
            return redirect()->back()->with('info', 'This donation is already pending.');
        }

        // Revert status
        $donation->status = 'pending';
        $donation->save();

        // Ensure we wipe any income created by a prior approval
        Income::where('description', 'like', "%{$donation->receipt_no}%")->delete();

        return redirect()->back()->with('success', 'Donation successfully reversed and marked as pending.');
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'donation_ids' => 'required|array',
            'donation_ids.*' => 'exists:donations,id'
        ]);

        $donations = Donation::whereIn('id', $request->donation_ids)
            ->where('status', '!=', 'approved')
            ->get();

        if ($donations->isEmpty()) {
            return redirect()->back()->with('info', 'No valid donations found to approve.');
        }

        $availableMethods = $this->getAvailableReceiptMethods();
        $emailEnabled = in_array('email', $availableMethods, true);
        $whatsappEnabled = in_array('whatsapp', $availableMethods, true);
        $smsEnabled = in_array('sms', $availableMethods, true);
        $count = 0;

        foreach ($donations as $donation) {
            $donation->status = 'approved';
            $donation->save();

            Income::create([
                'category' => 'Donation',
                'source_name' => $donation->donor_name,
                'amount' => $donation->amount,
                'date' => $donation->date ?? now(),
                'description' => "Donation Receipt: {$donation->receipt_no} ({$donation->category}) - Approved via Bulk Online",
            ]);

            try {
                if ($emailEnabled && $donation->donor_email) {
                    $this->sendApprovedEmail($donation);
                }
                if ($whatsappEnabled && $donation->donor_phone) {
                    $message = $this->buildReceiptMessage($donation);
                    \App\Http\Controllers\WhatsAppController::sendMessage($donation->donor_phone, $message);
                }
                if ($smsEnabled && $donation->donor_phone) {
                    $message = $this->buildReceiptMessage($donation);
                    SmsService::sendSms($donation->donor_phone, $message);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Bulk Donation Approval Notification Failed: ' . $e->getMessage());
            }

            $count++;
        }

        return redirect()->back()->with('success', "{$count} donation(s) approved and receipts dispatched.");
    }

    public function bulkReject(Request $request)
    {
        $request->validate([
            'donation_ids' => 'required|array',
            'donation_ids.*' => 'exists:donations,id',
            'rejection_note' => 'nullable|string'
        ]);

        $donations = Donation::whereIn('id', $request->donation_ids)
            ->where('status', '!=', 'rejected')
            ->get();

        if ($donations->isEmpty()) {
            return redirect()->back()->with('info', 'No valid donations found to reject.');
        }

        $availableMethods = $this->getAvailableReceiptMethods();
        $emailEnabled = in_array('email', $availableMethods, true);
        $count = 0;

        foreach ($donations as $donation) {
            $donation->status = 'rejected';
            if ($request->filled('rejection_note')) {
                $donation->rejection_note = $request->rejection_note;
            }
            $donation->save();

            // Find existing income and remove it since it was rejected
            Income::where('description', 'like', "%{$donation->receipt_no}%")->delete();

            try {
                if ($emailEnabled && $donation->donor_email) {
                    $this->sendRejectedEmail($donation);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Bulk Donation Rejection Email Failed: ' . $e->getMessage());
            }

            $count++;
        }

        return redirect()->back()->with('success', "{$count} donation(s) rejected and notifications dispatched.");
    }

    public function updateReceiptSettings(Request $request)
    {
        $request->validate([
            'donation_receipt_whatsapp_enabled' => 'nullable|in:0,1',
            'donation_receipt_email_enabled' => 'nullable|in:0,1',
            'donation_receipt_sms_enabled' => 'nullable|in:0,1',
        ]);

        $whatsappEnabled = $request->boolean('donation_receipt_whatsapp_enabled');
        $emailEnabled = $request->boolean('donation_receipt_email_enabled');
        $smsEnabled = $request->boolean('donation_receipt_sms_enabled');

        if (!$whatsappEnabled && !$emailEnabled && !$smsEnabled) {
            return redirect()->back()->withErrors([
                'receipt_settings' => 'At least one receipt delivery option must stay enabled.',
            ]);
        }

        Setting::set('donation_receipt_whatsapp_enabled', $whatsappEnabled ? '1' : '0');
        Setting::set('donation_receipt_email_enabled', $emailEnabled ? '1' : '0');
        Setting::set('donation_receipt_sms_enabled', $smsEnabled ? '1' : '0');

        return redirect()->back()->with('success', 'Receipt delivery settings updated.');
    }

    public function destroy($id)
    {
        Donation::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Donation deleted successfully.');
    }

    public function receipt($id)
    {
        $donation = Donation::findOrFail($id);
        return view('admin.donations.receipt', compact('donation'));
    }

    private function buildReceiptMessage(Donation $donation)
    {
        return "Assalamu Alaikum {$donation->donor_name},\n"
            . "Your donation of BDT {$donation->amount} has been received successfully.\n"
            . "Category: {$donation->category}\n"
            . "Receipt No: {$donation->receipt_no}\n"
            . 'Thank you for your support.';
    }

    private function sendPendingEmail($donationData)
    {
        try {
            // Because $donationData might just be an array inside storePublic
            $donation = $donationData instanceof Donation ? $donationData : new Donation($donationData);
            if (!$donation->receipt_no && isset($donationData['receipt_no'])) {
                $donation->receipt_no = $donationData['receipt_no'];
            }
            \App\Http\Controllers\WhatsAppController::sendMailable($donation->donor_email, new \App\Mail\DonationPendingMail($donation));
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function sendApprovedEmail(Donation $donation)
    {
        if (!$donation->donor_email)
            return false;

        try {
            \App\Http\Controllers\WhatsAppController::sendMailable($donation->donor_email, new \App\Mail\DonationApprovedMail($donation));
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function sendRejectedEmail(Donation $donation)
    {
        if (!$donation->donor_email)
            return false;

        try {
            \App\Http\Controllers\WhatsAppController::sendMailable($donation->donor_email, new \App\Mail\DonationRejectedMail($donation));
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function isReceiptWhatsappEnabled()
    {
        return Setting::get('donation_receipt_whatsapp_enabled', '1') !== '0';
    }

    private function isReceiptEmailEnabled()
    {
        return Setting::get('donation_receipt_email_enabled', '1') !== '0';
    }

    private function isReceiptSmsEnabled()
    {
        return Setting::get('donation_receipt_sms_enabled', '0') !== '0'; // default off, can be turned on
    }

    private function getAvailableReceiptMethods()
    {
        $methods = [];
        if ($this->isReceiptWhatsappEnabled()) {
            $methods[] = 'whatsapp';
        }
        if ($this->isReceiptEmailEnabled()) {
            $methods[] = 'email';
        }
        if ($this->isReceiptSmsEnabled()) {
            $methods[] = 'sms';
        }

        return $methods;
    }
}
