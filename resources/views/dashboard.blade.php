@extends('layouts.app')

@section('title', 'Beranda — SIANGGAR Kabupaten Sragen')
@section('breadcrumb')
    <span>Beranda</span>
@endsection
@section('page_title', 'Beranda')
@section('page_subtitle', 'Portal Sistem Informasi Kebutuhan Anggaran Kab. Sragen')

@push('styles')
<style>
    .sipd-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .sipd-card {
        border-radius: 18px;
        padding: 18px 18px 16px;
        background: #ffffff;
        position: relative;
        overflow: hidden;
        border: 1.5px solid #dbeafe;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        min-width: 0;
    }
    .sipd-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 130px;
        height: 110px;
        background-image: radial-gradient(currentColor 1px, transparent 1px);
        background-size: 8px 8px;
        opacity: 0.12;
        pointer-events: none;
    }
    .sipd-card.c-blue { border-color: #bfdbfe; color: #1d4ed8; background: linear-gradient(180deg, #f8fbff 0%, #ffffff 55%); }
    .sipd-card.c-cyan { border-color: #bae6fd; color: #0284c7; background: linear-gradient(180deg, #f3fbff 0%, #ffffff 55%); }
    .sipd-card.c-indigo { border-color: #ddd6fe; color: #4f46e5; background: linear-gradient(180deg, #f7f5ff 0%, #ffffff 55%); }
    .sipd-card.c-teal { border-color: #99f6e4; color: #0d9488; background: linear-gradient(180deg, #f2fdfa 0%, #ffffff 55%); }

    .sc-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 14px;
    }
    .sc-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }
    .c-blue .sc-icon { background: #1d4ed8; }
    .c-cyan .sc-icon { background: #0284c7; }
    .c-indigo .sc-icon { background: #4f46e5; }
    .c-teal .sc-icon { background: #0f766e; }

    .sc-badge {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 0.73rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .sc-label {
        font-size: 0.77rem;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .sc-amount {
        font-size: 1.22rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        letter-spacing: -0.01em;
        word-break: break-word;
    }
    .sc-bar {
        height: 7px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .sc-bar-fill { height: 100%; border-radius: 999px; }
    .c-blue .sc-bar-fill { background: linear-gradient(90deg, #1d4ed8, #60a5fa); }
    .c-cyan .sc-bar-fill { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .c-indigo .sc-bar-fill { background: linear-gradient(90deg, #4f46e5, #818cf8); }
    .c-teal .sc-bar-fill { background: linear-gradient(90deg, #0f766e, #2dd4bf); }

    .sc-meta-row {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.73rem;
        color: #64748b;
        margin-top: 4px;
    }
    .sc-meta-row strong { color: #0f172a; font-weight: 700; text-align: right; }

    .dash-bottom {
        display: grid;
        grid-template-columns: 2.15fr 1fr;
        gap: 18px;
        align-items: start;
    }
    .catalog-card {
        background: #ffffff;
        border: 1.5px solid #e0e7ff;
        border-radius: 20px;
        padding: 22px 24px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
        min-width: 0;
    }
    .catalog-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .catalog-header h2 {
        margin: 0;
        font-size: 1.04rem;
        font-weight: 800;
        color: #0f172a;
    }
    .catalog-header span {
        font-size: 0.78rem;
        color: #175cd3;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        padding: 3px 11px;
        border-radius: 999px;
        font-weight: 700;
    }

    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
        gap: 16px;
    }
    .mod-item {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.15s, box-shadow 0.15s;
        min-width: 0;
    }
    .mod-item:hover {
        border-color: #93c5fd;
        box-shadow: 0 6px 18px rgba(23, 92, 211, 0.06);
    }
    .mod-item.placeholder {
        background: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        box-shadow: none;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 190px;
        padding: 28px 20px;
    }
    .dev-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #475569;
        background: #e2e8f0;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }
    .dev-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #64748b;
    }
    .mod-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }
    .mod-code {
        font-size: 0.7rem;
        font-weight: 800;
        color: #175cd3;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .mod-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #15803d;
        background: #dcfce7;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .mod-title {
        margin: 0 0 6px;
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
    }
    .mod-desc {
        margin: 0 0 14px;
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.55;
    }
    .mod-foot {
        border-top: 1px solid #f1f5f9;
        padding-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .mod-metric {
        font-size: 0.76rem;
        color: #475569;
    }
    .mod-metric strong {
        display: block;
        color: #0f172a;
        font-size: 0.82rem;
    }

    .side-stack {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .info-grad-card {
        border-radius: 20px;
        padding: 20px 22px;
        background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 52%, #c7d2fe 100%);
        border: 1px solid #bfdbfe;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.08);
        color: #0f172a;
        min-width: 0;
    }
    .ig-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .ig-title {
        font-size: 0.77rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #1e293b;
    }
    .ig-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255, 255, 255, 0.88);
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #0f172a;
    }
    .dot-green { width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block; }
    .ig-sub { font-size: 0.75rem; color: #475569; font-weight: 600; }
    .ig-big { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 2px 0 16px; }
    .ig-foot {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 0.74rem;
        color: #334155;
        border-top: 1px solid rgba(255, 255, 255, 0.5);
        padding-top: 10px;
    }
    .ig-foot strong { display: block; color: #0f172a; font-weight: 700; }

    @media (max-width: 1180px) {
        .sipd-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .dash-bottom { grid-template-columns: 1fr; }
        .side-stack { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .sipd-cards { grid-template-columns: 1fr; gap: 12px; }
        .side-stack { grid-template-columns: 1fr; gap: 12px; }
        .catalog-card { padding: 16px; border-radius: 16px; }
        .sipd-card, .info-grad-card { padding: 16px; border-radius: 16px; }
        .sc-amount { font-size: 1.12rem; }
        .ig-big { font-size: 1.32rem; }
        .mod-foot .mod-actions { width: 100%; display: flex; gap: 8px; }
        .mod-foot .mod-actions .btn { flex: 1; justify-content: center; }
    }
</style>
@endpush

@section('content')
    <div class="sipd-cards">
        <div class="sipd-card c-blue">
            <div class="sc-top">
                <span class="sc-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <span class="sc-badge">Aktif</span>
            </div>
            <div class="sc-label">Tahun Anggaran Berjalan</div>
            <div class="sc-amount">TA {{ $data['tahun'] }}</div>
            <div class="sc-bar"><div class="sc-bar-fill" style="width: 100%;"></div></div>
            <div class="sc-meta-row"><span>Wilayah</span><strong>Kabupaten Sragen</strong></div>
            <div class="sc-meta-row"><span>Pengelola</span><span>BPKPD</span></div>
        </div>

        <div class="sipd-card c-cyan">
            <div class="sc-top">
                <span class="sc-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                </span>
                <span class="sc-badge">Terintegrasi</span>
            </div>
            <div class="sc-label">Modul Aplikasi Tersedia</div>
            <div class="sc-amount">{{ $totalModules }} Modul Aktif</div>
            <div class="sc-bar"><div class="sc-bar-fill" style="width: 100%;"></div></div>
            <div class="sc-meta-row"><span>Format Masukan</span><strong>Excel (.xlsx / .xls)</strong></div>
            <div class="sc-meta-row"><span>Format Keluaran</span><span>Excel &amp; PDF</span></div>
        </div>

        <div class="sipd-card c-indigo">
            <div class="sc-top">
                <span class="sc-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                </span>
                <span class="sc-badge">Sesi Aktif</span>
            </div>
            <div class="sc-label">Perangkat Daerah Terproses</div>
            <div class="sc-amount">{{ $data['total_opd'] }} Perangkat Daerah</div>
            <div class="sc-bar"><div class="sc-bar-fill" style="width: {{ $data['total_opd'] > 0 ? 100 : 12 }}%;"></div></div>
            <div class="sc-meta-row"><span>Sub Kegiatan</span><strong>{{ $data['total_sub_kegiatan'] }} Sub Kegiatan</strong></div>
            <div class="sc-meta-row"><span>Baris Rincian</span><span>{{ $data['total_items'] }} Baris</span></div>
        </div>

        <div class="sipd-card c-teal">
            <div class="sc-top">
                <span class="sc-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <span class="sc-badge">{{ strtoupper(auth()->user()->role) }}</span>
            </div>
            <div class="sc-label">Pengguna Terdaftar</div>
            <div class="sc-amount">{{ $totalUsers }} Pengguna</div>
            <div class="sc-bar"><div class="sc-bar-fill" style="width: 100%;"></div></div>
            <div class="sc-meta-row"><span>Administrator</span><strong>{{ $adminCount }} Akun</strong></div>
            <div class="sc-meta-row"><span>Operator</span><span>{{ $operatorCount }} Akun</span></div>
        </div>
    </div>

    <div class="dash-bottom">
        <div class="catalog-card">
            <div class="catalog-header">
                <h2>Direktori Modul Kebutuhan Anggaran</h2>
                <span>Pilih Modul</span>
            </div>

            <div class="module-grid">
                @foreach ($modules as $mod)
                    <div class="mod-item">
                        <div>
                            <div class="mod-top">
                                <span class="mod-code">{{ $mod['code'] }}</span>
                                <span class="mod-status"><span class="dot-green"></span> {{ $mod['status'] }}</span>
                            </div>
                            <h3 class="mod-title">{{ $mod['name'] }}</h3>
                            <p class="mod-desc">{{ $mod['desc'] }}</p>
                        </div>
                        <div class="mod-foot">
                            <div class="mod-metric">
                                {{ $mod['metric_label'] }}
                                <strong>{{ $mod['metric_value'] }}</strong>
                            </div>
                            <div class="mod-actions" style="display: flex; gap: 6px;">
                                <a href="{{ $mod['template_route'] }}" class="btn btn-outline btn-sm">Template</a>
                                <a href="{{ $mod['route'] }}" class="btn btn-primary btn-sm">Buka Modul &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mod-item placeholder">
                    <span class="dev-badge"><span class="dev-dot"></span> On Developing</span>
                    <h3 class="mod-title" style="color: #475569; margin-bottom: 0;">Next Modul</h3>
                </div>
            </div>
        </div>

        <div class="side-stack">
            <div class="info-grad-card">
                <div class="ig-top">
                    <span class="ig-title">Tahapan Anggaran</span>
                    <span class="ig-pill"><span class="dot-green"></span> Sedang Berjalan</span>
                </div>
                <div class="ig-sub">Siklus Dokumen</div>
                <div class="ig-big">Penjabaran APBD</div>
                <div class="ig-foot">
                    <div>Tahun Anggaran<strong>{{ $data['tahun'] }}</strong></div>
                    <div style="text-align: right;">Instansi<strong>BPKPD Kab. Sragen</strong></div>
                </div>
            </div>

            <div class="info-grad-card">
                <div class="ig-top">
                    <span class="ig-title">Alur Kerja Sistem</span>
                    <span class="ig-pill">Panduan Singkat</span>
                </div>
                <div class="ig-sub">Standar Operasional</div>
                <div class="ig-big">3 Langkah</div>
                <div class="ig-foot">
                    <div>1. Pilih Modul &amp; Unggah<strong>File MASTER / RKA</strong></div>
                    <div style="text-align: right;">2. Pratinjau &amp; Unduh<strong>Excel / PDF Resmi</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection
