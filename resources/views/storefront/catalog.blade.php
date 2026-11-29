@extends('storefront.layout')

@section('title', 'Katalog Produk | Batik Rubung Kuning')

@section('content')
    <div class="py-[clamp(3rem,6vw,5rem)] mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] catalog-layout items-start gap-[clamp(1.5rem,3vw,2.75rem)] min-[48rem]:grid min-[48rem]:grid-cols-[minmax(15rem,17rem)_minmax(0,1fr)] [--catalog-sticky-top:calc(var(--catalog-header-height,4.75rem)+1rem)]">
        <aside class="catalog-sidebar group sticky top-(--catalog-sticky-top) z-[2] max-h-[calc(100dvh-var(--catalog-sticky-top)-1rem)] overflow-auto rounded-2xl bg-card p-5 shadow-storefront max-[48rem]:mb-6 max-[48rem]:px-4 max-[48rem]:py-2.5" aria-labelledby="catalog-filters-title">
            <div class="flex items-center gap-2.5 [&>i]:text-gold-ink [&>h2]:text-lg [&>h2]:font-bold">
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <h2 id="catalog-filters-title">Filter</h2>
                <button class="catalog-filter-toggle ml-auto inline-grid size-11 cursor-pointer place-items-center rounded-[.625rem] bg-surface min-[48rem]:hidden [&[aria-expanded=true]>i]:rotate-180" type="button" aria-labelledby="catalog-filters-title"
                    aria-controls="catalog-filter-form" aria-expanded="true" hidden>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </button>
            </div>
            <form id="catalog-filter-form" class="mt-[1.125rem] grid gap-4 max-[48rem]:group-data-[collapsed=true]:hidden min-[34rem]:max-[48rem]:grid-cols-2" action="{{ route('company.catalog') }}" method="get">
                @if ($errors->any())
                    <ul class="col-span-full list-disc pl-8! scroll-mt-4 rounded-[.625rem] px-4 py-3 [&>ul]:list-disc [&>ul]:pl-5 bg-[light-dark(#fff1f2,#42242a)] text-[light-dark(#9f1239,#ffc0c8)]" role="alert" lang="{{ app()->getLocale() }}">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
                <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                    <label for="catalog-search">Nama produk</label>
                    <input class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700" id="catalog-search" name="q" value="{{ $search }}" type="search" maxlength="100"
                        placeholder="Cari nama produk">
                </div>
                <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                    <label for="catalog-category">Kategori</label>
                    <select class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700 min-h-[2.875rem]" id="catalog-category" name="category">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $option)
                            <option value="{{ $option->slug }}" @selected($category === $option->slug)>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                    <label for="catalog-subcategory">Subkategori</label>
                    <select class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700 min-h-[2.875rem]" id="catalog-subcategory" name="subcategory">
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
                <fieldset class="col-span-full min-w-0 [&>legend]:text-[.9375rem] [&>legend]:font-semibold [&>p]:mt-1.5 [&>p]:mb-3 [&>p]:text-[.8125rem] [&>p]:text-muted">
                    <legend>Rentang harga (Rp)</legend>
                    <p id="catalog-price-note">Berdasarkan harga awal yang ditampilkan pada kartu produk.</p>
                    <div class="grid grid-cols-2 gap-2 [&_input]:px-2 [&_label]:text-[.8125rem]">
                        <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                            <label for="catalog-min-price">Minimum</label>
                            <input class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700" id="catalog-min-price" type="number" name="min_price" min="0" step="1"
                                inputmode="numeric" value="{{ $minimum }}" aria-describedby="catalog-price-note">
                        </div>
                        <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                            <label for="catalog-max-price">Maksimum</label>
                            <input class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700" id="catalog-max-price" type="number" name="max_price" min="0" step="1"
                                inputmode="numeric" value="{{ $maximum }}" aria-describedby="catalog-price-note">
                        </div>
                    </div>
                </fieldset>
                <button class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-transparent bg-gold text-[#302600] hover:bg-gold-hover" type="submit">Terapkan Filter</button>
                @if ($search !== '' || $category !== '' || $subcategory !== null || $minimum !== null || $maximum !== null)
                    <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-line bg-card hover:bg-surface" href="{{ route('company.catalog') }}">Reset Filter</a>
                @endif
            </form>
        </aside>

        <section class="min-w-0 [&_h1]:text-[clamp(2.25rem,5vw,3.75rem)] [&_h1]:font-bold [&_h1]:leading-[1.12] [&_h1]:tracking-[-.045em]" aria-labelledby="catalog-page-title">
            <div class="[&_h2]:text-[clamp(1.875rem,3.5vw,2.75rem)] [&_h2]:font-bold [&_h2]:leading-[1.15] [&_h2]:tracking-[-.035em] [&_p]:mt-3 [&_p]:max-w-[38rem] [&_p]:text-muted">
                <h1 id="catalog-page-title">Katalog Produk</h1>
                <p>Jelajahi semua kategori atau cari produk berdasarkan nama.</p>
            </div>
            @if ($products->isEmpty())
                <p class="mt-6 text-muted">Produk tidak ditemukan.</p>
            @else
                <p class="mt-6 text-muted">{{ $products->total() }} produk</p>
                <div class="mt-4 grid gap-4 min-[34rem]:grid-cols-2 min-[68rem]:grid-cols-3">
                    @foreach ($products as $product)
                        <article class="flex flex-col overflow-hidden rounded-2xl bg-card shadow-storefront motion-safe:transition motion-safe:hover:-translate-y-1 hover:shadow-[0_15px_32px_rgb(41_31_12_/_13%)]">
                            @if ($product->image)
                                <img class="aspect-[4/3] h-auto w-full bg-surface object-cover" src="{{ url('/api/storage-image/'.$product->image) }}" alt="{{ $product->name }}" width="480" height="360" loading="lazy">
                            @else
                                <div class="aspect-[4/3] h-auto w-full bg-surface object-cover grid place-items-center text-4xl text-stone-400" aria-hidden="true">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            @endif
                            <div class="flex flex-1 flex-col p-5 [&>h3]:mt-1.5 [&>h3]:mb-1.5 [&>h3]:text-lg [&>h3]:font-bold">
                                <p class="text-sm font-semibold text-gold-ink">{{ $product->category?->name }}@if ($product->subcategory) · {{ $product->subcategory->name }}@endif</p>
                                <h3>{{ $product->name }}</h3>
                                @if ($product->description)
                                    <p class="text-muted">{{ Str::limit($product->description, 125) }}</p>
                                @endif
                                <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-4">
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
                <nav class="mt-8 flex flex-wrap items-center justify-center gap-3" aria-label="Halaman katalog">
                    @if ($products->previousPageUrl())
                        <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-line bg-card hover:bg-surface" href="{{ $products->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                    @endif
                    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
                    @if ($products->nextPageUrl())
                        <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-line bg-card hover:bg-surface" href="{{ $products->nextPageUrl() }}" rel="next">Berikutnya</a>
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
