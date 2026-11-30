<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\JazzCashService;
use Illuminate\Http\Request;

class JazzCashController extends Controller
{
    public function __construct(
        private JazzCashService $jazzCash,
        private CartService $cartService
    ) {}

    public function pay(Order $order)
    {
        if (!$this->jazzCash->isEnabled() || !$this->jazzCash->isConfigured()) {
            return redirect()->route('order.success', $order->id)
                ->with('error', 'JazzCash online payment is currently unavailable. Please complete via COD or WhatsApp.');
        }

        $returnUrl = route('payment.jazzcash.callback');
        $payload = $this->jazzCash->buildHostedCheckoutPayload($order, $returnUrl);

        $order->update([
            'payment_method' => 'jazzcash',
            'transaction_id' => $payload['pp_TxnRefNo'],
        ]);

        return view('checkout.jazzcash-redirect', [
            'endpoint' => $this->jazzCash->getEndpoint(),
            'payload' => $payload,
            'order' => $order,
            'mode' => $this->jazzCash->getMode(),
        ]);
    }

    public function callback(Request $request)
    {
        $data = $request->all();
        $txnRef = $data['pp_TxnRefNo'] ?? null;
        $orderId = $data['ppmpf_1'] ?? null;

        $order = null;
        if ($orderId) {
            $order = Order::find($orderId);
        }
        if (!$order && $txnRef) {
            $order = Order::where('transaction_id', $txnRef)->first();
        }

        if (!$order) {
            return redirect()->route('home')
                ->with('error', 'Order record for this JazzCash transaction could not be found.');
        }

        $verification = $this->jazzCash->verifyCallback($data);

        if ($verification['valid'] && $verification['paid']) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'transaction_id' => $txnRef ?: $order->transaction_id,
                'payment_response' => $data,
            ]);

            $this->cartService->clear();

            return redirect()->route('order.success', $order->id)
                ->with('success', "Alhamdulillah! JazzCash payment received (Ref: {$order->transaction_id}). Your order is confirmed! 🎉");
        }

        $order->update([
            'payment_status' => 'failed',
            'payment_response' => $data,
        ]);

        return redirect()->route('order.success', $order->id)
            ->with('error', 'JazzCash Payment Failed: ' . $verification['message']);
    }
}
