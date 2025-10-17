<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function createTransaction(Request $request)
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // Generate a unique order ID
        $orderId = 'ORDER-' . uniqid();

        // Transaction details
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 150000, // Example amount
            ],
            'customer_details' => [
                'first_name' => 'Budi',
                'last_name' => 'Prasetyo',
                'email' => 'budi.prasetyo@example.com',
                'phone' => '08111222333',
            ],
        ];

        try {
            // Get Snap Payment Page URL or token
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
