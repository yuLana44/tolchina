@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<section class="relative overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <div class="text-center max-w-2xl mx-auto mb-16 md:mb-24">
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 tracking-tight mb-4 animate-fade-in">
                Добро пожаловать на каток
            </h1>
            <p class="text-lg text-slate-600 mb-8">
                Купите билет и при необходимости забронируйте коньки. Оплата онлайн — быстро и удобно.
            </p>
            <a href="{{ route('order.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-500 text-white text-base font-semibold py-4 px-8 shadow-md hover:bg-primary-600 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-250">
                Купить билет
            </a>
        </div>

        <div id="prices" class="grid md:grid-cols-2 gap-6 md:gap-8 max-w-4xl mx-auto">
            <div class="rounded-2xl bg-white p-6 md:p-8 shadow-card border border-slate-100 hover:shadow-card-hover hover:border-primary-100 transition-all duration-300 group">
                <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center mb-6 group-hover:bg-primary-200 transition-colors duration-250">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <h2 class="text-xl font-semibold text-slate-900 mb-2">Вход на каток</h2>
                <p class="text-slate-600 text-sm mb-4">Оплачивается один раз. После оплаты — полный доступ на каток.</p>
                <p class="text-2xl font-bold text-primary-600">300 ₽</p>
            </div>

            <div class="rounded-2xl bg-white p-6 md:p-8 shadow-card border border-slate-100 hover:shadow-card-hover hover:border-primary-100 transition-all duration-300 group">
                <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center mb-6 group-hover:bg-primary-200 transition-colors duration-250">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <h2 class="text-xl font-semibold text-slate-900 mb-2">Прокат коньков</h2>
                <p class="text-slate-600 text-sm mb-4">По желанию: выберите размер и модель или приезжайте со своими.</p>
                <p class="text-2xl font-bold text-primary-600">150 ₽ <span class="text-base font-normal text-slate-500">/ 1 час</span></p>
            </div>
        </div>

        <div class="text-center mt-12 md:mt-16">
            <a href="{{ route('order.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-500 text-white text-base font-semibold py-4 px-8 shadow-md hover:bg-primary-600 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-250">
                Оформить заказ
            </a>
        </div>
    </div>
</section>
@endsection
