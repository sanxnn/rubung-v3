<footer class="site-footer">
    <div class="shell footer-grid">
        <div>
            <a class="brand" href="{{ route('company.home') }}">
                <span class="brand-icon"><i class="fa-solid fa-leaf" aria-hidden="true"></i></span>
                <span>Batik Rubung Kuning</span>
            </a>
            <p>Koleksi batik dan layanan pesanan khusus dari Jember, Jawa Timur.</p>
            @if ($publicEmail = config('services.storefront.public_email'))
                <a class="text-link" href="mailto:{{ $publicEmail }}">{{ $publicEmail }}</a>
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
            <div class="app-badges" aria-label="Toko aplikasi">
                @foreach ([
                    ['Google Play', 'fa-google-play', config('services.storefront.google_play_url')],
                    ['App Store', 'fa-apple', config('services.storefront.app_store_url')],
                ] as [$storeName, $icon, $storeUrl])
                    @if ($storeUrl)
                        <a class="store-badge" href="{{ $storeUrl }}">
                            <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                            <span><small>Unduh di</small>{{ $storeName }}</span>
                        </a>
                    @else
                        <span class="store-badge store-badge-unavailable">
                            <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                            <span><small>Tautan belum tersedia</small>{{ $storeName }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="shell footer-inner">
        <p>© {{ date('Y') }} Batik Rubung Kuning</p>
        <a href="{{ route('login') }}">Login Admin</a>
    </div>
</footer>
