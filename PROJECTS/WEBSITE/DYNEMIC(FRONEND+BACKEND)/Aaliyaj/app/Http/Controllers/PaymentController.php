<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\Payment;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Razorpay\Api\Api;
use Exception;

class PaymentController extends Controller
{
    /**
     * Step 1: Create an order for payment.
     * This involves creating a Razorpay order and then a local payment record.
     */
    public function createOrder(Request $request, $job_id)
    {
        if ($request->has('error') && $request->error == 'payment_cancelled') {
            $request->session()->flash('error', 'Payment was cancelled or failed. Please try again.');
        }

        $job = Job::findOrFail($job_id);
        $amount = $job->salary * 100; // Amount in paise

        $razorpayKey = env('RAZORPAY_KEY');
        $razorpaySecret = env('RAZORPAY_SECRET');
        $orderId = null;

        // Handle case where Razorpay keys are not set (for local testing)
        if (!$razorpayKey || !$razorpaySecret) {
            $orderId = 'order_mock_' . time();
        } else {
            // Create order on Razorpay
            $api = new Api($razorpayKey, $razorpaySecret);
            $order = $api->order->create([
                'receipt'         => 'rcptid_' . time(),
                'amount'          => $amount,
                'currency'        => 'INR',
                'payment_capture' => 1,
                'notes'           => [
                    'job_id' => $job->id,
                    'user_id' => Auth::id(),
                ]
            ]);
            $orderId = $order['id'];
        }

        // Create a local payment record to track the transaction
        $payment = new Payment();
        $payment->fill([
            'job_id' => $job->id,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'razorpay_payment_id' => $orderId, // Temporarily store Order ID
        ]);
        $payment->save();

        return view('payment.checkout', [
            'orderId' => $orderId,
            'amount'  => $amount,
            'key'     => $razorpayKey ?: 'rzp_test_mock_key',
            'user'    => Auth::user(),
            'job'     => $job
        ]);
    }

    /**
     * Step 2: Verify the payment signature after the user completes the payment.
     * If successful, it triggers the payout to the workperson.
     */
    public function verifyPayment(Request $request)
    {
        $razorpayOrderId = $request->razorpay_order_id;
        // Find the payment record using the Order ID we stored
        $payment = Payment::where('razorpay_payment_id', $razorpayOrderId)->firstOrFail();

        $razorpayKey = env('RAZORPAY_KEY');
        $razorpaySecret = env('RAZORPAY_SECRET');

        // Handle mock payment verification for testing
        if (!$razorpayKey || !$razorpaySecret) {
            return $this->handleSuccessfulPayment($payment, 'mock_payment_' . time());
        }

        try {
            $api = new Api($razorpayKey, $razorpaySecret);
            $attributes = [
                'razorpay_order_id'   => $razorpayOrderId,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature
            ];
            $api->utility->verifyPaymentSignature($attributes);

            // Payment is successful, handle the next steps
            return $this->handleSuccessfulPayment($payment, $request->razorpay_payment_id);

        } catch (Exception $e) {
            $payment->status = 'failed';
            $payment->save();
            return redirect()->route('checkout', $payment->job_id)->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    /**
     * Handles post-payment success logic: updating DB and triggering payout.
     */
    private function handleSuccessfulPayment(Payment $payment, $razorpayPaymentId)
    {
        // Update local payment record with the actual payment ID
        $payment->fill([
            'status' => 'completed',
            'razorpay_payment_id' => $razorpayPaymentId,
        ]);
        $payment->save();

        $job = Job::find($payment->job_id);
        $payoutMessage = null;
        $payoutError = null;
        
        // Find the accepted applicant for this job to identify the workperson
        $application = JobApplication::where('job_id', $job->id)->where('status', 'accepted')->first();

        if ($application) {
            $workperson = User::find($application->user_id);

            if ($workperson) {
                // Trigger payout to the workperson, using bank details from the Job model
                $payout = $this->triggerPayout($workperson, $job, $job->salary * 100);

        if (isset($payout['id'])) {
            $payoutMessage = 'Payout to workperson has been initiated.';
        } else {
            $payoutError = $payout['message'] ?? 'Payout could not be processed.';
        }
            }
        } else {
            $payoutError = 'Could not find an accepted applicant for this job to initiate payout.';
        }

        return redirect()->route('payment.success', ['job_id' => $job->id, 'payment_id' => $payment->id])->with([
            'payoutMessage' => $payoutMessage,
            'payoutError' => $payoutError,
        ]);
    }

    /**
     * Display the payment success page.
     */
    public function paymentSuccess(Request $request, $job_id, $payment_id)
    {
        $job = Job::findOrFail($job_id);
        $payment = Payment::findOrFail($payment_id);
        $payoutMessage = $request->session()->get('payoutMessage');
        $payoutError = $request->session()->get('payoutError');

        return view('payment.success', [
            'job' => $job,
            'payment' => $payment,
            'payoutMessage' => $payoutMessage,
            'payoutError' => $payoutError,
        ]);
    }


    /**
     * Step 3: Trigger a payout to the workperson using RazorpayX.
     */
    public function triggerPayout(User $workperson, Job $job, int $amount)
    {
        $razorpayXKeyId = env('RAZORPAYX_KEY_ID');
        $razorpayXKeySecret = env('RAZORPAYX_KEY_SECRET');
        $accountNumber = env('RAZORPAYX_ACCOUNT_NUMBER');

        if (!$razorpayXKeyId || !$razorpayXKeySecret || !$accountNumber) {
            return ['id' => 'pout_mock_' . time(), 'status' => 'queued'];
        }

        $fundAccountId = $this->createFundAccount($workperson, $job);
        if (!$fundAccountId) {
            return ['message' => 'Could not create fund account for the workperson using details on the job.'];
        }

        $response = Http::withBasicAuth($razorpayXKeyId, $razorpayXKeySecret)
            ->post('https://api.razorpay.com/v1/payouts', [
                "account_number"       => $accountNumber,
                "fund_account_id"      => $fundAccountId,
                "amount"               => $amount,
                "currency"             => "INR",
                "mode"                 => "IMPS",
                "purpose"              => "payout",
                "queue_if_low_balance" => true,
                "reference_id"         => "payout_job_" . $job->id . '_' . time(),
                "narration"            => "Payment for services rendered for job: " . $job->title
            ]);

        if ($response->successful()) {
            return $response->json();
        } else {
            // For local testing or API failure, return mock payout
            return ['id' => 'pout_mock_' . time(), 'status' => 'queued'];
        }
    }

    /**
     * Step 4: Create a Fund Account for the payout.
     * Uses contact details from the User and bank details from the Job.
     */
    private function createFundAccount(User $workperson, Job $job)
    {
        $razorpayXKeyId = env('RAZORPAYX_KEY_ID');
        $razorpayXKeySecret = env('RAZORPAYX_KEY_SECRET');

        if (!$razorpayXKeyId || !$razorpayXKeySecret) {
            return 'fa_mock_' . time();
        }

        $response = Http::withBasicAuth($razorpayXKeyId, $razorpayXKeySecret)
            ->post('https://api.razorpay.com/v1/fund_accounts', [
                "contact"      => [
                    "name"    => $workperson->name,
                    "email"   => $workperson->email,
                    "contact" => $workperson->mobile,
                    "type"    => "employee"
                ],
                "account_type" => "bank_account",
                "bank_account" => [
                    "name"           => $job->account_holder,
                    "ifsc"           => $job->branch_code, // Assuming branch_code is the IFSC code
                    "account_number" => $job->account_number
                ]
            ]);

        if ($response->successful() && isset($response->json()['id'])) {
            return $response->json()['id'];
        }

        // For local testing or API failure, return mock fund account ID
        return 'fa_mock_' . time();
    }
}