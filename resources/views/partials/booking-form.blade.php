@php($categories = \App\Models\Category::published()->get(['id', 'title']))
<section id="booking" class="mx-auto max-w-3xl scroll-mt-24 px-4 sm:px-6">
    <div class="rounded-3xl bg-sand p-8 sm:p-12">
        <h2 class="text-center text-3xl">Записаться на консультацию</h2>
        <p class="mt-2 text-center text-sm text-ink/70">Оставьте номер — я перезвоню и подберу удобное время.</p>

        @if (session('booking_sent'))
            <p class="mt-8 rounded-xl bg-white p-4 text-center text-moss" role="status">Спасибо! Заявка отправлена, я скоро с вами свяжусь.</p>
        @else
            <form method="post" action="{{ route('booking.store') }}" class="mt-8 grid gap-4 sm:grid-cols-2">
                @csrf
                <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <div>
                    <input class="field" name="name" value="{{ old('name') }}" placeholder="Ваше имя" required maxlength="100" autocomplete="name">
                    @error('name')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <input class="field" type="tel" name="phone" value="{{ old('phone') }}" placeholder="Телефон" required autocomplete="tel">
                    @error('phone')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                </div>
                <select class="field sm:col-span-2" name="category_id" aria-label="Процедура">
                    <option value="">Процедура (необязательно)</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $selected ?? null) == $c->id)>{{ $c->title }}</option>
                    @endforeach
                </select>
                <textarea class="field sm:col-span-2" name="message" rows="3" maxlength="1000" placeholder="Комментарий">{{ old('message') }}</textarea>
                <button type="submit" class="btn btn-primary sm:col-span-2">Отправить заявку</button>
            </form>
        @endif
    </div>
</section>
