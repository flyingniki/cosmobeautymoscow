<x-layouts.app
    title="Косметолог в Москве: процедуры для лица и тела на Кантемировской и Юго-Западной"
    description="Индивидуальный подход к каждому клиенту. Бесплатная консультация. Большой опыт работы.">

    <section class="mx-auto grid max-w-7xl items-center gap-10 overflow-x-clip px-4 py-12 sm:px-6 lg:grid-cols-2 lg:py-20">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-gold">Косметология · Москва</p>
            <h1 class="mt-4 text-4xl leading-tight sm:text-5xl lg:text-6xl">Косметолог<br>Эльза Эдуардовна</h1>
            <p class="mt-6 max-w-md text-lg text-ink/70">Опыт работы 10 лет. Инъекционные процедуры, пилинги, чистки, лазер.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#booking" class="btn btn-primary">Записаться</a>
                <a href="{{ route('price') }}" class="btn btn-outline">Цены</a>
            </div>
        </div>
        <div class="relative">
            <div class="absolute -inset-3 -z-10 rotate-2 rounded-[2.5rem] bg-nude/50"></div>
            <img src="{{ asset('images/main/main_photo.jpg') }}" alt="Косметолог Эльза Эдуардовна" width="800" height="900"
                 class="aspect-[4/5] w-full rounded-[2rem] object-cover shadow-xl">
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl sm:text-4xl">Процедуры</h2>
            <p class="mt-4 text-ink/70">Я использую только качественные препараты известных производителей. Можно сделать отдельные процедуры или комплексную коррекцию лица и, если необходимо, тела.</p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('procedures.show', $category) }}" class="group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-nude/60 transition hover:-translate-y-1 hover:shadow-xl">
                    @if ($category->image_url)
                        <img src="{{ $category->image_url }}" alt="{{ $category->title }}" loading="lazy" width="400" height="300"
                             class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                    @endif
                    <div class="p-5">
                        <h3 class="text-lg leading-snug">{{ $category->title }}</h3>
                        <span class="mt-2 inline-block text-sm text-gold">Подробнее →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="my-16 bg-sand py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-center text-3xl sm:text-4xl">Преимущества</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach ([
                    ['Я люблю свою работу', 'Продолжаю развиваться и учиться. Мне приятно, когда клиенты довольны результатом. Мне нравится делать людей счастливыми.'],
                    ['Контроль качества препаратов', 'Использую только сертифицированные препараты проверенных крупных производителей. Новинки тестирую на себе, прежде чем предложить вам.'],
                    ['Бесплатная консультация', 'В день процедуры вы можете получить бесплатную консультацию и грамотный домашний уход для здоровья вашей кожи.'],
                ] as $i => [$title, $text])
                    <div class="rounded-3xl bg-cream p-8">
                        <span class="font-serif text-4xl text-gold">0{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-xl">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.booking-form')
</x-layouts.app>
