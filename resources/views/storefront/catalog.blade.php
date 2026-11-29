@extends('storefront.layout')

@section('title', 'Katalog Produk | Batik Rubung Kuning')

@section('content')
    <div class="section shell catalog-layout">
        <aside class="catalog-sidebar" aria-labelledby="catalog-filters-title">
            <div class="catalog-sidebar-heading">
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <h2 id="catalog-filters-title">Filter</h2>
                <button class="catalog-filter-toggle" type="button" aria-labelledby="catalog-filters-title"
                    aria-controls="catalog-filter-form" aria-expanded="true" hidden>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </button>
            </div>
            <form id="catalog-filter-form" class="catalog-filters" action="{{ route('company.catalog') }}" method="get">
                @if ($errors->any())
                    <ul class="catalog-filter-errors notice notice-error" role="alert" lang="{{ app()->getLocale() }}">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
                <div class="field">
                    <label for="catalog-search">Nama produk</label>
                    <input id="catalog-search" name="q" value="{{ $search }}" type="search" maxlength="100"
                        placeholder="Cari nama produk">
                </div>
                <div class="field">
                    <label for="catalog-category">Kategori</label>
                    <select id="catalog-category" name="category">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $option)
                            <option value="{{ $option->slug }}" @selected($category === $option->slug)>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="catalog-subcategory">Subkategori</label>
                    <select id="catalog-subcategory" name="subcategory">
                        <option value="">Semua subkategori</option>
                        @foreach ($categories->where(fn ($option) => $option->subcategories->isNotEmpty()) as $option)
                            <optgroup label="{{ $option->name }}" data-category="{{ $option->slug }}">
                                @foreach ($option->subcategories as $child)
                                    <option value="{{ $child->id }}" @selected((string) $subcategory === (string) $child->id)>{{ $child->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <fieldset class="catalog-price">
                    <legend>Rentang harga (Rp)</legend>
                    <p id="catalog-price-note">Berdasarkan harga awal yang ditampilkan pada kartu produk.</p>
                    <div class="catalog-price-fields">
                        <div class="field">
                            <label for="catalog-min-price">Minimum</label>
                            <input id="catalog-min-price" type="number" name="min_price" min="0" step="1"
                                inputmode="numeric" value="{{ $minimum }}" aria-describedby="catalog-price-note">
                        </div>
                        <div class="field">
                            <label for="catalog-max-price">Maksimum</label>
                            <input id="catalog-max-price" type="number" name="max_price" min="0" step="1"
                                inputmode="numeric" value="{{ $maximum }}" aria-describedby="catalog-price-note">
                        </div>
                    </div>
                </fieldset>
                <button class="button button-primary" type="submit">Terapkan Filter</button>
                @if ($search !== '' || $category !== '' || $subcategory !== null || $minimum !== null || $maximum !== null)
                    <a class="button button-secondary" href="{{ route('company.catalog') }}">Reset Filter</a>
                @endif
            </form>
        </aside>

        <section class="catalog-results" aria-labelledby="catalog-page-title">
            <div class="section-heading">
                <h1 id="catalog-page-title">Katalog Produk</h1>
                <p>Jelajahi semua kategori atau cari produk berdasarkan nama.</p>
            </div>
            @if ($products->isEmpty())
                <p class="empty-state">Produk tidak ditemukan.</p>
            @else
                <p class="result-count">{{ $products->total() }} produk</p>
                <div class="collection-grid">
                    @foreach ($products as $product)
                        <article class="collection-card product-card">
                            @if ($product->image)
                                <img class="product-media" src="{{ url('/api/storage-image/'.$product->image) }}" alt="{{ $product->name }}" width="480" height="360" loading="lazy">
                            @else
                                <div class="product-media product-placeholder" aria-hidden="true">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            @endif
                            <div class="product-card-body">
                                <p class="product-category">{{ $product->category?->name }}@if ($product->subcategory) · {{ $product->subcategory->name }}@endif</p>
                                <h3>{{ $product->name }}</h3>
                                @if ($product->description)
                                    <p>{{ Str::limit($product->description, 125) }}</p>
                                @endif
                                <div class="product-card-meta">
                                    @if ($product->variants_min_price !== null)
                                        <strong>Mulai Rp{{ number_format($product->variants_min_price, 0, ',', '.') }}</strong>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
            @if ($products->hasPages())
                <nav class="catalog-pagination" aria-label="Halaman katalog">
                    @if ($products->previousPageUrl())
                        <a class="button button-secondary" href="{{ $products->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                    @endif
                    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
                    @if ($products->nextPageUrl())
                        <a class="button button-secondary" href="{{ $products->nextPageUrl() }}" rel="next">Berikutnya</a>
                    @endif
                </nav>
            @endif
        </section>
    </div>

    <script>
        const catalogCategory = document.getElementById('catalog-category');
        const catalogSubcategory = document.getElementById('catalog-subcategory');

        function filterSubcategories() {
            for (const group of catalogSubcategory.querySelectorAll('optgroup')) {
                group.disabled = Boolean(catalogCategory.value) && group.dataset.category !== catalogCategory.value;
                group.hidden = group.disabled;
            }

            if (catalogSubcategory.selectedOptions[0]?.parentElement.disabled) {
                catalogSubcategory.value = '';
            }
        }

        catalogCategory.addEventListener('change', filterSubcategories);
        filterSubcategories();

        const catalogLayout = document.querySelector('.catalog-layout');
        const catalogSidebar = document.querySelector('.catalog-sidebar');
        const filterToggle = document.querySelector('.catalog-filter-toggle');
        const storefrontHeader = document.querySelector('.site-header');

        function setFiltersExpanded(expanded) {
            catalogSidebar.dataset.collapsed = String(!expanded);
            filterToggle.setAttribute('aria-expanded', String(expanded));
        }

        function updateCatalogOffset() {
            catalogLayout.style.setProperty('--catalog-header-height', `${storefrontHeader.offsetHeight}px`);
        }

        filterToggle.hidden = false;
        setFiltersExpanded(Boolean(catalogSidebar.querySelector('[role="alert"]')));
        filterToggle.addEventListener('click', () => {
            setFiltersExpanded(filterToggle.getAttribute('aria-expanded') !== 'true');
        });

        updateCatalogOffset();
        if ('ResizeObserver' in window) {
            new ResizeObserver(updateCatalogOffset).observe(storefrontHeader);
        } else {
            window.addEventListener('resize', updateCatalogOffset);
        }
    </script>
@endsection
