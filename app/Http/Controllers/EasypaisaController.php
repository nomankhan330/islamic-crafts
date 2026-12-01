<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\EasypaisaService;
use Illuminate\Http\Request;

class EasypaisaController extends Controller
{
    public function __construct(
        private EasypaisaService $easypaisa,
        private CartService $cartService
    ) {}

    public function pay(Order $order)
    {
        if (!$this->easypaisa->isEnabled() || !$this->easypaisa->isConfigured()) {
            return redirect()->route('order.success', $order->id)
                ->with('error', 'Easypaisa online payment is currently unavailable. Please configure Easypaisa Store ID & Hash Key in Admin → Store Settings.');
        }

        $postBackUrl = route('payment.easypaisa.callback', ['order_id' => $order->id]);
        $payload = $this->easypaisa->buildHostedCheckoutPayload($order, $postBackUrl);

        $order->update([
            'payment_method' => 'easypaisa',
            'transaction_id' => $payload['orderRefNum'],
        ]);

        return view('checkout.easypaisa-redirect', [
            'endpoint' => $this->easypaisa->getEndpoint(),
            'payload' => $payload,
            'order' => $order,
            'mode' => $this->easypaisa->getMode(),
        ]);
    }

    public function callback(Request $request)
    {
        $data = $request->all();
        $orderId = $data['order_id'] ?? null;
        $orderRef = $data['orderRefNumber'] ?? $data['orderRefNum'] ?? null;

        // Easypaisa Step 1 returns auth_token -> forward to Confirm.jsf if present without final status
        if (!empty($data['auth_token']) && empty($data['status']) && empty($data['responseCode'])) {
            $confirmUrl = $this->easypaisa->getConfirmEndpoint();
            $finalPostBack = route('payment.easypaisa.callback', ['order_id' => $orderId]);

            return view('checkout.easypaisa-redirect', [
                'endpoint' => $confirmUrl,
                'payload' => [
                    'auth_token' => $data['auth_token'],
                    'postBackURL' => $finalPostBack,
                ],
                'order' => $orderId ? Order::find($orderId) : null,
                'mode' => $this->easypaisa->getMode(),
                'isConfirmStep' => true,
            ]);
        }

        $order = null;
        if ($orderId) {
            $order = Order::find($orderId);
        }
        if (!$order && $orderRef) {
            $order = Order::where('transaction_id', $orderRef)->first();
        }

        if (!$order) {
            return redirect()->route('home')
                ->with('error', 'Order record for this Easypaisa transaction could not be found.');
        }

        $status = strtoupper((string) ($data['status'] ?? ''));
        $desc = (string) ($data['desc'] ?? $data['message'] ?? '');
        $responseCode = (string) ($data['responseCode'] ?? '');

        $isPaid = $responseCode === '0000'
            || $desc === '0000'
            || in_array($status, ['0000', 'PAID', 'SUCCESS', 'SUCCESSFUL'], true);

        if ($isPaid) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'transaction_id' => $orderRef ?: $order->transaction_id,
                'payment_response' => $data,
            ]);

            $this->cartService->clear();

            return redirect()->route('order.success', $order->id)
                ->with('success', "Alhamdulillah! Easypaisa payment received (Ref: {$order->transaction_id}). Your order is confirmed! 🎉");
        }

        $order->update([
            'payment_status' => 'failed',
            'payment_response' => $data,
        ]);

        return redirect()->route('order.success', $order->id)
            ->with('error', 'Easypaisa Payment Failed: ' . ($desc ?: 'Transaction was cancelled or declined.'));
    }
}
