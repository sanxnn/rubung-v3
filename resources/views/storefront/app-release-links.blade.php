@foreach ([['Android', 'fa-android'], ['iOS', 'fa-apple']] as [$platform, $icon])
    <a class="inline-flex items-center gap-3 rounded-[.65rem] px-3.5 py-2 font-bold leading-tight [&_i]:text-[1.45rem] [&_small]:block [&_small]:text-[.8125rem] [&_small]:font-medium bg-badge text-white motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:shadow-storefront"
        href="{{ config('services.storefront.app_releases_url') }}" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
        <span><small>Lihat rilis untuk</small>{{ $platform }}</span>
    </a>
@endforeach
