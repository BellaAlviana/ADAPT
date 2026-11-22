@extends('layouts.app')

@section('title', 'Beranda | Adapt - Activity Diagram Analysis Processing Tools')

@section('content')
<div class="dashboard-grid">
    <div class="dashboard-main">
        <section class="hero-banner">
            <div class="hero-content">
                <span class="hero-intro">Selamat datang di Adapt</span>
                <h1 class="hero-title">Rancang alur dengan lebih jelas.</h1>
                <p class="hero-subtitle">Activity Diagram Analysis Processing Tools</p>
                <p class="hero-desc">Ubah narasi proses menjadi Activity Diagram, atau periksa diagram yang sudah Anda miliki dengan acuan UML.</p>
                <div class="hero-actions">
                    <a href="{{ route('generator.index') }}" class="pill-btn-action btn-sage">
                        <span>Buat Diagram</span><span class="arrow-right" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('auditor.index') }}" class="hero-secondary-link">Periksa Diagram</a>
                </div>
            </div>

            <div class="hero-illustration" aria-hidden="true">
                <div class="diagram-preview">
                    <span class="diagram-node diagram-start"></span>
                    <span class="diagram-connector"></span>
                    <span class="diagram-node diagram-task"></span>
                    <span class="diagram-connector"></span>
                    <span class="diagram-node diagram-decision"></span>
                    <span class="diagram-connector"></span>
                    <span class="diagram-node diagram-task diagram-task-short"></span>
                </div>
                <span class="illustration-dot dot-one"></span>
                <span class="illustration-dot dot-two"></span>
            </div>
        </section>

        <section class="mode-section">
            <div class="section-title-wrap">
                <div>
                    <h2 class="serif-heading">Pilih Mode</h2>
                    <p class="section-sub">Gunakan alat yang sesuai dengan kebutuhan Anda.</p>
                </div>
            </div>

            <div class="mode-cards-grid">
                <article class="mode-card card-sage">
                    <div class="card-top-icon icon-sage" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <path d="m9 15 2 2 4-4"></path>
                        </svg>
                    </div>
                    <span class="mode-number">01 / GENERATOR</span>
                    <h3 class="card-title">Buat Activity Diagram</h3>
                    <p class="card-desc">Susun draf diagram, swimlane, dan berkas Draw.io dari narasi proses bisnis Anda.</p>
                    <a href="{{ route('generator.index') }}" class="pill-btn-action btn-sage">
                        <span>Mulai Generator</span><span class="arrow-right" aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="mode-card card-terracotta">
                    <div class="card-top-icon icon-terracotta" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <circle cx="11.5" cy="14.5" r="2.5"></circle>
                            <path d="m13.3 16.3 2.2 2.2"></path>
                        </svg>
                    </div>
                    <span class="mode-number">02 / AUDITOR</span>
                    <h3 class="card-title">Periksa Diagram</h3>
                    <p class="card-desc">Audit kesesuaian alur dan notasi UML dari gambar diagram beserta narasi acuannya.</p>
                    <a href="{{ route('auditor.index') }}" class="pill-btn-action btn-terracotta">
                        <span>Mulai Auditor</span><span class="arrow-right" aria-hidden="true">→</span>
                    </a>
                </article>
            </div>
        </section>
    </div>

    <aside class="dashboard-sidebar">
        <div class="about-card">
            <span class="section-eyebrow">TENTANG ADAPT</span>
            <div class="about-header">
                <div class="about-icon-wrap" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19V5"></path><path d="M4 5h16l-4 5 4 5H4"></path>
                    </svg>
                </div>
                <h2 class="about-title">Analisis yang terarah</h2>
            </div>
            <p class="about-desc">Adapt mendampingi proses perancangan dan pemeriksaan Activity Diagram berdasarkan narasi, standar UML, dan referensi yang dapat ditelusuri.</p>

            <div class="feature-bullets">
                <div class="bullet-item">
                    <div class="bullet-icon-box" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
                    </div>
                    <div class="bullet-text"><span class="bullet-title">Mengacu pada UML 2.5.1</span><span class="bullet-sub">Notasi dan alur diperiksa dengan acuan standar.</span></div>
                </div>
                <div class="bullet-item">
                    <div class="bullet-icon-box" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path><path d="M8 13h8M8 17h8"></path></svg>
                    </div>
                    <div class="bullet-text"><span class="bullet-title">Hasil mudah ditinjau</span><span class="bullet-sub">Buka kembali diagram dan laporan dari riwayat.</span></div>
                </div>
    </aside>
</div>
@endsection
