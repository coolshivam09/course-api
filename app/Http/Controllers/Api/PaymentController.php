<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Razorpay\Api\Api;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class PaymentController extends Controller
{
    use ApiResponse;

    public function pay(Request $req)
    {
        $payment = Payment::create([
            'user_id'=>auth()->id(),
            'course_id'=>$req->course_id,
            'amount'=>$req->amount,
            'status'=>'success'
        ]);

        Enrollment::create([
            'user_id'=>auth()->id(),
            'course_id'=>$req->course_id
        ]);

        return $this->success($payment,'Payment Successful');
    }
public function createOrder(Request $request)
{
    if (!$request->amount) {
        return response()->json(['error' => 'Amount required'], 400);
    }

    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    $order = $api->order->create([
        'receipt' => 'order_' . rand(),
        'amount' => $request->amount,
        'currency' => 'INR'
    ]);

    return response()->json($order);
}
}