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
                @foreach ([
                    ['Android', 'fa-android', config('services.storefront.android_apk_url'), 'Unduh APK'],
                    ['App Store', 'fa-apple', config('services.storefront.app_store_url'), 'Unduh di'],
                ] as [$storeName, $icon, $storeUrl, $downloadLabel])
                    @if ($storeUrl)
                        <a class="inline-flex items-center gap-3 rounded-[.65rem] px-3.5 py-2 font-bold leading-tight [&_i]:text-[1.45rem] [&_small]:block [&_small]:text-[.8125rem] [&_small]:font-medium bg-badge text-white motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront" href="{{ $storeUrl }}">
                            <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                            <span><small>{{ $downloadLabel }}</small>{{ $storeName }}</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-3 rounded-[.65rem] px-3.5 py-2 font-bold leading-tight [&_i]:text-[1.45rem] [&_small]:block [&_small]:text-[.8125rem] [&_small]:font-medium bg-card text-muted shadow-sm">
                            <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                            <span><small>Tautan belum tersedia</small>{{ $storeName }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] flex min-h-[4.5rem] flex-wrap items-center justify-between gap-x-6 gap-y-3 border-t border-line py-4 [&>a:hover]:underline">
        <p>© {{ date('Y') }} Batik Rubung Kuning</p>
        <a href="{{ route('login') }}">Login Admin</a>
    </div>
</footer>
