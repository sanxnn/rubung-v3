<footer class="bg-surface text-sm text-muted [&_strong]:text-ink [&_a]:font-semibold">
    <div class="mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] grid gap-7 py-10 min-[34rem]:grid-cols-2 min-[48rem]:grid-cols-[1.1fr_.7fr_1.2fr] [&_nav]:grid [&_nav]:justify-items-start [&_nav]:gap-2 [&_nav_a:hover]:underline">
        <div>
            <a class="inline-flex items-center gap-3 font-[750] leading-tight" href="{{ route('company.home') }}">
                <span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold text-[#3d3000]"><i class="fa-solid fa-leaf" aria-hidden="true"></i></span>
                <span>Batik Rubung Kuning</span>
            </a>
            <p class="mt-3">Koleksi batik dan layanan pesanan khusus dari Jember, Jawa Timur.</p>
            @if ($publicEmail = config('services.storefront.public_email'))
                <a class="text-gold-ink underline underline-offset-4" href="mailto:{{ $publicEmail }}">{{ $publicEmail }}</a>
            @endif
        </div>
        <nav aria-label="Navigasi footer">
            <strong>Jelajahi</strong>
            <a href="{{ $homeSection }}#home">Beranda</a>
            <a href="{{ $homeSection }}#catalog">Pilihan Batik</a>
            <a href="{{ route('company.catalog') }}">Semua Produk</a>
            <a href="{{ $homeSection }}#store-info">Tentang Kami</a>
            <a href="{{ $homeSection }}#download-app">Aplikasi</a>
            <a href="{{ $homeSection }}#contact">Hubungi Toko</a>
        </nav>
        <div>
            <strong>Aplikasi Pelanggan</strong>
            <div class="flex flex-wrap items-center gap-3 mt-3" aria-label="Unduhan aplikasi">
                @include('storefront.app-release-links')
            </div>
        </div>
    </div>
    <div class="mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] flex min-h-[4.5rem] flex-wrap items-center justify-between gap-x-6 gap-y-3 border-t border-line py-4 [&>a:hover]:underline">
        <p>© {{ date('Y') }} Batik Rubung Kuning</p>
        <a href="{{ route('login') }}">Login Admin</a>
    </div>
</footer>
