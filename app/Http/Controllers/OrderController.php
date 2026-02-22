<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Skate;
use App\Services\YooKassaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(): View
    {
        $skates = Skate::with('model')
            ->where('quantity', '>', 0)
            ->orderBy('skate_model_id')
            ->orderBy('size')
            ->get()
            ->groupBy('skate_model_id');

        return view('order.create', compact('skates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/'],
            'hours' => ['required', 'integer', Rule::in([1, 2, 3, 4])],
            'skate_id' => ['nullable', 'exists:skates,id'],
        ], [
            'full_name.required' => 'Укажите ФИО.',
            'phone.required' => 'Укажите телефон.',
            'phone.regex' => 'Телефон должен быть в формате +7 (___) ___-__-__.',
            'hours.required' => 'Выберите количество часов.',
            'hours.in' => 'Выберите от 1 до 4 часов.',
        ]);

        $skateId = $validated['skate_id'] ?? null;
        $amount = Order::calculateAmount((int) $validated['hours'], $skateId);

        $order = Order::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'hours' => (int) $validated['hours'],
            'skate_id' => $skateId,
            'amount' => $amount,
            'status' => Order::STATUS_PENDING,
        ]);

        $yookassa = new YooKassaService();
        $paymentUrl = $yookassa->createPayment($order);

        if ($paymentUrl) {
            return redirect()->away($paymentUrl);
        }

        return back()->with('error', 'Не удалось создать платёж. Попробуйте позже.');
    }

    public function success(Request $request): View|RedirectResponse
    {
        $orderId = $request->query('order_id');
        if (!$orderId) {
            return redirect()->route('home');
        }

        $order = Order::find($orderId);
        if (!$order) {
            return redirect()->route('home');
        }

        return view('order.success', ['order' => $order]);
    }

    public function cancel(): RedirectResponse
    {
        return redirect()->route('order.create')->with('info', 'Оплата отменена.');
    }

    /**
     * Webhook от ЮKassa при смене статуса платежа.
     */
    public function webhook(Request $request)
    {
        $body = $request->all();
        Log::info('YooKassa webhook', $body);

        $event = $body['event'] ?? null;
        $object = $body['object'] ?? null;
        if (!$event || !$object) {
            return response()->json(['error' => 'invalid payload'], 400);
        }

        $paymentId = $object['id'] ?? null;
        $status = $object['status'] ?? null;
        $metadata = $object['metadata'] ?? [];
        $orderId = $metadata['order_id'] ?? null;

        if (!$paymentId || !$orderId) {
            return response()->json(['error' => 'missing data'], 400);
        }

        $order = Order::where('yookassa_payment_id', $paymentId)->first();
        if (!$order) {
            return response()->json(['error' => 'order not found'], 404);
        }

        if ($event === 'payment.succeeded' && $status === 'succeeded') {
            $order->update([
                'status' => Order::STATUS_SUCCEEDED,
                'paid_at' => now(),
            ]);
        } elseif (in_array($event, ['payment.canceled', 'payment.waiting_for_capture']) || $status === 'canceled') {
            $order->update(['status' => Order::STATUS_CANCELED]);
        }

        return response()->json([]);
    }
}
