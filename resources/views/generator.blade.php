@extends('layouts.app')

@section('title', 'Generator Activity Diagram | Adapt')

@section('content')
<div class="dashboard-grid dashboard-grid-main-only">
    <!-- Main Left Column -->
    <div class="dashboard-main">
        <div class="page-title-box">
            <span class="mode-pill pill-sage">MODE 01</span>
            <h1 class="serif-page-title">Generator</h1>
            <p class="page-subtitle">Jelaskan narasi proses bisnis atau skenario use case untuk menghasilkan draf diagram dan berkas Draw.io.</p>
        </div>

        <!-- Form Card (Styled with Soft Sage Theme) -->
        <section class="card-sage-form">
            <form
                action="{{ route('generator.generate') }}"
                method="POST"
                id="generator-form"
                data-inline-loading-form
                data-result-area="generator-result-area"
                data-orb-id="generator-inline-orb"
                data-error-id="generator-inline-error"
                data-content-id="generator-result-content"
                data-init-fn="initGeneratorView"
            >
                @csrf

                <div class="form-group-custom">
                    <div class="form-label-row">
                        <label for="narrative" class="custom-label">Narasi Proses Bisnis / Skenario Use Case</label>
                        <span class="char-hint">Min. 20 karakter</span>
                    </div>

                    <!-- Preset Samples -->
                    <div class="preset-pill-row">
                        <span class="preset-title">Contoh Cepat:</span>
                        <button type="button" class="preset-chip" onclick="loadSample(5)" style="background: #eaf4eb; border-color: #92b899; font-weight: 600;">Alur Lengkap (Fork, Join, Decision, Merge)</button>
                        <button type="button" class="preset-chip" onclick="loadSample(4)">Alur 3 Swimlane (User, Sistem, Third-Party)</button>
                        <button type="button" class="preset-chip" onclick="loadSample(1)">Percabangan Restoran (Decision)</button>
                        <button type="button" class="preset-chip" onclick="loadSample(2)">Validasi Tiket Paralel (Fork/Join)</button>
                        <button type="button" class="preset-chip" onclick="loadSample(3)">Uji Klarifikasi (Ambigu)</button>
                    </div>

                    <textarea
                        id="narrative"
                        name="narrative"
                        rows="7"
                        minlength="20"
                        maxlength="10000"
                        required
                        placeholder="Contoh: User melakukan login, lalu sistem menampilkan pesanan yang belum dibayar. User memilih pembayaran pesanan..."
                    >{{ old('narrative', $currentResult->narrative ?? '') }}</textarea>

                    <div class="field-footer">
                        <span id="char-counter" class="counter-badge">0 karakter</span>
                    </div>
                </div>

                <div class="form-btn-row">
                    <button type="submit" id="generator-submit-btn" class="pill-btn-action btn-sage" data-loading-btn data-stop-label="Stop Generating">
                        <span class="btn-stop-icon" aria-hidden="true" hidden></span>
                        <span class="btn-label">Generate Diagram</span>
                        <span class="arrow-right">→</span>
                    </button>
                    <button type="button" class="pill-btn-outline" onclick="document.getElementById('narrative').value = ''; updateCharCount();">
                        Bersihkan
                    </button>
                </div>
            </form>
        </section>

        <!-- Diagram Result Area (Inline Orb + Error + Generated Diagram) -->
        <div id="generator-result-area">
            @include('partials.ai-thinking-indicator', [
                'id' => 'generator-inline-orb',
                'title' => 'ADAPt sedang berpikir...',
                'desc' => 'Sedang menganalisis narasi dan menyusun Activity Diagram Anda.',
            ])

            <div id="generator-inline-error" class="inline-result-error" role="alert" hidden></div>

            <div id="generator-result-content">

        <!-- Result Section (If generated) -->
        @if (isset($currentResult) && $currentResult)
        @php
            $valErrors = $validation['errors'] ?? ($currentResult->validation_notes['errors'] ?? []);
            $valWarnings = $validation['warnings'] ?? ($currentResult->validation_notes['warnings'] ?? []);
            $isSuccess = $currentResult->status === 'success';
            $nodes = $currentResult->diagram_data['nodes'] ?? [];
            $partitions = $currentResult->diagram_data['partitions'] ?? [];
            $decisionCount = count(array_filter($nodes, fn ($n) => ($n['type'] ?? '') === 'decision'));
            $actionCount = count(array_filter($nodes, fn ($n) => ($n['type'] ?? '') === 'activity'));
            $execTrace = $currentResult->validation_notes['execution_trace'] ?? [];
        @endphp
        <section class="result-block">
            <div class="result-box">
                <div class="result-top-bar">
                    <div>
                        @if ($isSuccess)
                            <div class="status-chip chip-success">✓ Draf Selesai & Lolos Validasi</div>
                        @else
                            <div class="status-chip chip-error">! Status: {{ strtoupper($currentResult->status) }} — Perlu Pemeriksaan</div>
                        @endif
                        <h2 class="serif-card-title">Hasil Perancangan Activity Diagram</h2>
                    </div>

                    @if (!empty($currentResult->xml_content))
                    <div class="result-btn-wrap">
                        <a
                            href="{{ route('generator.download', $currentResult->id) }}"
                            class="pill-btn-action btn-sage"
                            onclick="return openHitlExportModal(event, this.href, {
                                filename: 'adapt_activity_diagram_{{ $currentResult->id }}.drawio',
                                partitions: {{ count($partitions) }},
                                actions: {{ $actionCount }},
                                decisions: {{ $decisionCount }},
                                valid: {{ $isSuccess ? 'true' : 'false' }}
                            });"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            <span>Unduh Berkas Draw.io (.drawio)</span>
                        </a>
                    </div>
                    @endif
                </div>

                @if (!empty($valErrors) || !empty($valWarnings))
                <div class="validation-panel">
                    @if (!empty($valErrors))
                        <div class="alert alert-error" style="margin-bottom: 12px;">
                            <span class="alert-icon">✕</span>
                            <div>
                                <strong>Kesalahan Validasi UML/XML [GUARDRAIL_L4]:</strong>
                                <ul class="error-list">
                                    @foreach ($valErrors as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    @if (!empty($valWarnings))
                        <div class="alert alert-warning" style="margin-bottom: 12px;">
                            <span class="alert-icon">!</span>
                            <div>
                                <strong>Catatan Peringatan UML ({{ count($valWarnings) }}):</strong>
                                <ul class="error-list">
                                    @foreach ($valWarnings as $warn)
                                        <li>{{ $warn }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
                @endif

                <!-- Canvas Preview with Zoom & Pan Controls -->
                <div class="canvas-preview-card">
                    <div class="canvas-toolbar">
                        <div class="canvas-title-group">
                            <span class="canvas-title">Pratinjau Visual Diagram</span>
                        </div>
                        <div class="canvas-zoom-controls">
                            <button type="button" class="btn-zoom" onclick="changeZoom(-0.15)" title="Perkecil (Zoom Out)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            </button>
                            <span class="zoom-level-badge" id="zoom-badge">65%</span>
                            <button type="button" class="btn-zoom" onclick="changeZoom(0.15)" title="Perbesar (Zoom In)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            </button>
                            <button type="button" class="btn-zoom btn-zoom-action" onclick="resetZoomToFit()" title="Sesuaikan Ukuran Optimal">
                                Fit View
                            </button>
                            <button type="button" class="btn-zoom btn-zoom-action" onclick="setExactZoom(1.0)" title="Ukuran Asli 100%">
                                100%
                            </button>
                        </div>
                    </div>

                    <div class="svg-viewport" id="svg-viewport-box">
                        <div class="svg-zoom-target" id="svg-zoom-wrapper">
                            {!! $svgPreview ?? '<p class="empty-text">Memuat visual...</p>' !!}
                        </div>
                    </div>
                </div>

                <!-- XML Accordion -->
                <details class="code-accordion">
                    <summary class="accordion-head">
                        <span>Lihat Kode XML diagrams.net (mxGraph)</span>
                        <span class="accordion-btn">Salin / Buka</span>
                    </summary>
                    <div class="accordion-content">
                        <div class="code-actions">
                            <span>Format: .drawio mxfile</span>
                            <button type="button" class="btn-copy-code" onclick="copyXml()">Salin XML</button>
                        </div>
                        <textarea id="xml-code-block" readonly rows="8">{{ $currentResult->xml_content }}</textarea>
                    </div>
                </details>

                @if (!empty($currentResult->validation_notes['rag_references']))
                <details class="code-accordion" style="margin-top: 12px;">
                    <summary class="accordion-head" id="generator-rag-references-title">
                        <span>Rujukan yang digunakan</span>
                        <span class="accordion-btn">{{ count($currentResult->validation_notes['rag_references']) }} Sumber</span>
                    </summary>
                    <div class="accordion-content">
                        <ul class="trace-list">
                            @foreach ($currentResult->validation_notes['rag_references'] as $reference)
                            <li>{{ $reference['citation'] ?? 'Sumber tidak diketahui' }}</li>
                            @endforeach
                        </ul>
                    </div>
                </details>
                @endif
            </div>
        </section>

        <!-- Human-in-the-Loop Export Confirmation Modal -->
        <div id="hitl-export-modal" class="hitl-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="hitl-modal-title" hidden>
            <div class="hitl-modal">
                <h3 id="hitl-modal-title" class="serif-card-title">Konfirmasi Ekspor &amp; Persetujuan Diagram</h3>
                <p class="hitl-modal-desc">Pastikan Anda telah meninjau pratinjau visual dan urutan alur proses sebelum mengunduh berkas.</p>
                <ul class="hitl-summary-list">
                    <li><strong>Nama Berkas:</strong> <span id="hitl-filename">-</span></li>
                    <li><strong>Jumlah Swimlane:</strong> <span id="hitl-partitions">0</span></li>
                    <li><strong>Jumlah Action Node:</strong> <span id="hitl-actions">0</span></li>
                    <li><strong>Jumlah Decision Node:</strong> <span id="hitl-decisions">0</span></li>
                    <li><strong>Status Validasi UML:</strong> <span id="hitl-valid">-</span></li>
                </ul>
                <div class="alert alert-warning" style="margin: 14px 0;">
                    <span class="alert-icon">!</span>
                    <div>Validasi struktural ADAPt tidak menjamin seluruh logika domain tugas Anda sudah benar. Tanggung jawab persetujuan akhir berada pada pengguna.</div>
                </div>
                <div class="hitl-modal-actions">
                    <button type="button" class="pill-btn-outline" onclick="closeHitlExportModal()">Batal &amp; Periksa Ulang</button>
                    <a id="hitl-confirm-link" href="#" class="pill-btn-action btn-sage" onclick="closeHitlExportModal()">Setujui &amp; Unduh (.drawio)</a>
                </div>
            </div>
        </div>
        @endif
            </div>
        </div>
    </div>

</div>

<script>
function loadSample(type) {
    const textarea = document.getElementById('narrative');
    if (type === 5) {
        textarea.value = "Pelanggan memasukkan pesanan barang. Sistem memverifikasi stok barang di gudang. Jika stok tersedia, sistem mengonfirmasi ketersediaan barang. Jika stok kosong, sistem menawarkan opsi pre-order. Kedua alur keputusan menyatu kembali untuk meminta pembayaran pelanggan. Pelanggan melakukan pembayaran tagihan. Secara bersamaan, Sistem mencetak resi pembayaran dan Petugas Gudang mengemas barang pesanan. Setelah kedua proses paralel tersebut selesai, Kurir mengirimkan paket pesanan ke alamat tujuan hingga alur selesai.";
    } else if (type === 4) {
        textarea.value = "User melakukan login, lalu sistem menampilkan pesanan yang belum dibayar. User memilih pembayaran pesanan. Jika user membatalkan, alur pembayaran selesai dibatalkan. Jika user mengonfirmasi pembayaran, user memasukkan kata sandi. Sistem memverifikasi kebenaran sandi. Jika sandi salah, sistem menampilkan pesan error dan user diminta memasukkan sandi kembali. Jika sandi benar, pihak third-party payment memproses pembayaran berhasil, kemudian sistem menerbitkan informasi tagihan dan alur selesai.";
    } else if (type === 1) {
        textarea.value = "Pelanggan memilih menu dan melakukan pembayaran. Sistem memeriksa hasil pembayaran. Pembayaran hanya memiliki dua kemungkinan hasil, yaitu berhasil atau gagal. Jika pembayaran berhasil, sistem meneruskan pesanan kepada koki untuk dimasak. Jika pembayaran gagal, sistem membatalkan pesanan.";
    } else if (type === 2) {
        textarea.value = "Petugas memvalidasi tiket masuk. Setelah tiket dinyatakan valid, sistem secara bersamaan mencatat waktu kedatangan pengunjung dan memperbarui log kunjungan. Setelah kedua proses tersebut selesai, sistem mempersilakan pengunjung masuk.";
    } else if (type === 3) {
        textarea.value = "Proses dijalankan untuk data tersebut apabila kondisi terpenuhi sesuai kebutuhan tanpa keterangan pelaku dan cabang gagal.";
    }
    updateCharCount();
}

function updateCharCount() {
    const el = document.getElementById('narrative');
    const counter = document.getElementById('char-counter');
    if (el && counter) {
        counter.textContent = el.value.length + " karakter";
    }
}

function copyXml() {
    const text = document.getElementById('xml-code-block');
    if (text) {
        text.select();
        navigator.clipboard.writeText(text.value).then(() => {
            alert('Kode XML Draw.io berhasil disalin ke clipboard!');
        });
    }
}

function openHitlExportModal(event, url, meta) {
    const modal = document.getElementById('hitl-export-modal');
    if (!modal) return true;
    event.preventDefault();
    document.getElementById('hitl-filename').textContent = meta.filename || '-';
    document.getElementById('hitl-partitions').textContent = meta.partitions ?? 0;
    document.getElementById('hitl-actions').textContent = meta.actions ?? 0;
    document.getElementById('hitl-decisions').textContent = meta.decisions ?? 0;
    document.getElementById('hitl-valid').textContent = meta.valid ? 'Lolos Validasi UML & XML' : 'Ada Catatan / Kesalahan Validasi';
    document.getElementById('hitl-confirm-link').setAttribute('href', url);
    modal.hidden = false;
    return false;
}

function closeHitlExportModal() {
    const modal = document.getElementById('hitl-export-modal');
    if (modal) modal.hidden = true;
}

// Diagram Zoom & Pan Engine
let currentScale = 0.65;
const minScale = 0.25;
const maxScale = 2.2;

function renderZoom() {
    const target = document.getElementById('svg-zoom-wrapper');
    const badge = document.getElementById('zoom-badge');
    if (target) {
        target.style.transform = `scale(${currentScale})`;
    }
    if (badge) {
        badge.textContent = `${Math.round(currentScale * 100)}%`;
    }
}

function changeZoom(delta) {
    currentScale = Math.min(maxScale, Math.max(minScale, parseFloat((currentScale + delta).toFixed(2))));
    renderZoom();
}

function setExactZoom(val) {
    currentScale = val;
    renderZoom();
}

function resetZoomToFit() {
    const vp = document.getElementById('svg-viewport-box');
    const target = document.getElementById('svg-zoom-wrapper');
    const svg = target ? target.querySelector('svg') : null;
    if (vp && svg) {
        const vpW = Math.max(280, vp.clientWidth - 48);
        const svgW = svg.viewBox?.baseVal?.width || parseFloat(svg.getAttribute('width')) || 780;
        const fitScale = parseFloat((vpW / svgW).toFixed(2));
        currentScale = Math.max(0.4, Math.min(0.85, fitScale));
    } else {
        currentScale = 0.65;
    }
    renderZoom();
    if (vp) {
        vp.scrollTop = 0;
        vp.scrollLeft = 0;
    }
}

function initGeneratorView() {
    const el = document.getElementById('narrative');
    if (el) {
        el.removeEventListener('input', updateCharCount);
        el.addEventListener('input', updateCharCount);
        updateCharCount();
    }

    const vp = document.getElementById('svg-viewport-box');
    if (vp) {
        resetZoomToFit();

        // Ctrl + Mouse Wheel Zoom
        vp.addEventListener('wheel', function(e) {
            if (e.ctrlKey) {
                e.preventDefault();
                changeZoom(e.deltaY < 0 ? 0.08 : -0.08);
            }
        }, { passive: false });

        // Drag to pan
        let isDown = false;
        let startX, startY, scrollLeft, scrollTop;

        vp.addEventListener('mousedown', function(e) {
            isDown = true;
            startX = e.pageX - vp.offsetLeft;
            startY = e.pageY - vp.offsetTop;
            scrollLeft = vp.scrollLeft;
            scrollTop = vp.scrollTop;
        });

        vp.addEventListener('mouseleave', function() {
            isDown = false;
        });

        vp.addEventListener('mouseup', function() {
            isDown = false;
        });

        vp.addEventListener('mousemove', function(e) {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - vp.offsetLeft;
            const y = e.pageY - vp.offsetTop;
            vp.scrollLeft = scrollLeft - (x - startX) * 1.3;
            vp.scrollTop = scrollTop - (y - startY) * 1.3;
        });
    }
}

window.initGeneratorView = initGeneratorView;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGeneratorView);
} else {
    initGeneratorView();
}
</script>
@endsection
