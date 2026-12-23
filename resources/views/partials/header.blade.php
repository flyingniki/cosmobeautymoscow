@php($categories = \App\Models\Category::published()->get(['id', 'title', 'slug']))
<header class="sticky top-0 z-50 border-b border-nude/60 bg-cream/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if ($site->logo_url)
                <img src="{{ $site->logo_url }}" alt="{{ $site->site_name }}" width="48" height="48" class="h-12 w-12 rounded-full object-cover">
            @endif
            <span class="font-serif text-lg leading-tight">Эльза<br><span class="text-xs font-sans uppercase tracking-[0.2em] text-gold">косметолог</span></span>
        </a>

        <nav class="hidden items-center gap-8 text-sm lg:flex" aria-label="Основное меню">
            <a href="{{ route('home') }}" class="hover:text-gold">Главная</a>
            <div class="group relative">
                <button type="button" class="hover:text-gold">Процедуры ▾</button>
                <div class="invisible absolute left-0 top-full w-72 pt-3 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <ul class="rounded-2xl border border-nude bg-white p-2 shadow-xl">
                        @foreach ($categories as $c)
                            <li><a href="{{ route('procedures.show', $c) }}" class="block rounded-xl px-4 py-2 hover:bg-sand">{{ $c->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <a href="{{ route('price') }}" class="hover:text-gold">Цены</a>
            <a href="{{ route('contacts') }}" class="hover:text-gold">Контакты</a>
        </nav>

        <div class="hidden items-center gap-4 lg:flex">
            <a href="tel:{{ $site->phone }}" class="text-sm font-medium">{{ $site->phone_display }}</a>
            <a href="{{ route('home') }}#booking" class="btn btn-primary">Записаться</a>
            @auth
                <a href="{{ url('/admin') }}" class="text-sm font-medium hover:text-gold">Управление сайтом</a>
            @endauth
        </div>

        <button id="menu-toggle" type="button" class="p-2 lg:hidden" aria-label="Меню" aria-expanded="false" aria-controls="mobile-menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden max-h-[80vh] overflow-y-auto border-t border-nude bg-cream px-4 py-4 lg:hidden">
        <ul class="space-y-1 text-sm">
            <li><a href="{{ route('home') }}" class="block py-2">Главная</a></li>
            <li><a href="{{ route('price') }}" class="block py-2">Цены</a></li>
            <li><a href="{{ route('contacts') }}" class="block py-2">Контакты</a></li>
            @auth
                <li><a href="{{ url('/admin') }}" class="block py-2 font-medium text-gold-dark">Управление сайтом</a></li>
            @endauth
            <li class="pt-2 text-xs uppercase tracking-widest text-gold">Процедуры</li>
            @foreach ($categories as $c)
                <li><a href="{{ route('procedures.show', $c) }}" class="block py-2 pl-3">{{ $c->title }}</a></li>
            @endforeach
        </ul>
    </div>
</header>
