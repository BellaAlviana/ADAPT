@extends('layouts.app')

@section('title', 'Logic Auditor | Adapt')

@section('content')
<div class="dashboard-grid dashboard-grid-main-only">
    <!-- Main Left Column -->
    <div class="dashboard-main">
        <div class="page-title-box">
            <span class="mode-pill pill-terracotta">MODE 02</span>
            <h1 class="serif-page-title">Logic Auditor</h1>
            <p class="page-subtitle">Unggah gambar Activity Diagram dan masukkan narasi proses acuan untuk mengaudit kesesuaian logika dan notasi baku UML.</p>
        </div>

        <!-- Form Card (Styled with Soft Terracotta Theme) -->
        <section class="card-terracotta-form">
            <form
                action="{{ route('auditor.audit') }}"
                method="POST"
                enctype="multipart/form-data"
                id="auditor-form"
                data-inline-loading-form
                data-result-area="auditor-result-area"
                data-orb-id="auditor-inline-orb"
                data-error-id="auditor-inline-error"
                data-content-id="auditor-result-content"
                data-init-fn="initAuditorView"
            >
                @csrf

                <div class="auditor-input-grid">
                    <!-- Channel 1: Visual Image -->
                    <div class="form-group-custom">
                        <div class="form-label-row">
                            <label for="diagram" class="custom-label">
                                Gambar Activity Diagram
                            </label>
                        </div>

                        <div class="file-dropzone">
                            <input
                                type="file"
                                id="diagram"
                                name="diagram"
                                accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp"
                                required
                                onchange="previewUploadImage(event)"
                            >
                            <div class="dropzone-content">
                                <div class="dropzone-icon">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <polyline points="21 15 16 10 5 21"></polyline>
                                    </svg>
                                </div>
                                <span id="file-chosen-text" class="dropzone-text">Pilih atau seret berkas gambar (PNG, JPG, WEBP maks. 5 MB)</span>
                            </div>
                        </div>

                        <div id="image-thumb-preview" class="thumb-preview-box" style="display: none;">
                            <img id="thumb-img" src="" alt="Pratinjau Diagram">
                        </div>
                    </div>

                    <!-- Channel 2: Textual Narrative -->
                    <div class="form-group-custom">
                        <div class="form-label-row">
                            <label for="narrative" class="custom-label">
                                Narasi Proses 
                            </label>
                            <span class="char-hint">Min. 15 karakter</span>
                        </div>

                        <div class="preset-pill-row">
                            <span class="preset-title">Contoh Narasi:</span>
                            <button type="button" class="preset-chip" onclick="loadAuditSample(1)">Alur Pembayaran</button>
                            <button type="button" class="preset-chip" onclick="loadAuditSample(2)">Alur Tiket Masuk</button>
                        </div>

                        <textarea
                            id="narrative"
                            name="narrative"
                            rows="5"
                            minlength="15"
                            maxlength="10000"
                            required
                            placeholder="Jelaskan proses bisnis atau skenario yang seharusnya digambarkan oleh diagram tersebut..."
                        >{{ old('narrative', $currentAudit->narrative ?? '') }}</textarea>
                        <small class="hint-kbbi">Narasi ini digunakan untuk memverifikasi kebenaran alur dan percabangan pada gambar diagram.</small>
                    </div>
                </div>

                <div class="form-btn-row">
                    <button type="submit" id="auditor-submit-btn" class="pill-btn-action btn-terracotta" data-loading-btn data-stop-label="Stop Analisis">
                        <span class="btn-stop-icon" aria-hidden="true" hidden></span>
                        <span class="btn-label">Mulai Analisis</span>
                        <span class="arrow-right">→</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Audit Result Area (Inline Orb + Error + Audit Results) -->
        <div id="auditor-result-area">
            @include('partials.ai-thinking-indicator', [
                'id' => 'auditor-inline-orb',
                'title' => 'ADAPt sedang berpikir...',
                'desc' => 'Sedang menganalisis diagram dan menyusun hasil pemeriksaan Anda.',
            ])

            <div id="auditor-inline-error" class="inline-result-error" role="alert" hidden></div>

            <div id="auditor-result-content">

        <!-- Audit Results Section -->
        @if (isset($currentAudit) && $currentAudit)
        <section class="result-block">
            <div class="result-box">
                <div class="result-top-bar">
                    <div>
                        <div class="status-chip chip-success">✓ Pemeriksaan Selesai</div>
                        <h2 class="serif-card-title">Laporan Hasil Pemeriksaan Diagram</h2>
                    </div>

                    @if (!empty($currentAudit->revised_xml_content))
                    @php
                        $revNodes = $currentAudit->revised_diagram_data['nodes'] ?? [];
                        $revParts = $currentAudit->revised_diagram_data['partitions'] ?? [];
                        $revActions = count(array_filter($revNodes, fn ($n) => ($n['type'] ?? '') === 'activity'));
                        $revDecisions = count(array_filter($revNodes, fn ($n) => ($n['type'] ?? '') === 'decision'));
                    @endphp
                    <div class="result-btn-wrap">
                        <a
                            href="{{ route('auditor.download', $currentAudit->id) }}"
                            class="pill-btn-action btn-terracotta"
                            onclick="return openAuditHitlModal(event, this.href, {
                                filename: 'adapt_audited_revisi_{{ $currentAudit->id }}.drawio',
                                partitions: {{ count($revParts) }},
                                actions: {{ $revActions }},
                                decisions: {{ $revDecisions }},
                                findings: {{ count($currentAudit->findings ?? []) }}
                            });"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            <span>Unduh XML</span>
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Findings List Cards -->
                <div class="findings-wrapper">
                    <div class="findings-top">
                        <h3 class="serif-sub-title">Daftar Rekomendasi & Sitasi Aturan</h3>
                        <span class="count-badge">{{ count($currentAudit->findings ?? []) }} Temuan</span>
                    </div>

                    @if (!empty($currentAudit->findings))
                        <div class="findings-stack">
                            @foreach ($currentAudit->findings as $idx => $f)
                            <div class="finding-card-item">
                                <div class="finding-card-header">
                                    <span class="badge-num">#{{ $idx + 1 }}</span>
                                    <span class="badge-category">{{ strtoupper(str_replace('_', ' ', $f['category'] ?? 'UML RULE')) }}</span>
                                    <span class="badge-target">{{ $f['location'] ?? 'Diagram' }}</span>
                                </div>

                                <div class="finding-card-body">
                                    <div class="finding-desc-row">
                                        <span class="desc-label">Temuan / Bukti:</span>
                                        <p class="desc-text">{{ $f['evidence'] }}</p>
                                    </div>

                                    @if (!empty($f['rule_citation']))
                                    <div class="citation-callout">
                                        <div class="citation-header">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                            <span>Rujukan Resmi:</span>
                                        </div>
                                        <p class="citation-content">{{ $f['rule_citation'] }}</p>
                                    </div>
                                    @endif

                                    <div class="recommendation-callout">
                                        <span class="rec-title">Saran Perbaikan:</span>
                                        <p class="rec-content">{{ $f['recommendation'] }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state-box">
                            <p>Diagram telah memenuhi kaidah logika proses dan standar UML yang diperiksa.</p>
                        </div>
                    @endif
                </div>

                <!-- Revised Visual Diagram Preview with Zoom Controls -->
                @if (isset($revisedSvg) && $revisedSvg)
                <div class="canvas-preview-card" style="margin-top: 28px;">
                    <div class="canvas-toolbar">
                        <div class="canvas-title-group">
                            <span class="canvas-title">Visualisasi Diagram</span>
                        </div>
                        <div class="canvas-zoom-controls">
                            <button type="button" class="btn-zoom" onclick="changeAuditZoom(-0.15)" title="Perkecil (Zoom Out)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            </button>
                            <span class="zoom-level-badge" id="audit-zoom-badge">65%</span>
                            <button type="button" class="btn-zoom" onclick="changeAuditZoom(0.15)" title="Perbesar (Zoom In)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            </button>
                            <button type="button" class="btn-zoom btn-zoom-action" onclick="resetAuditZoom()" title="Sesuaikan Ukuran Optimal">
                                Fit View
                            </button>
                            <button type="button" class="btn-zoom btn-zoom-action" onclick="setExactAuditZoom(1.0)" title="Ukuran Asli 100%">
                                100%
                            </button>
                        </div>
                    </div>

                    <div class="svg-viewport" id="audit-svg-viewport">
                        <div class="svg-zoom-target" id="audit-svg-zoom-wrapper">
                            {!! $revisedSvg !!}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </section>

        <!-- Human-in-the-Loop Export Confirmation Modal -->
        <div id="audit-hitl-modal" class="hitl-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="audit-hitl-title" hidden>
            <div class="hitl-modal">
                <h3 id="audit-hitl-title" class="serif-card-title">Konfirmasi Ekspor Diagram Revisi Audit</h3>
                <p class="hitl-modal-desc">Temuan audit dan diagram revisi merupakan rekomendasi bantu AI. Pastikan Anda telah memverifikasi temuan terhadap narasi proses Anda.</p>
                <ul class="hitl-summary-list">
                    <li><strong>Nama Berkas:</strong> <span id="audit-hitl-filename">-</span></li>
                    <li><strong>Jumlah Temuan Audit:</strong> <span id="audit-hitl-findings">0</span></li>
                    <li><strong>Jumlah Swimlane:</strong> <span id="audit-hitl-partitions">0</span></li>
                    <li><strong>Jumlah Action / Decision Node:</strong> <span id="audit-hitl-nodes">0</span></li>
                </ul>
                <div class="alert alert-warning" style="margin: 14px 0;">
                    <span class="alert-icon">!</span>
                    <div>Hasil audit dan revisi ADAPt bukan keputusan penilaian final. Pengguna tetap bertanggung jawab meninjau kesesuaiannya.</div>
                </div>
                <div class="hitl-modal-actions">
                    <button type="button" class="pill-btn-outline" onclick="closeAuditHitlModal()">Batal &amp; Tinjau Ulang</button>
                    <a id="audit-hitl-confirm-link" href="#" class="pill-btn-action btn-terracotta" onclick="closeAuditHitlModal()">Setujui &amp; Unduh XML</a>
                </div>
            </div>
        </div>
        @endif
            </div>
        </div>
    </div>

</div>

<script>
function loadAuditSample(type) {
    const textarea = document.getElementById('narrative');
    if (type === 1) {
        textarea.value = "Pelanggan memilih menu dan melakukan pembayaran. Sistem memeriksa status pembayaran. Jika berhasil, pesanan diteruskan ke dapur. Jika gagal, pesanan dibatalkan.";
    } else if (type === 2) {
        textarea.value = "Petugas memvalidasi tiket masuk. Setelah tiket dinyatakan valid, sistem secara bersamaan mencatat waktu kedatangan pengunjung dan memperbarui log kunjungan. Setelah kedua proses selesai, pengunjung dipersilakan masuk.";
    }
}

function openAuditHitlModal(event, url, meta) {
    const modal = document.getElementById('audit-hitl-modal');
    if (!modal) return true;
    event.preventDefault();
    document.getElementById('audit-hitl-filename').textContent = meta.filename || '-';
    document.getElementById('audit-hitl-findings').textContent = meta.findings ?? 0;
    document.getElementById('audit-hitl-partitions').textContent = meta.partitions ?? 0;
    document.getElementById('audit-hitl-nodes').textContent = `${meta.actions ?? 0} aksi / ${meta.decisions ?? 0} decision`;
    document.getElementById('audit-hitl-confirm-link').setAttribute('href', url);
    modal.hidden = false;
    return false;
}

function closeAuditHitlModal() {
    const modal = document.getElementById('audit-hitl-modal');
    if (modal) modal.hidden = true;
}

function previewUploadImage(event) {
    const input = event.target;
    const label = document.getElementById('file-chosen-text');
    const container = document.getElementById('image-thumb-preview');
    const img = document.getElementById('thumb-img');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        label.textContent = file.name + " (" + (file.size / 1024).toFixed(1) + " KB)";

        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            container.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// Auditor Diagram Zoom & Pan Engine
let currentAuditScale = 0.65;
const minAuditScale = 0.25;
const maxAuditScale = 2.2;

function renderAuditZoom() {
    const target = document.getElementById('audit-svg-zoom-wrapper');
    const badge = document.getElementById('audit-zoom-badge');
    if (target) {
        target.style.transform = `scale(${currentAuditScale})`;
    }
    if (badge) {
        badge.textContent = `${Math.round(currentAuditScale * 100)}%`;
    }
}

function changeAuditZoom(delta) {
    currentAuditScale = Math.min(maxAuditScale, Math.max(minAuditScale, parseFloat((currentAuditScale + delta).toFixed(2))));
    renderAuditZoom();
}

function setExactAuditZoom(val) {
    currentAuditScale = val;
    renderAuditZoom();
}

function resetAuditZoom() {
    const vp = document.getElementById('audit-svg-viewport');
    const target = document.getElementById('audit-svg-zoom-wrapper');
    const svg = target ? target.querySelector('svg') : null;
    if (vp && svg) {
        const vpW = Math.max(280, vp.clientWidth - 48);
        const svgW = svg.viewBox?.baseVal?.width || parseFloat(svg.getAttribute('width')) || 780;
        const fitScale = parseFloat((vpW / svgW).toFixed(2));
        currentAuditScale = Math.max(0.4, Math.min(0.85, fitScale));
    } else {
        currentAuditScale = 0.65;
    }
    renderAuditZoom();
    if (vp) {
        vp.scrollTop = 0;
        vp.scrollLeft = 0;
    }
}

function initAuditorView() {
    const vp = document.getElementById('audit-svg-viewport');
    if (vp) {
        resetAuditZoom();

        // Ctrl + Wheel Zoom
        vp.addEventListener('wheel', function(e) {
            if (e.ctrlKey) {
                e.preventDefault();
                changeAuditZoom(e.deltaY < 0 ? 0.08 : -0.08);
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

window.initAuditorView = initAuditorView;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAuditorView);
} else {
    initAuditorView();
}
</script>
@endsection
