@props(['banners'])

@if ($banners->isNotEmpty())
<section class="store-carousel" aria-label="Banner toko" aria-roledescription="carousel" data-banner-carousel>
    @foreach ($banners as $banner)
        <div class="market-hero" data-banner-slide @unless($loop->first) data-banner-inactive inert @endunless>
            <div class="market-hero-art">
                <img src="{{ $banner->imageUrl() }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first) fetchpriority="high" @endif width="1440" height="960">
            </div>
            <div class="store-wrap market-hero-inner">
                <div class="market-hero-copy">
                    @if ($banner->badge)<span class="hero-store-badge">{{ $banner->badge }}</span>@endif
                    @if ($loop->first)
                        <h1>{{ $banner->title }}@if($banner->highlight)<span>{{ $banner->highlight }}</span>@endif</h1>
                    @else
                        <h2>{{ $banner->title }}@if($banner->highlight)<span>{{ $banner->highlight }}</span>@endif</h2>
                    @endif
                    @if ($banner->description)<p>{{ $banner->description }}</p>@endif
                    @if ($banner->link)
                        <a class="store-button market-yellow" href="{{ $banner->link }}">{{ $banner->button_label ?: 'Lihat selengkapnya' }} <span aria-hidden="true">→</span></a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
    @if ($banners->count() > 1)
        <div class="carousel-controls" data-banner-controls hidden>
            <button type="button" data-banner-step="-1" class="carousel-arrow carousel-prev" aria-label="Banner sebelumnya"><x-store.icon name="left" /></button>
            @foreach ($banners as $banner)
                <button type="button" data-banner-index="{{ $loop->index }}" aria-label="Tampilkan banner {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"><span></span></button>
            @endforeach
            <button type="button" data-banner-step="1" class="carousel-arrow carousel-next" aria-label="Banner berikutnya"><x-store.icon name="right" /></button>
        </div>
    @endif
</section>
@endif
