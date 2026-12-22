<x-layouts.app
    title="Цены на косметологические процедуры в Москве"
    description="Лазерная эпиляция, электроэпиляция, пилинги, чистка лица, LPG массаж тела по приятным ценам.">

    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="text-center text-4xl leading-tight text-moss sm:text-5xl lg:text-6xl">Прайс-лист</h1>

        @forelse ($groups as $group => $prices)
            <h2 class="mb-5 mt-12 text-2xl text-moss sm:mt-16 sm:text-3xl">{{ $group }}</h2>
            <div class="overflow-hidden rounded-[1.75rem] border border-nude/50 bg-white shadow-[0_12px_40px_-30px_rgba(52,68,59,0.35)]">
                <table class="w-full table-fixed text-left text-sm sm:text-base">
                    <thead class="bg-sand/80 text-[0.7rem] uppercase tracking-[0.12em] text-ink/65">
                        <tr><th class="px-4 py-4 sm:px-6">Процедура</th><th class="hidden w-32 px-4 py-4 sm:table-cell">Время</th><th class="w-28 px-4 py-4 text-right sm:w-44 sm:px-6">Цена, ₽</th></tr>
                    </thead>
                    <tbody class="divide-y divide-nude/50">
                        @foreach ($prices as $price)
                            <tr class="align-top odd:bg-cream/50">
                                <td class="break-words px-4 py-4 leading-relaxed sm:px-6">{{ $price->title }}@if ($price->duration)<span class="mt-1 block text-xs text-ink/55 sm:hidden">{{ $price->duration }}</span>@endif</td>
                                <td class="hidden px-4 py-4 text-ink/60 sm:table-cell">{{ $price->duration }}</td>
                                <td class="break-words px-4 py-4 text-right font-medium text-moss sm:px-6">{{ $price->price }}</td>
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
