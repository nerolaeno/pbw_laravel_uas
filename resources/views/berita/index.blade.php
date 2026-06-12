@extends('layouts.public')

@push('styles')
<style>
    .list-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 26px;
    }

    .list-head h1 {
        margin: 0;
        font-size: clamp(34px, 5vw, 54px);
        letter-spacing: -0.06em;
    }

    .list-head p {
        margin: 10px 0 0;
        color: #5f6b85;
        line-height: 1.7;
    }

    .public-news-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .public-news-card {
        display: block;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(217, 222, 245, 0.95);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.06);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .public-news-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 24px 52px rgba(15, 23, 42, 0.12);
    }

    .public-news-card__media {
        position: relative;
        height: 220px;
        background: linear-gradient(135deg, #dbe5ff, #eef4ff);
    }

    .public-news-card__media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .public-news-card__body {
        padding: 20px;
    }

    .public-news-card__title {
        margin: 0 0 12px;
        font-size: 20px;
        line-height: 1.4;
        letter-spacing: -0.03em;
    }

    .public-news-card__excerpt {
        margin: 0 0 18px;
        color: #5f6b85;
        line-height: 1.7;
    }

    .public-news-card__meta {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        color: #5f6b85;
        font-size: 13px;
        font-weight: 600;
    }

    .public-pager {
        margin-top: 28px;
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .public-pager a,
    .public-pager span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        padding: 14px 18px;
        border-radius: 14px;
        font-weight: 700;
    }

    .public-pager a {
        background: #1737a3;
        color: #fff;
    }

    .public-pager span {
        background: #fff;
        border: 1px solid rgba(217, 222, 245, 0.95);
        color: #94a3b8;
    }

    .empty-state {
        background: rgba(255, 255, 255, 0.94);
        border: 1px dashed rgba(173, 184, 221, 0.95);
        border-radius: 22px;
        padding: 48px 24px;
        text-align: center;
        color: #5f6b85;
    }

    @media (max-width: 1024px) {
        .public-news-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .list-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .public-news-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<section>
    <div class="list-head">
        <div>
            <h1>Semua Berita Sekolah</h1>
            <p>Jelajahi seluruh berita, pengumuman, dan kegiatan resmi SMA Cakrawala Nusantara yang telah dipublikasikan.</p>
        </div>
    </div>

    @if (!empty($search))
        <div style="margin:0 0 18px;padding:16px 20px;border:1px solid rgba(217,222,245,.95);border-radius:18px;background:rgba(255,255,255,.92);color:#314566;font-weight:600;">
            Hasil pencarian untuk kata kunci: "{{ $search }}"
        </div>
    @endif

    @if ($beritas->count())
        <div class="public-news-grid">
            @foreach ($beritas as $berita)
                <a href="{{ route('berita.show', $berita->id) }}" class="public-news-card">
                    <div class="public-news-card__media">
                        @if ($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                        @endif
                    </div>
                    <div class="public-news-card__body">
                        <div style="margin-bottom:12px;">
                            <span style="display:inline-flex;padding:8px 12px;border-radius:999px;background:#2563eb;color:#fff;font-size:12px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;">
                                {{ ucfirst($berita->kategori) }}
                            </span>
                        </div>
                        <h2 class="public-news-card__title">{{ $berita->judul }}</h2>
                        <p class="public-news-card__excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($berita->informasi), 140) }}</p>
                        <div class="public-news-card__meta">
                            <span>{{ $berita->author }}</span>
                            <span>{{ \Illuminate\Support\Carbon::parse($berita->tanggal_terbit)->format('d M Y') }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="public-pager">
            @if ($beritas->onFirstPage())
                <span>Sebelumnya</span>
            @else
                <a href="{{ $beritas->previousPageUrl() }}">Sebelumnya</a>
            @endif

            @if ($beritas->hasMorePages())
                <a href="{{ $beritas->nextPageUrl() }}">Berikutnya</a>
            @else
                <span>Berikutnya</span>
            @endif
        </div>
    @else
        <div class="empty-state">
            Belum ada berita dari SMA Cakrawala Nusantara yang tersedia untuk ditampilkan.
        </div>
    @endif
</section>
@endsection
