<!DOCTYPE html>
<html lang="id" class="scroll-pt-24 motion-safe:scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Kenali Batik Rubung Kuning di Jember, jelajahi koleksi batik, dan hubungi tim untuk pesanan Anda.')">
    <title>@yield('title', 'Batik Rubung Kuning | Galeri Batik Jember')</title>
    <script>
        (() => {
            try {
                const preference = localStorage.getItem('rubung-storefront-theme');
                if (preference === 'light' || preference === 'dark') {
                    document.documentElement.dataset.theme = preference;
                }
            } catch {
                // The system theme is still available when browser storage is disabled.
            }
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme inline {
            --color-ink: var(--ink);
            --color-muted: var(--muted);
            --color-gold: var(--gold);
            --color-gold-hover: var(--gold-hover);
            --color-gold-ink: var(--gold-ink);
            --color-gold-soft: var(--gold-soft);
            --color-line: var(--line);
            --color-surface: var(--surface);
            --color-canvas: var(--canvas);
            --color-card: var(--card);
            --color-field-line: var(--field-line);
            --color-placeholder: var(--placeholder);
            --color-badge: var(--badge);
            --shadow-storefront: var(--shadow);
        }

        :root {
            color-scheme: light dark;
            --ink: light-dark(#252525, #faf7ef);
            --muted: light-dark(#57534e, #c5c1b8);
            --gold: #f4c430;
            --gold-hover: #edb918;
            --gold-ink: light-dark(#725400, #f8d675);
            --gold-soft: light-dark(#fff7db, #3b301b);
            --line: light-dark(#e7e5e4, #413c33);
            --surface: light-dark(#fafaf8, #24211b);
            --canvas: light-dark(#fff, #191713);
            --card: light-dark(#fff, #29251e);
            --field-line: light-dark(#d6d3d1, #686054);
            --placeholder: light-dark(#6e675e, #b8aea1);
            --grid: light-dark(rgb(181 137 0 / 8%), rgb(244 196 48 / 11%));
            --hero-fade: light-dark(rgb(255 255 255 / 24%), rgb(25 23 19 / 24%));
            --badge: light-dark(#252525, #100f0c);
            --shadow: 0 2px 5px light-dark(rgb(41 31 12 / 4%), rgb(0 0 0 / 20%)), 0 16px 40px -18px light-dark(rgb(41 31 12 / 19%), rgb(0 0 0 / 70%));
        }

        :root[data-theme="light"] { color-scheme: light; }
        :root[data-theme="dark"] { color-scheme: dark; }

        @layer base {
            :focus-visible {
                @apply outline-3 outline-offset-4 outline-gold-ink;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body id="page-top" class="bg-canvas font-sans leading-[1.6] text-ink">
    @php
        $onHome = request()->routeIs('company.home');
        $homeSection = $onHome ? '' : route('company.home');
    @endphp
    <a class="fixed top-4 left-4 z-10 -translate-y-[200%] rounded-lg bg-card px-4 py-2.5 focus:translate-y-0" href="#main">Lewati ke konten utama</a>
    @include('storefront.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('storefront.footer')

    <a class="back-to-top fixed right-[max(1rem,env(safe-area-inset-right))] bottom-[max(1rem,env(safe-area-inset-bottom))] z-[6] grid size-[2.875rem] place-items-center rounded-[.85rem] bg-gold text-[#302600] shadow-storefront hover:bg-gold-hover motion-safe:transition motion-safe:hover:-translate-y-0.5" href="#page-top" aria-label="Kembali ke atas"
        title="Kembali ke atas" hidden>
        <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
    </a>

    <script>
        const themeButton = document.querySelector('.theme-toggle');
        const storefrontRoot = document.documentElement;
        const systemTheme = matchMedia('(prefers-color-scheme: dark)');
        const darkThemeIsActive = () => storefrontRoot.dataset.theme
            ? storefrontRoot.dataset.theme === 'dark'
            : systemTheme.matches;
        const updateThemeButton = () => themeButton.setAttribute('aria-pressed', String(darkThemeIsActive()));

        updateThemeButton();
        themeButton.hidden = false;
        systemTheme.addEventListener('change', updateThemeButton);
        themeButton.addEventListener('click', () => {
            const theme = darkThemeIsActive() ? 'light' : 'dark';
            storefrontRoot.dataset.theme = theme;
            updateThemeButton();
            try {
                localStorage.setItem('rubung-storefront-theme', theme);
            } catch {
                // Keep the selection for the current page.
            }
        });

        const mobileNav = document.querySelector('.mobile-nav');
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => { mobileNav.open = false; });
        });
        mobileNav.addEventListener('keydown', event => {
            if (event.key === 'Escape' && mobileNav.open) {
                mobileNav.open = false;
                mobileNav.querySelector('summary').focus();
            }
        });
        const backToTop = document.querySelector('.back-to-top');
        const updateBackToTop = () => { backToTop.hidden = window.scrollY < 480; };

        updateBackToTop();
        window.addEventListener('scroll', updateBackToTop, { passive: true });
        backToTop.addEventListener('click', () => {
            document.getElementById('storefront-brand').focus({ preventScroll: true });
        });
    </script>
    @stack('scripts')
</body>
</html>
