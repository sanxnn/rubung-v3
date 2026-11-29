<header class="site-header">
    <div class="shell header-inner">
        <a class="brand" id="storefront-brand" href="{{ $homeSection }}#page-top">
            <span class="brand-icon"><i class="fa-solid fa-leaf" aria-hidden="true"></i></span>
            <span>Batik Rubung Kuning</span>
        </a>
        <nav class="desktop-nav" aria-label="Navigasi utama">
            <a href="{{ $homeSection }}#home" @if ($onHome) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('company.catalog') }}" @if (! $onHome) aria-current="page" @endif>Koleksi</a>
            <a href="{{ $homeSection }}#store-info">Tentang Kami</a>
            <a href="{{ $homeSection }}#download-app">Aplikasi</a>
        </nav>
        <div class="storefront-preferences">
            <button class="theme-toggle" type="button" aria-label="Mode gelap"
                title="Mode gelap" aria-pressed="false" hidden>
                <i class="fa-solid fa-moon theme-moon" aria-hidden="true"></i>
                <i class="fa-solid fa-sun theme-sun" aria-hidden="true"></i>
            </button>
        </div>
        <a class="button button-primary header-contact" href="{{ $homeSection }}#contact">Hubungi Toko</a>
        <details class="mobile-nav">
            <summary>Menu</summary>
            <nav aria-label="Navigasi seluler">
                <a href="{{ $homeSection }}#home" @if ($onHome) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('company.catalog') }}" @if (! $onHome) aria-current="page" @endif>Koleksi</a>
                <a href="{{ $homeSection }}#store-info">Tentang Kami</a>
                <a href="{{ $homeSection }}#download-app">Aplikasi</a>
                <a href="{{ $homeSection }}#contact">Hubungi Toko</a>
            </nav>
        </details>
    </div>
</header>
