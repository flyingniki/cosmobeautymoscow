<x-layouts.app
    title="Цены на косметологические процедуры в Москве"
    description="Лазерная эпиляция, электроэпиляция, пилинги, чистка лица, LPG массаж тела по приятным ценам.">

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
        <h1 class="text-center text-4xl sm:text-5xl">Прайс-лист</h1>

        @forelse ($groups as $group => $prices)
            <h2 class="mb-4 mt-12 text-2xl text-moss">{{ $group }}</h2>
            <div class="overflow-hidden rounded-3xl bg-white ring-1 ring-nude/60">
                <table class="w-full text-left text-sm sm:text-base">
                    <thead class="bg-sand text-xs uppercase tracking-wider text-ink/60">
                        <tr><th class="px-5 py-3">Процедура</th><th class="px-5 py-3">Время</th><th class="px-5 py-3 text-right">Цена, ₽</th></tr>
                    </thead>
                    <tbody class="divide-y divide-nude/50">
                        @foreach ($prices as $price)
                            <tr>
                                <td class="px-5 py-3">{{ $price->title }}</td>
                                <td class="px-5 py-3 text-ink/60">{{ $price->duration }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right font-medium">{{ $price->price }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <p class="mt-10 text-center text-ink/60">Цены скоро появятся.</p>
        @endforelse
    </section>

    <div class="mt-8">@include('partials.booking-form')</div>
</x-layouts.app>
