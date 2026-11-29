<!DOCTYPE html>
<html lang="id">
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
    <link rel="stylesheet" href="{{ asset('css/company-profile.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body id="page-top">
    @php
        $onHome = request()->routeIs('company.home');
        $homeSection = $onHome ? '' : route('company.home');
    @endphp
    <a class="skip-link" href="#main">Lewati ke konten utama</a>
    @include('storefront.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('storefront.footer')

    <a class="back-to-top" href="#page-top" aria-label="Kembali ke atas"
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
