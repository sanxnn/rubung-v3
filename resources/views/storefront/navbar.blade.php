<header class="site-header sticky top-0 z-[5] bg-card shadow-[0_1px_0_var(--line)]">
    <div class="mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] grid min-h-[4.75rem] grid-cols-[auto_1fr_auto_auto] items-center gap-[clamp(.75rem,2vw,1.5rem)] max-[64rem]:grid-cols-[minmax(0,1fr)_auto_auto] max-[64rem]:gap-2">
        <a class="inline-flex items-center gap-3 font-[750] leading-tight max-[34rem]:gap-1.5 max-[34rem]:text-sm" id="storefront-brand" href="{{ $homeSection }}#page-top">
            <span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold text-[#3d3000] max-[34rem]:size-8"><i class="fa-solid fa-leaf" aria-hidden="true"></i></span>
            <span>Batik Rubung Kuning</span>
        </a>
        <nav class="hidden items-center justify-center gap-1 text-[.9375rem] font-semibold text-muted min-[64rem]:flex [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2 [&>a]:whitespace-nowrap [&>a:hover]:bg-gold-soft [&>a:hover]:text-gold-ink [&>a[aria-current=page]]:bg-gold-soft [&>a[aria-current=page]]:text-gold-ink" aria-label="Navigasi utama">
            <a href="{{ $homeSection }}#home" @if ($onHome) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('company.catalog') }}" @if (! $onHome) aria-current="page" @endif>Koleksi</a>
            <a href="{{ $homeSection }}#store-info">Tentang Kami</a>
            <a href="{{ $homeSection }}#download-app">Aplikasi</a>
        </nav>
        <div class="flex shrink-0 items-center max-[64rem]:ml-auto">
            <button class="theme-toggle inline-grid min-h-9 min-w-[2.15rem] cursor-pointer place-items-center rounded-lg bg-surface text-sm font-bold text-muted hover:bg-gold-soft hover:text-gold-ink [&[aria-pressed=true]_.theme-moon]:hidden! [&[aria-pressed=false]_.theme-sun]:hidden!" type="button" aria-label="Mode gelap"
                title="Mode gelap" aria-pressed="false" hidden>
                <i class="fa-solid fa-moon theme-moon" aria-hidden="true"></i>
                <i class="fa-solid fa-sun theme-sun" aria-hidden="true"></i>
            </button>
        </div>
        <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-transparent bg-gold text-[#302600] hover:bg-gold-hover max-[64rem]:hidden" href="{{ $homeSection }}#contact">Hubungi Toko</a>
        <details class="mobile-nav relative min-[64rem]:hidden">
            <summary class="cursor-pointer rounded-[.625rem] bg-surface px-3 py-2 font-semibold max-[34rem]:p-2 max-[34rem]:text-sm">Menu</summary>
            <nav class="absolute right-0 top-[calc(100%+.625rem)] min-w-48 rounded-xl bg-card p-2 shadow-storefront [&>a]:block [&>a]:rounded-lg [&>a]:px-2.5 [&>a]:py-2 [&>a:hover]:bg-gold-soft [&>a[aria-current=page]]:bg-gold-soft [&>a[aria-current=page]]:text-gold-ink" aria-label="Navigasi seluler">
                <a href="{{ $homeSection }}#home" @if ($onHome) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('company.catalog') }}" @if (! $onHome) aria-current="page" @endif>Koleksi</a>
                <a href="{{ $homeSection }}#store-info">Tentang Kami</a>
                <a href="{{ $homeSection }}#download-app">Aplikasi</a>
                <a href="{{ $homeSection }}#contact">Hubungi Toko</a>
            </nav>
        </details>
    </div>
</header>
