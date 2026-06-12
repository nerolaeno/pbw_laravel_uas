@extends('layouts.public')

@push('styles')
<style>
    .hero-card {
        position: relative;
        min-height: 560px;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
        border: 1px solid rgba(217, 222, 245, 0.9);
        margin-bottom: 26px;
        background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
    }

    .hero-card,
    .news-card {
        display: block;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .hero-card:hover,
    .news-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 28px 64px rgba(15, 23, 42, 0.16);
    }

    .hero-card__image,
    .news-card__image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-card__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(6, 13, 32, 0.06) 0%, rgba(8, 14, 34, 0.72) 100%);
    }

    .hero-card__content {
        position: absolute;
        left: 34px;
        right: 34px;
        bottom: 34px;
        color: #ffffff;
        max-width: 720px;
    }

    .hero-chip,
    .card-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 999px;
        background: #1737a3;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .hero-card h1 {
        margin: 18px 0 16px;
        font-size: clamp(38px, 5vw, 62px);
        line-height: 1.02;
        letter-spacing: -0.06em;
        text-shadow: 0 4px 14px rgba(8, 14, 34, 0.34);
    }

    .hero-meta,
    .news-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        font-size: 14px;
        font-weight: 600;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 28px;
        align-items: start;
    }

    .section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 10px 0 20px;
    }

    .section-head h2 {
        margin: 0;
        font-size: clamp(26px, 3vw, 36px);
        letter-spacing: -0.05em;
    }

    .section-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .section-pills a {
        display: inline-flex;
        align-items: center;
        padding: 10px 18px;
        border-radius: 999px;
        border: 1px solid rgba(217, 222, 245, 0.95);
        background: #f4f6ff;
        color: #314566;
        font-size: 13px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .section-pills a.is-active {
        background: #1737a3;
        border-color: #1737a3;
        color: #ffffff;
    }

    .section-pills a:hover {
        border-color: #1737a3;
        color: #1737a3;
    }

    .section-pills a.is-active:hover {
        color: #ffffff;
    }

    .news-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .news-card,
    .sidebar-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(217, 222, 245, 0.95);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.06);
    }

    .news-card__media {
        position: relative;
        height: 260px;
        background: linear-gradient(135deg, #dbe5ff, #eef4ff);
    }

    .news-card__media .card-chip {
        position: absolute;
        left: 18px;
        top: 18px;
        background: #2563eb;
        color: #ffffff;
    }

    .news-card__body {
        padding: 22px 24px 24px;
    }

    .news-card__top {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }

    .news-card__title {
        margin: 0 0 14px;
        font-size: 20px;
        line-height: 1.35;
        letter-spacing: -0.03em;
        color: #1e293b;
    }

    .news-card__excerpt {
        margin: 0 0 24px;
        color: #64748b;
        line-height: 1.7;
        font-size: 15px;
    }

    .news-card__link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2563eb;
        font-size: 16px;
        font-weight: 700;
    }

    .sidebar-stack {
        display: grid;
        gap: 18px;
    }

    .sidebar-card {
        padding: 22px;
    }

    .sidebar-card h3 {
        margin: 0 0 18px;
        font-size: 18px;
        letter-spacing: -0.03em;
    }

    .announcement-list {
        display: grid;
        gap: 14px;
    }

    .announcement-item {
        padding: 16px;
        border-radius: 16px;
        border-left: 3px solid #1737a3;
        background: rgba(244, 246, 255, 0.9);
    }

    .announcement-item strong {
        display: block;
        margin-bottom: 8px;
        font-size: 15px;
        line-height: 1.5;
    }

    .announcement-item span,
    .announcement-item small {
        color: #5f6b85;
        display: block;
        line-height: 1.6;
    }

    .tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .tag-list span {
        display: inline-flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 12px;
        background: #eef2ff;
        color: #314566;
        font-size: 14px;
        font-weight: 600;
    }

    .newsletter {
        background: linear-gradient(160deg, #1737a3 0%, #0e2674 100%);
        color: #ffffff;
    }

    .newsletter p {
        margin: 0 0 18px;
        color: rgba(255, 255, 255, 0.82);
        line-height: 1.7;
    }

    .newsletter .newsletter-input {
        width: 100%;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 14px 16px;
        font: inherit;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.08);
        outline: none;
        margin-bottom: 12px;
    }

    .newsletter .newsletter-input::placeholder {
        color: rgba(255, 255, 255, 0.72);
    }

    .newsletter .newsletter-button,
    .load-more {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        padding: 14px 20px;
        font: inherit;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .newsletter .newsletter-button {
        width: 100%;
        background: #ffffff;
        color: #1737a3;
    }

    .empty-state {
        background: rgba(255, 255, 255, 0.94);
        border: 1px dashed rgba(173, 184, 221, 0.95);
        border-radius: 22px;
        padding: 48px 24px;
        text-align: center;
        color: #5f6b85;
    }

    .load-more-wrap {
        margin-top: 22px;
        display: flex;
        justify-content: center;
    }

    .load-more {
        background: #ffffff;
        border-color: #1737a3;
        color: #1737a3;
        min-width: 220px;
    }

    @media (max-width: 1180px) {
        .news-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .hero-card {
            min-height: 440px;
        }

        .hero-card__content {
            left: 20px;
            right: 20px;
            bottom: 20px;
        }

        .section-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .news-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $featured = $beritas->first();
    $newsCards = $beritas->skip(1)->take(3);
    $announcements = $beritas->take(3);
    $categoryLabels = [
        'prestasi' => 'Prestasi',
        'kegiatan' => 'Kegiatan',
        'pengumuman' => 'Pengumuman',
    ];
    $activeKategori = $kategori ?? '';
@endphp

@if (!empty($search))
    <div style="margin:0 0 18px;padding:16px 20px;border:1px solid rgba(217,222,245,.95);border-radius:18px;background:rgba(255,255,255,.92);color:#314566;font-weight:600;">
        Hasil pencarian untuk kata kunci: "{{ $search }}"
    </div>
@endif

@if (!empty($activeKategori))
    <div style="margin:0 0 18px;padding:16px 20px;border:1px solid rgba(217,222,245,.95);border-radius:18px;background:rgba(255,255,255,.92);color:#314566;font-weight:600;">
        Menampilkan kategori: "{{ $categoryLabels[$activeKategori] ?? ucfirst($activeKategori) }}"
    </div>
@endif

@if ($featured)
    <a href="{{ route('berita.show', $featured->id) }}" class="hero-card">
        @if ($featured->gambar)
            <img src="{{ asset('storage/' . $featured->gambar) }}" alt="{{ $featured->judul }}" class="hero-card__image">
        @else
            <div style="position:absolute;inset:0;background:linear-gradient(135deg,#cbd5e1 0%,#94a3b8 100%);"></div>
        @endif
        <div class="hero-card__overlay"></div>
        <div class="hero-card__content">
            <span class="hero-chip">Berita Utama</span>
            <h1>{{ $featured->judul }}</h1>
            <div class="hero-meta">
                <span>{{ $featured->author }}</span>
                <span>{{ \Illuminate\Support\Carbon::parse($featured->tanggal_terbit)->format('d M Y') }}</span>
            </div>
        </div>
    </a>
@endif

@if ($beritas->isEmpty())
    <div class="empty-state">
        Berita di SMA Cakrawala Nusantara dengan kata kunci tersebut belum ditemukan. Coba gunakan kata kunci lain.
    </div>
@else

<div class="content-grid">
    <section id="berita-terbaru">
        <div class="section-head">
            <h2>Berita Terbaru</h2>
            <div class="section-pills">
                <a href="{{ route('home', array_filter(['search' => $search])) }}" class="{{ $activeKategori === '' ? 'is-active' : '' }}">Semua</a>
                <a href="{{ route('home', array_filter(['search' => $search, 'kategori' => 'prestasi'])) }}" class="{{ $activeKategori === 'prestasi' ? 'is-active' : '' }}">Prestasi</a>
                <a href="{{ route('home', array_filter(['search' => $search, 'kategori' => 'kegiatan'])) }}" class="{{ $activeKategori === 'kegiatan' ? 'is-active' : '' }}">Kegiatan</a>
                <a href="{{ route('home', array_filter(['search' => $search, 'kategori' => 'pengumuman'])) }}" class="{{ $activeKategori === 'pengumuman' ? 'is-active' : '' }}">Pengumuman</a>
            </div>
        </div>

        @if ($newsCards->count())
            <div class="news-grid">
                @foreach ($newsCards as $berita)
                    <a href="{{ route('berita.show', $berita->id) }}" class="news-card">
                        <div class="news-card__media">
                            @if ($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="news-card__image">
                            @endif
                            <span class="card-chip">{{ $categoryLabels[$berita->kategori] ?? ucfirst($berita->kategori) }}</span>
                        </div>
                        <div class="news-card__body">
                            <div class="news-card__top">
                                <span>{{ \Illuminate\Support\Carbon::parse($berita->tanggal_terbit)->format('d M Y') }}</span>
                                <span>&bull;</span>
                                <span>Oleh {{ $berita->author }}</span>
                            </div>
                            <h3 class="news-card__title">{{ $berita->judul }}</h3>
                            <p class="news-card__excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($berita->informasi), 150) }}</p>
                            <span class="news-card__link">Baca Selengkapnya &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                Belum ada berita tambahan dari SMA Cakrawala Nusantara untuk ditampilkan. Silakan tambahkan berita baru melalui halaman admin.
            </div>
        @endif

        <div class="load-more-wrap">
            <a href="{{ route('berita.public') }}" class="load-more">Lihat Berita Lainnya</a>
        </div>
    </section>

    <aside class="sidebar-stack">
        <section id="pengumuman" class="sidebar-card">
            <h3>Pengumuman Penting</h3>
            <div class="announcement-list">
                @forelse ($announcements as $berita)
                    <div class="announcement-item">
                        <small>{{ strtoupper($categoryLabels[$berita->kategori] ?? ucfirst($berita->kategori)) }}</small>
                        <strong>{{ $berita->judul }}</strong>
                        <span>{{ \Illuminate\Support\Str::limit(strip_tags($berita->informasi), 88) }}</span>
                        <small style="margin-top:10px;">{{ \Illuminate\Support\Carbon::parse($berita->tanggal_terbit)->format('d M Y') }}</small>
                    </div>
                @empty
                    <div class="announcement-item">
                        <strong>Belum ada pengumuman</strong>
                        <span>Pengumuman terbaru akan muncul di bagian ini setelah berita diterbitkan.</span>
                    </div>
                @endforelse
            </div>
        </section>

    </aside>
</div>
@endif
@endsection
