@extends('layouts.app')

@section('title', 'Gallery | ' . \App\Models\Setting::get('site_name', 'Kebah'))
@section('description', 'Photos of our food, our grill and happy moments at Kebah.')

@section('content')
    @php
        use App\Models\Setting;

        $kicker = Setting::get('gallery_kicker') ?: 'Our gallery';
        $titleLines = array_values(array_filter(array_map('trim',
            explode('|', (string) (Setting::get('gallery_title') ?: 'Moments at|Kebah')))));
        $subtitle = Setting::get('gallery_subtitle');
    @endphp

    <section class="gallery-hero">
        <p class="gp-in font-script text-3xl text-gold" style="--d: .05s">{{ $kicker }}</p>

        <h1 class="gp-title h-display">
            @foreach ($titleLines as $i => $line)
                <span class="gp-line">
                    <span style="--i: {{ $i }}" class="{{ $i === 1 ? 'text-ember' : '' }}">{{ $line }}</span>
                </span>
            @endforeach
        </h1>

        @if ($subtitle)
            <p class="gp-in mx-auto mt-5 max-w-xl text-lg text-cream/75" style="--d: .4s">{{ $subtitle }}</p>
        @elseif ($photos->isNotEmpty())
            <p class="gp-in mt-5 text-cream/60" style="--d: .4s">
                {{ $photos->count() }} photos · Tap any photo to view it big
            </p>
        @endif
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-10 md:px-10">
        @if ($photos->isEmpty())
            <p class="py-20 text-center text-lg text-cream/60">Photos coming soon 📸</p>
        @else
            <div class="masonry gallery-grid">
                @foreach ($photos as $photo)
                    <figure data-reveal style="--d: {{ ($loop->index % 3) * 80 }}ms">
                        <button type="button" class="gp-open" data-lightbox="{{ $loop->index }}"
                                aria-label="View photo {{ $loop->iteration }}">
                            <x-img :src="$photo->image" :alt="$photo->caption ?: 'Kebah photo'"
                                   :widths="[640, 1280]" sizes="(min-width: 768px) 33vw, 50vw"
                                   :eager="$loop->index < 4" />
                        </button>
                        @if ($photo->caption)
                            <figcaption>{{ $photo->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif

        <div class="mt-16 text-center" data-reveal>
            <a href="{{ url('/') }}#menu" class="sticker" style="--tilt: -3deg">See our menu</a>
        </div>
    </section>

    {{-- পুরো স্ক্রিনে ছবি দেখা --}}
    <div id="lightbox" class="lb" role="dialog" aria-label="Photo viewer" aria-hidden="true" inert
         data-photos="{{ json_encode($photos->map(fn ($photo) => [
             'src' => \App\Support\Img::best($photo->image, 1280),
             'caption' => $photo->caption,
         ])->values()) }}">
        <button type="button" class="lb-close" data-lb-close aria-label="Close">✕</button>
        <button type="button" class="lb-nav" data-lb-prev aria-label="Previous photo">←</button>
        <figure class="lb-stage">
            <img class="lb-img" alt="">
            <figcaption class="lb-cap"></figcaption>
        </figure>
        <button type="button" class="lb-nav" data-lb-next aria-label="Next photo">→</button>
        <p class="lb-count"></p>
    </div>
@endsection
