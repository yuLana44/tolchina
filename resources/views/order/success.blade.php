@extends('layouts.app')

@section('title', 'Заказ оформлен')

@section('content')
<section class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="rounded-2xl bg-white p-6 md:p-8 shadow-card border border-slate-100 text-center">
        @if($order->status === \App\Models\Order::STATUS_SUCCEEDED)
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 mb-2">Оплата прошла успешно</h1>
            <p class="text-slate-600 mb-6">Спасибо! Вы получили доступ на каток. @if($order->skate_id) Коньки забронированы на {{ $order->hours }} {{ $order->hours === 1 ? 'час' : 'часа' }}. @endif</p>
        @else
            <div class="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 mb-2">Ожидание оплаты</h1>
            <p class="text-slate-600 mb-6">Завершите оплату в открывшемся окне. После успешной оплаты статус обновится автоматически.</p>
        @endif

        <dl class="text-left bg-surface-50 rounded-xl p-4 space-y-2 mb-8">
            <div class="flex justify-between"><dt class="text-slate-500">ФИО</dt><dd class="font-medium">{{ $order->full_name }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Телефон</dt><dd class="font-medium">{{ $order->phone }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Сумма</dt><dd class="font-medium">{{ $order->amount }} ₽</dd></div>
        </dl>

        <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-xl bg-primary-500 text-white font-semibold py-3 px-6 hover:bg-primary-600 transition-colors duration-250">
            На главную
        </a>
    </div>
</section>
@endsection
