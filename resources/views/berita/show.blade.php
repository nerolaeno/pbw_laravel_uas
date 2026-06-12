@extends('layouts.public')

@push('styles')
<style>
    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.75fr) minmax(300px, 0.8fr);
        gap: 28px;
        align-items: start;
    }

    .detail-main,
    .detail-side {
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(217, 222, 245, 0.95);
        border-radius: 24px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.08);
    }

    .detail-main {
        overflow: hidden;
    }

    .detail-media {
        position: relative;
        height: 420px;
        background: linear-gradient(135deg, #dbe5ff, #eef4ff);
    }

    .detail-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-body {
        padding: 32px;
    }

    .detail-slider-button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 48px;
        height: 48px;
        border: none;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.48);
        color: #ffffff;
        font-size: 24px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .detail-slider-button:hover {
        background: rgba(15, 23, 42, 0.68);
        transform: translateY(-50%) scale(1.04);
    }

    .detail-slider-button.prev {
        left: 16px;
    }

    .detail-slider-button.next {
        right: 16px;
    }

    .detail-chip {
        display: inline-flex;
        padding: 8px 14px;
        border-radius: 999px;
        background: #1737a3;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .detail-title {
        margin: 18px 0 16px;
        font-size: clamp(34px, 5vw, 54px);
        line-height: 1.06;
        letter-spacing: -0.06em;
    }

    .detail-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        color: #5f6b85;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 24px;
    }

    .detail-copy {
        color: #334155;
        line-height: 1.9;
        font-size: 16px;
        white-space: pre-line;
    }

    .detail-side {
        padding: 24px;
    }

    .detail-side h3 {
        margin: 0 0 16px;
        font-size: 20px;
        letter-spacing: -0.03em;
    }

    .side-list {
        display: grid;
        gap: 14px;
    }

    .side-card {
        display: block;
        padding: 16px;
        border-radius: 18px;
        background: #f8faff;
        border: 1px solid rgba(217, 222, 245, 0.95);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .side-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }

    .side-card strong {
        display: block;
        margin-bottom: 8px;
        line-height: 1.5;
    }

    .side-card span {
        color: #5f6b85;
        font-size: 14px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: #1737a3;
        font-weight: 700;
    }

    @media (max-width: 980px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }

        .detail-media {
            height: 300px;
        }
    }
</style>
@endpush

@section('content')
<a href="{{ route('home') }}" class="back-link">
    <span>&larr;</span>
    <span>Kembali ke beranda</span>
</a>

<div class="detail-layout">
    <article class="detail-main">
        <div class="detail-media">
            @if (count($berita->semua_gambar))
                <img
                    src="{{ asset('storage/' . $berita->semua_gambar[0]) }}"
                    alt="{{ $berita->judul }}"
                    id="detail-main-image"
                    data-images='@json(array_map(fn ($image) => asset('storage/' . $image), $berita->semua_gambar))'
                >
                @if (count($berita->semua_gambar) > 1)
                    <button type="button" class="detail-slider-button prev" data-slider-direction="prev" aria-label="Gambar sebelumnya">&#8249;</button>
                    <button type="button" class="detail-slider-button next" data-slider-direction="next" aria-label="Gambar berikutnya">&#8250;</button>
                @endif
            @endif
        </div>

        <div class="detail-body">
            <span class="detail-chip">{{ ucfirst($berita->kategori) }}</span>
            <h1 class="detail-title">{{ $berita->judul }}</h1>
            <div class="detail-meta">
                <span>Penulis: {{ $berita->author }}</span>
                <span>{{ \Illuminate\Support\Carbon::parse($berita->tanggal_terbit)->format('d F Y') }}</span>
            </div>
            <div class="detail-copy">{!! $berita->informasi !!}</div>
        </div>
    </article>

    <aside class="detail-side">
        <h3>Berita Terkait</h3>
        <div class="side-list">
            @forelse ($relatedBeritas as $item)
                <a href="{{ route('berita.show', $item->id) }}" class="side-card">
                    <strong>{{ \Illuminate\Support\Str::limit($item->judul, 52) }}</strong>
                    <span>{{ \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->format('d M Y') }} - {{ $item->author }}</span>
                </a>
            @empty
                <div class="side-card">
                    <strong>Belum ada berita terkait</strong>
                    <span>Berita lain akan muncul di bagian ini setelah konten baru dipublikasikan.</span>
                </div>
            @endforelse
        </div>
    </aside>
</div>
@if (count($berita->semua_gambar) > 1)
    <script>
        (function () {
            var mainImage = document.getElementById('detail-main-image');
            var controls = Array.from(document.querySelectorAll('[data-slider-direction]'));
            var images = JSON.parse(mainImage.dataset.images || '[]');
            var activeIndex = 0;

            if (!mainImage || !images.length) {
                return;
            }

            function renderImage(index) {
                activeIndex = index;
                mainImage.src = images[index];
            }

            controls.forEach(function (control) {
                control.addEventListener('click', function () {
                    var nextIndex = control.dataset.sliderDirection === 'next'
                        ? (activeIndex + 1) % images.length
                        : (activeIndex - 1 + images.length) % images.length;

                    renderImage(nextIndex);
                });
            });
        })();
    </script>
@endif
@endsection
