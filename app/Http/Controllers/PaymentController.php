<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Video;

class PaymentController extends Controller
{
    public function createPayment(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'video_id' => 'required|exists:videos,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
        ]);
        $video = Video::find($request->video_id);
        if (!$video) {
            return response()->json(['error' => 'Video not found'], 404);
        }
         if ($video->user_id !== (int)$request->user_id) { //nake it int sice it is a string in the request
        return response()->json([
            'message' => 'You can only pay for your own videos.'
        ], 403); 
    }

        $payment = Payment::create([
            'user_id' => $request->user_id,
            'video_id' => $request->video_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
        ]);

        return response()->json([
            'message' => 'Payment created successfully.',
            'payment' => $payment,
        ]);
    }

    public function listPayments()
    {
        $payments = Payment::all();
        return response()->json($payments);
    }

    public function showPaymentById($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        return response()->json($payment);
    }

    public function deletePayment($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $payment->delete();
        return response()->json(['message' => 'Payment deleted successfully.']);
    }

};
