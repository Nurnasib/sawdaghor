<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class BkashPaymentController extends Controller
{
    public function pay(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'method' => 'required|in:bkash,cash_on_delivery',
        ]);

        if ($request->method === 'bkash') {
            $orderId = uniqid(); // Generate a unique order ID
            $amount = $request->input('amount');

            // Create a new Guzzle client
            $client = new Client();

            // Initiate Bkash payment
            try {
                $response = $client->post(env('BKASH_API_URL') . '/create', [
                    'json' => [
                        'app_key' => env('BKASH_CHECKOUT_APP_KEY'),
                        'app_secret' => env('BKASH_CHECKOUT_APP_SECRET'),
                        'username' => env('BKASH_CHECKOUT_USER_NAME'),
                        'password' => env('BKASH_CHECKOUT_PASSWORD'),
                        'amount' => $amount,
                        'currency' => 'BDT',
                        'order_id' => $orderId,
                        'payment_id' => uniqid(), // Generate payment ID
                    ],
                ]);

                $paymentResponse = json_decode($response->getBody()->getContents());

                if ($paymentResponse->status === 'success') {
                    // Redirect to Bkash checkout URL
                    return redirect($paymentResponse->checkout_url);
                } else {
                    // Handle failed payment initiation
                    return redirect()->back()->withErrors(['message' => 'Payment initiation failed.']);
                }
            } catch (\Exception $e) {
                // Handle exceptions, e.g., network issues
                return redirect()->back()->withErrors(['message' => 'Payment processing error: ' . $e->getMessage()]);
            }
        } else {
            // Handle cash on delivery logic
            // Save order details to the database or any other logic you need
            return redirect()->back()->with('success', 'Order placed successfully with cash on delivery.');
        }
    }
}
