<footer class="mt-24 bg-moss pb-20 text-cream/90 md:pb-0">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3">
        <div>
            <p class="font-serif text-2xl text-cream">Эльза Эдуардовна</p>
            <p class="mt-3 text-sm text-cream/70">Косметолог. Инъекционные процедуры, пилинги, чистки, лазер. Бесплатная консультация в день процедуры.</p>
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
                <li><a href="tel:{{ config('site.phone') }}" class="hover:text-gold">{{ config('site.phone_display') }}</a></li>
                <li><a href="{{ config('site.whatsapp') }}" class="hover:text-gold">WhatsApp</a></li>
                <li><a href="{{ config('site.instagram') }}" class="hover:text-gold" rel="noopener">Instagram {{ config('site.instagram_handle') }}</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-cream/10 py-5 text-center text-xs text-cream/60">&copy; {{ date('Y') }} Все права защищены</div>
</footer>
