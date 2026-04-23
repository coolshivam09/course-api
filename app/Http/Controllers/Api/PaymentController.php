<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Enrollment;
use App\Models\Course;
use Razorpay\Api\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $course = Course::findOrFail($request->course_id);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $order = $api->order->create([
            'receipt' => 'rcpt_' . uniqid(),
            'amount' => $course->price * 100, // 💥 paise
            'currency' => 'INR'
        ]);

        return response()->json([
            'status' => true,
            'order' => [
                'id' => $order->id,
                'amount' => $order->amount,
                'currency' => $order->currency
            ],
            'course' => $course
        ]);
    }

    public function verifyAndPay(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Signature verification failed'
            ], 400);
        }

        if (Payment::where('payment_id', $request->razorpay_payment_id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Already Paid'
            ]);
        }

        $course = Course::findOrFail($request->course_id);

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'amount' => $course->price,
            'payment_id' => $request->razorpay_payment_id,
            'order_id' => $request->razorpay_order_id,
            'status' => 'success'
        ]);

        Enrollment::firstOrCreate([
            'user_id' => auth()->id(),
            'course_id' => $course->id
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Payment Successful',
            'data' => $payment
        ]);
    }
}