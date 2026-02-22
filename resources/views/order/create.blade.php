@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
<section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="rounded-2xl bg-white p-6 md:p-8 shadow-card border border-slate-100">
        <h1 class="text-2xl font-bold text-slate-900 mb-2">Покупка билета и бронирование коньков</h1>
        <p class="text-slate-600 text-sm mb-8">Заполните форму. Оплата через ЮKassa после отправки.</p>

        <form action="{{ route('order.store') }}" method="POST" class="space-y-6" id="order-form">
            @csrf

            <div>
                <label for="full_name" class="block text-sm font-medium text-slate-700 mb-2">ФИО <span class="text-red-500">*</span></label>
                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-all duration-200 @error('full_name') border-red-500 @enderror"
                    placeholder="Иванов Иван Иванович">
                @error('full_name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">Телефон <span class="text-red-500">*</span></label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-all duration-200 @error('phone') border-red-500 @enderror"
                    placeholder="+7 (___) ___-__-__" data-mask="+7 (999) 999-99-99">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Количество часов аренды коньков</label>
                <div class="flex flex-wrap gap-2">
                    @foreach([1, 2, 3, 4] as $h)
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="hours" value="{{ $h }}" {{ (int) old('hours', 1) === $h ? 'checked' : '' }}
                                class="rounded-full border-slate-300 text-primary-600 focus:ring-primary-500">
                            <span class="ml-2 text-slate-700">{{ $h }} {{ $h === 1 ? 'час' : 'часа' }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-slate-500">Можно прийти со своими коньками — тогда аренда не оплачивается.</p>
            </div>

            <div>
                <label for="skate_id" class="block text-sm font-medium text-slate-700 mb-2">Коньки (необязательно)</label>
                <select name="skate_id" id="skate_id"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-all duration-200 @error('skate_id') border-red-500 @enderror">
                    <option value="">Не нужны (приду со своими)</option>
                    @foreach($skates as $modelId => $items)
                        @php $model = $items->first()->model; @endphp
                        @foreach($items as $skate)
                            <option value="{{ $skate->id }}" {{ old('skate_id') == $skate->id ? 'selected' : '' }}>
                                {{ $model->name }} — размер {{ $skate->size }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
                @error('skate_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-200">
                <p class="text-sm text-slate-600 mb-4">
                    Вход: 300 ₽. Аренда коньков: 150 ₽/час. Итого к оплате будет рассчитано автоматически.
                </p>
                <button type="submit" class="w-full rounded-xl bg-primary-500 text-white font-semibold py-4 px-6 shadow-md hover:bg-primary-600 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-250">
                    Перейти к оплате
                </button>
            </div>
        </form>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    if (!phoneInput) return;

    phoneInput.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && phoneInput.value.replace(/\D/g, '').length <= 1) {
            phoneInput.value = '';
            e.preventDefault();
        }
    });
    phoneInput.addEventListener('input', function() {
        let v = phoneInput.value.replace(/\D/g, '');
        if (v.length > 0 && v[0] === '8') v = '7' + v.slice(1);
        if (v.length > 0 && v[0] !== '7') v = '7' + v;
        v = v.slice(0, 11);
        const m = v.match(/^(\d)(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
        if (m) {
            let s = '+7';
            if (m[2]) s += ' (' + m[2];
            if (m[3]) s += ') ' + m[3];
            if (m[4]) s += '-' + m[4];
            if (m[5]) s += '-' + m[5];
            phoneInput.value = s;
        }
    });
    phoneInput.addEventListener('paste', function(e) {
        e.preventDefault();
        let v = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        v = v.replace(/^8/, '7').slice(0, 11);
        if (v.length > 0 && v[0] !== '7') v = '7' + v;
        const m = v.match(/^(\d)(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
        if (m) {
            phoneInput.value = '+7 (' + (m[2] || '') + ') ' + (m[3] || '') + (m[4] ? '-' + m[4] : '') + (m[5] ? '-' + m[5] : '');
        }
    });
});
</script>
@endpush
@endsection
