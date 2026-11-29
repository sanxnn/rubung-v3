@extends('storefront.layout')

@section('title', 'Batik Rubung Kuning | Galeri Batik Jember')
@section('description', 'Kenali Batik Rubung Kuning di Jember, jelajahi koleksi batik, dan hubungi tim untuk pesanan Anda.')

@section('content')
        <section id="home" class="relative isolate [background-image:linear-gradient(var(--grid)_1px,transparent_1px),linear-gradient(90deg,var(--grid)_1px,transparent_1px)] [background-size:36px_36px] before:absolute before:inset-0 before:-z-10 before:bg-linear-to-b before:from-[var(--hero-fade)] before:to-canvas" aria-labelledby="hero-title">
          <div class="grid items-center gap-[clamp(2rem,5vw,4.5rem)] py-[clamp(3rem,7vw,6rem)] min-[48rem]:grid-cols-2 mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)]">
            <div class="[&_h1]:max-w-[12ch] [&_h1]:text-[clamp(2.6rem,5.2vw,4.25rem)] [&_h1]:leading-[1.06] [&_h1]:font-[780] [&_h1]:tracking-[-.06em] [&_h1_span]:text-gold-ink [&>p:nth-of-type(2)]:mt-5 [&>p:nth-of-type(2)]:max-w-lg [&>p:nth-of-type(2)]:text-lg [&>p:nth-of-type(2)]:text-muted">
                <p class="mb-[1.15rem] flex items-center gap-2 text-sm font-semibold text-gold-ink"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Jember, Indonesia</p>
                <h1 id="hero-title">Batik dari Jember, <span>untuk setiap kesempatan.</span></h1>
                <p>Jelajahi koleksi batik Rubung Kuning untuk pemakaian sehari-hari, acara, dan pesanan khusus.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-transparent bg-gold text-[#302600] hover:bg-gold-hover" href="#catalog">Jelajahi Koleksi</a>
                    <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-line bg-card hover:bg-surface" href="#contact">Tanya Pesanan</a>
                </div>
            </div>
            <figure class="overflow-hidden rounded-[1.25rem] bg-card shadow-storefront [&>img]:aspect-[4/3] [&>img]:h-auto [&>img]:w-full [&>img]:bg-surface [&>img]:object-cover [&>figcaption]:px-4 [&>figcaption]:py-2.5 [&>figcaption]:text-[.8125rem] [&>figcaption]:text-muted">
                <img src="{{ asset('images/batik-company-profile.webp') }}"
                    alt="Ilustrasi kain batik biru indigo dan canting" width="1200" height="900" fetchpriority="high">
                <figcaption>Ilustrasi kain batik dan canting</figcaption>
            </figure>
          </div>
        </section>

        <section id="catalog" class="py-[clamp(3rem,6vw,5rem)] bg-surface" aria-labelledby="catalog-title">
            <div class="mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)]">
                <div class="[&_h2]:text-[clamp(1.875rem,3.5vw,2.75rem)] [&_h2]:font-bold [&_h2]:leading-[1.15] [&_h2]:tracking-[-.035em] [&_p]:mt-3 [&_p]:max-w-[38rem] [&_p]:text-muted flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 id="catalog-title">
                            @if ($featured->first()?->units_sold > 0)
                                Batik Terlaris
                            @else
                                Pilihan Batik
                            @endif
                        </h2>
                        <p>Produk dengan penjualan tertinggi ditampilkan lebih dulu.</p>
                    </div>
                    <a class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-line bg-card hover:bg-surface" href="{{ route('company.catalog') }}">Lihat Produk Selengkapnya</a>
                </div>
                @if ($featured->isEmpty())
                    <p class="mt-6 text-muted">Koleksi Batik belum tersedia.</p>
                @else
                    <div class="mt-7 grid gap-4 min-[34rem]:grid-cols-2 min-[48rem]:grid-cols-3">
                        @foreach ($featured as $product)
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
                                        @if ($product->units_sold > 0)
                                            <span class="rounded-full bg-gold-soft px-2.5 py-0.5 text-sm text-gold-ink">{{ $product->units_sold }} terjual</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="store-info" class="py-[clamp(3rem,6vw,5rem)] mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] grid items-start gap-[clamp(1.5rem,5vw,4rem)] min-[48rem]:grid-cols-[minmax(0,.85fr)_minmax(0,1.15fr)]" aria-labelledby="store-title">
            <div class="[&_h2]:text-[clamp(1.875rem,3.5vw,2.75rem)] [&_h2]:font-bold [&_h2]:leading-[1.15] [&_h2]:tracking-[-.035em] [&_p]:mt-3 [&_p]:max-w-[38rem] [&_p]:text-muted">
                <h2 id="store-title">Tentang Rubung Kuning</h2>
                <p>Batik Rubung Kuning menyediakan koleksi batik untuk pelanggan perorangan dan kebutuhan kelompok. Dari pilihan kain hingga pesanan kelompok, Anda dapat mendiskusikan motif, ukuran, dan kebutuhan sebelum memesan.</p>
                <p>Kami melayani pemesanan dari Jember. Untuk kunjungan, tanyakan lokasi dan jadwal melalui formulir kontak agar tim dapat membantu menyiapkannya.</p>
            </div>
            <ul class="grid gap-5 rounded-2xl bg-card p-6 shadow-storefront [&>li]:flex [&>li]:items-start [&>li]:gap-4 [&_p]:text-muted">
                <li>
                    <span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold-soft text-gold-ink"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                    <div><strong>Lokasi</strong><p>Jember, Jawa Timur</p></div>
                </li>
                <li>
                    <span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold-soft text-gold-ink"><i class="fa-solid fa-box" aria-hidden="true"></i></span>
                    <div><strong>Pesanan khusus</strong><p>Sampaikan kebutuhan motif, ukuran, atau jumlah untuk dibahas bersama tim.</p></div>
                </li>
                <li>
                    <span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold-soft text-gold-ink"><i class="fa-solid fa-truck" aria-hidden="true"></i></span>
                    <div><strong>Pengiriman</strong><p>Ongkir dihitung saat checkout berdasarkan alamat yang dipilih. Resi dapat dilihat pada detail pesanan setelah dikirim.</p></div>
                </li>
            </ul>
        </section>

        <section id="download-app" class="mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)]" aria-labelledby="app-title">
            <div class="flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-gold-soft p-[clamp(1.5rem,4vw,2.75rem)] [&_h2]:text-[clamp(1.5rem,3vw,2.125rem)]">
                <div class="[&_h2]:text-[clamp(1.875rem,3.5vw,2.75rem)] [&_h2]:font-bold [&_h2]:leading-[1.15] [&_h2]:tracking-[-.035em] [&_p]:mt-3 [&_p]:max-w-[38rem] [&_p]:text-muted">
                    <h2 id="app-title">Katalog dan pesanan dalam satu aplikasi</h2>
                    <p>Aplikasi pelanggan memuat katalog, checkout, riwayat pesanan, dan informasi pengiriman.</p>
                </div>
                <div class="grid gap-3">
                    <div class="flex flex-wrap items-center gap-3" aria-label="Toko aplikasi">
                        @foreach ([
                            ['Google Play', 'fa-google-play', config('services.storefront.google_play_url')],
                            ['App Store', 'fa-apple', config('services.storefront.app_store_url')],
                        ] as [$storeName, $icon, $storeUrl])
                            @if ($storeUrl)
                                <a class="inline-flex items-center gap-3 rounded-[.65rem] px-3.5 py-2 font-bold leading-tight [&_i]:text-[1.45rem] [&_small]:block [&_small]:text-[.8125rem] [&_small]:font-medium bg-badge text-white motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront" href="{{ $storeUrl }}">
                                    <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                                    <span><small>Unduh di</small>{{ $storeName }}</span>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-3 rounded-[.65rem] px-3.5 py-2 font-bold leading-tight [&_i]:text-[1.45rem] [&_small]:block [&_small]:text-[.8125rem] [&_small]:font-medium bg-card text-muted shadow-sm">
                                    <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                                    <span><small>Tautan belum tersedia</small>{{ $storeName }}</span>
                                </span>
                            @endif
                        @endforeach
                    </div>
                    @unless (config('services.storefront.google_play_url') && config('services.storefront.app_store_url'))
                        <a class="text-gold-ink underline underline-offset-4" href="#contact">Tanyakan akses aplikasi</a>
                    @endunless
                </div>
            </div>
        </section>

        <section id="contact" class="py-[clamp(3rem,6vw,5rem)] mx-auto w-[min(100%-3rem,74rem)] max-[34rem]:w-[calc(100%-2rem)] grid items-start gap-[clamp(1.5rem,5vw,4rem)] min-[48rem]:grid-cols-[minmax(0,.85fr)_minmax(0,1.15fr)]" aria-labelledby="contact-title">
            <div class="[&_h2]:text-[clamp(1.875rem,3.5vw,2.75rem)] [&_h2]:font-bold [&_h2]:leading-[1.15] [&_h2]:tracking-[-.035em] [&_p]:mt-3 [&_p]:max-w-[38rem] [&_p]:text-muted">
                <h2 id="contact-title">Hubungi Toko</h2>
                <p>Kirim pertanyaan tentang koleksi, pengiriman, atau kebutuhan pesanan khusus. Untuk pesanan yang sudah dibuat, sertakan nomor pesanan agar tim dapat menelusurinya.</p>
                <ul class="mt-6 grid gap-4 [&>li]:flex [&>li]:items-start [&>li]:gap-3.5 [&_p]:my-1">
                    <li><span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold-soft text-gold-ink"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                        <div><strong>Jember, Jawa Timur</strong><p>Hubungi tim sebelum merencanakan kunjungan.</p></div></li>
                    <li><span class="inline-grid size-10 shrink-0 place-items-center rounded-xl bg-gold-soft text-gold-ink"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span>
                        <div><strong>Layanan pelanggan</strong><p>Kami membalas melalui email yang Anda masukkan.</p>
                            @if ($publicEmail = config('services.storefront.public_email'))
                                <a class="text-gold-ink underline underline-offset-4" href="mailto:{{ $publicEmail }}">{{ $publicEmail }}</a>
                            @endif
                        </div></li>
                </ul>
            </div>
            <form class="grid gap-4 rounded-2xl bg-card p-[clamp(1rem,3.5vw,2rem)] shadow-storefront [&>h3]:text-xl [&>h3]:font-bold [&>button]:justify-self-start" action="{{ route('contact.send') }}" method="POST">
                @csrf
                <h3>Kirim pesan</h3>
                @if (session('contact_success'))
                    <p class="scroll-mt-4 rounded-[.625rem] px-4 py-3 [&>ul]:list-disc [&>ul]:pl-5 bg-[light-dark(#ecfdf3,#173429)] text-[light-dark(#14532d,#a7f3bf)]" role="status" lang="{{ app()->getLocale() }}" tabindex="-1" data-contact-feedback>{{ session('contact_success') }}</p>
                @endif
                @if ($errors->any())
                    <div class="scroll-mt-4 rounded-[.625rem] px-4 py-3 [&>ul]:list-disc [&>ul]:pl-5 bg-[light-dark(#fff1f2,#42242a)] text-[light-dark(#9f1239,#ffc0c8)]" role="alert" lang="{{ app()->getLocale() }}" tabindex="-1" data-contact-feedback>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <input type="text" name="website" tabindex="-1" autocomplete="off" hidden>
                <div class="grid gap-4 min-[34rem]:grid-cols-2">
                    <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                        <label for="contact-name">Nama lengkap</label>
                        <input class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700" id="contact-name" type="text" name="name" value="{{ old('name') }}"
                            required maxlength="100" autocomplete="name" placeholder="Contoh: Siti Aminah" @error('name') aria-invalid="true" @enderror>
                    </div>
                    <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                        <label for="contact-email">Email</label>
                        <input class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700" id="contact-email" type="email" name="email" value="{{ old('email') }}"
                            required maxlength="100" autocomplete="email" placeholder="Contoh: nama@email.com" @error('email') aria-invalid="true" @enderror>
                    </div>
                </div>
                <div class="grid gap-1.5 [&>label]:text-[.9375rem] [&>label]:font-semibold">
                    <label for="contact-message">Pesan</label>
                    <textarea class="w-full min-w-0 rounded-[.625rem] border border-field-line bg-card px-3 py-2.5 text-ink placeholder:text-placeholder aria-invalid:border-red-700 resize-y" id="contact-message" name="message" rows="5" required minlength="10" maxlength="5000" placeholder="Ceritakan kebutuhan Anda atau sertakan nomor pesanan."
                        @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                </div>
                <button class="inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl border px-[1.0625rem] py-2.5 text-center text-[.9375rem] font-bold motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront border-transparent bg-gold text-[#302600] hover:bg-gold-hover" type="submit">Kirim Pesan</button>
            </form>
        </section>
@endsection

@push('scripts')
    <script>
        document.querySelector('[data-contact-feedback]')?.focus();
    </script>
@endpush
