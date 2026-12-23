<footer class="mt-24 bg-moss pb-20 text-cream/90 md:pb-0">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3">
        <div>
            <p class="font-serif text-2xl text-cream">{{ $site->site_name }}</p>
            <div class="site-footer-copy prose-content mt-3 text-sm text-cream/70">{!! str($site->footer_text)->sanitizeHtml() !!}</div>
        </div>
        <div class="text-sm">
            <p class="mb-3 text-xs uppercase tracking-widest text-gold">Навигация</p>
            <ul class="space-y-2">
                <li><a href="{{ route('home') }}" class="hover:text-gold">Главная</a></li>
                <li><a href="{{ route('price') }}" class="hover:text-gold">Цены</a></li>
                <li><a href="{{ route('contacts') }}" class="hover:text-gold">Контакты</a></li>
            </ul>
        </div>
        <div class="text-sm">
            <p class="mb-3 text-xs uppercase tracking-widest text-gold">Связаться</p>
            <ul class="space-y-2">
                <li><a href="tel:{{ $site->phone }}" class="hover:text-gold">{{ $site->phone_display }}</a></li>
                @if ($site->telegram)<li><a href="{{ $site->telegram }}" class="hover:text-gold" rel="noopener">Telegram</a></li>@endif
                @if ($site->max)<li><a href="{{ $site->max }}" class="hover:text-gold" rel="noopener">MAX</a></li>@endif
                @if ($site->whatsapp)<li><a href="{{ $site->whatsapp }}" class="hover:text-gold">WhatsApp</a></li>@endif
                @if ($site->instagram)<li><a href="{{ $site->instagram }}" class="hover:text-gold" rel="noopener">Instagram {{ $site->instagram_handle }}</a></li>@endif
            </ul>
        </div>
    </div>
    <div class="border-t border-cream/10 py-5 text-center text-xs text-cream/60">&copy; {{ date('Y') }} Все права защищены</div>
</footer>
