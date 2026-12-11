@extends('layouts.app')

@section('title', 'Modul Penjabaran IX — SIANGGAR')
@section('breadcrumb')
    <span>Modul Penjabaran IX</span>
    @if ($activeTab === 'template')
        <span>&rsaquo;</span>
        <span>Template Lampiran</span>
    @endif
@endsection
@section('page_title', 'Modul Penjabaran IX')
@section('page_subtitle', 'Pengolahan otomatis lampiran rekening 5.1.02.01.001.00039 & 5.1.02.01.001.00040')

@section('header_action')
    @if ($data['total_opd'] > 0)
        <a href="{{ route('lampiran-xi.download.excel') }}" class="dark-pill-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Unduh Excel
        </a>
    @endif
@endsection

@push('styles')
<style>
    .module-tabs {
        display: inline-flex;
        gap: 6px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }
    .module-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 9px;
        font-size: 0.84rem;
        font-weight: 700;
        color: #475569;
        text-decoration: none;
        transition: all 0.15s;
    }
    .module-tab:hover { color: #0f172a; }
    .module-tab.active {
        background: #ffffff;
        color: #175cd3;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }

    .dropzone {
        border: 2px dashed #93c5fd;
        border-radius: 14px;
        padding: 30px 20px;
        text-align: center;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        display: block;
    }
    .dropzone:hover, .dropzone.dragover {
        border-color: #175cd3;
        background: #eff6ff;
    }
    .dropzone input[type="file"] { display: none; }
    .dz-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #dbeafe;
        color: #175cd3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }
    .dropzone p { margin: 0 0 4px; font-weight: 700; color: #0f172a; font-size: 0.95rem; }
    .dropzone small { color: var(--muted); display: block; font-size: 0.81rem; }

    .selected-files { margin-top: 12px; font-size: 0.84rem; color: #334155; }
    .selected-files ul { margin: 6px 0 0; padding-left: 18px; }
    .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; align-items: center; }

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .mini-stat {
        border-radius: 16px;
        padding: 16px 18px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
    }
    .mini-stat.ms-blue { border-color: #bfdbfe; background: linear-gradient(180deg, #f8fbff 0%, #fff 65%); }
    .mini-stat.ms-cyan { border-color: #bae6fd; background: linear-gradient(180deg, #f3fbff 0%, #fff 65%); }
    .mini-stat.ms-indigo { border-color: #ddd6fe; background: linear-gradient(180deg, #f7f5ff 0%, #fff 65%); }
    .mini-stat.ms-teal { border-color: #99f6e4; background: linear-gradient(180deg, #f2fdfa 0%, #fff 65%); }
    .mini-stat .label { font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.03em; }
    .mini-stat .val { font-size: 1.28rem; font-weight: 800; color: #0f172a; margin-top: 4px; }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }
    .filter-input {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-family: inherit;
        font-size: 0.83rem;
        min-width: 220px;
        outline: none;
    }
    .filter-input:focus { border-color: #175cd3; }

    .table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    table.preview {
        width: 100%;
        min-width: 660px;
        border-collapse: collapse;
        font-size: 0.83rem;
    }
    .scroll-hint {
        display: none;
        font-size: 0.74rem;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 600;
    }
    table.preview th, table.preview td {
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #eef2f6;
        padding: 8px 11px;
        vertical-align: top;
    }
    table.preview th:last-child, table.preview td:last-child { border-right: none; }
    table.preview th {
        background: #f8fafc;
        text-align: center;
        font-weight: 800;
        color: #334155;
        padding: 10px 11px;
    }
    table.preview tr.opd-row td {
        background: #eff6ff;
        color: #1e3a8a;
        font-weight: 800;
    }
    table.preview tr.sub-row td {
        background: #f8fafc;
        font-weight: 700;
        color: #0f172a;
    }
    table.preview tr.sub-row td.amount { font-weight: 800; }

    .tpl-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 18px;
    }
    .tpl-meta-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        font-size: 0.84rem;
    }
    .tpl-meta-row {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        border-bottom: 1px dashed #e2e8f0;
    }
    .tpl-meta-row:last-child { border-bottom: none; }

    @media (max-width: 960px) {
        .mini-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .tpl-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .scroll-hint { display: block; }
        .toolbar { flex-direction: column; align-items: stretch; }
        .toolbar .actions { width: 100%; }
        .filter-input { width: 100%; min-width: 0; }
    }
    @media (max-width: 640px) {
        .module-tabs { display: flex; width: 100%; }
        .module-tab { flex: 1; justify-content: center; padding: 8px 10px; font-size: 0.79rem; }
        .mini-stats { grid-template-columns: 1fr; gap: 10px; }
        .mini-stat { padding: 14px 16px; }
        .mini-stat .val { font-size: 1.15rem; word-break: break-word; }
        .dropzone { padding: 22px 14px; }
        .actions .btn { flex: 1 1 auto; }
    }
</style>
@endpush

@section('content')
    <div class="module-tabs">
        <a href="{{ route('lampiran-xi.index') }}" class="module-tab {{ $activeTab === 'data' ? 'active' : '' }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Olahan Data &amp; Upload
        </a>
        <a href="{{ route('lampiran-xi.template') }}" class="module-tab {{ $activeTab === 'template' ? 'active' : '' }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Template Lampiran
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($activeTab === 'template')
        <div class="tpl-grid">
            <section class="card" style="margin-bottom: 0;">
                <h2 class="card-title">Template Lampiran Aktif</h2>
                <p class="muted" style="font-size: 0.84rem; margin-top: 0;">
                    File template ini digunakan oleh <strong>Modul Penjabaran IX</strong> saat membentuk file unduhan Excel (`.xlsx`).
                </p>

                @if ($template['exists'])
                    <div class="tpl-meta-box">
                        <div class="tpl-meta-row">
                            <span class="muted">Lokasi Sistem</span>
                            <strong><code>lampiran-xi.xlsx</code></strong>
                        </div>
                        <div class="tpl-meta-row">
                            <span class="muted">Ukuran File</span>
                            <strong>{{ $template['sizeKb'] }} KB</strong>
                        </div>
                        <div class="tpl-meta-row">
                            <span class="muted">Terakhir Diperbarui</span>
                            <strong>{{ $template['updatedAt'] }}</strong>
                        </div>
                    </div>
                    <a href="{{ route('lampiran-xi.template.download') }}" class="btn btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Unduh Template Saat Ini
                    </a>
                @else
                    <div class="alert alert-warn">File template belum tersedia. Silakan unggah file `.xlsx` di sebelah kanan.</div>
                @endif
            </section>

            <section class="card" style="margin-bottom: 0;">
                <h2 class="card-title">Perbarui File Template (.xlsx)</h2>
                <p class="muted" style="font-size: 0.84rem; margin-top: 0;">
                    Unggah template Excel baru apabila ada penyesuaian judul atau format tabel pada tahun anggaran berikutnya.
                </p>
                <form action="{{ route('lampiran-xi.template.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="dropzone" style="padding: 22px 16px;">
                        <input type="file" name="template" id="tplInput" accept=".xlsx" required>
                        <div class="dz-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </div>
                        <p id="tplFilename">Klik untuk memilih file template .xlsx</p>
                        <small>Maksimal 10 MB, format Microsoft Excel (.xlsx)</small>
                    </label>
                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Simpan &amp; Gunakan Template</button>
                    </div>
                </form>
            </section>
        </div>
    @else
        @if (session('upload_results'))
            <div class="card">
                <h2 class="card-title">Ringkasan Pemrosesan File</h2>
                @foreach (session('upload_results') as $res)
                    <div class="alert {{ $res['status'] === 'success' ? 'alert-success' : ($res['status'] === 'skipped' ? 'alert-warn' : 'alert-danger') }}" style="margin-bottom: 8px;">
                        <strong>{{ $res['file'] }}</strong>: {{ $res['message'] }}
                    </div>
                @endforeach
            </div>
        @endif

        <section class="card">
            <h2 class="card-title">Unggah File Data MASTER.xlsx / RKA (Batch &amp; Susulan)</h2>
            <form action="{{ route('lampiran-xi.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <label class="dropzone" id="dropzone">
                    <input type="file" name="files[]" id="fileInput" multiple accept=".xlsx,.xls">
                    <div class="dz-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </div>
                    <p>Klik untuk memilih file MASTER.xlsx / RKA atau seret file ke area ini</p>
                    <small>Otomatis memetakan kolom Unit (OPD), Sub Kegiatan, Akun (Bentuk), dan Jumlah (Rp), serta mengurutkan sesuai abjad OPD.</small>
                </label>
                <div class="selected-files" id="selectedFiles"></div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">Proses &amp; Susun Penjabaran IX</button>
                </div>
            </form>
        </section>

        @if ($data['total_opd'] > 0)
            <section class="mini-stats">
                <div class="mini-stat ms-blue">
                    <div class="label">Perangkat Daerah</div>
                    <div class="val">{{ $data['total_opd'] }} OPD</div>
                </div>
                <div class="mini-stat ms-cyan">
                    <div class="label">Sub Kegiatan</div>
                    <div class="val">{{ $data['total_sub_kegiatan'] }}</div>
                </div>
                <div class="mini-stat ms-indigo">
                    <div class="label">Total Baris Bentuk</div>
                    <div class="val">{{ $data['total_items'] }} Item</div>
                </div>
                <div class="mini-stat ms-teal">
                    <div class="label">Total Alokasi</div>
                    <div class="val">Rp {{ number_format($data['grand_total'], 0, ',', '.') }}</div>
                </div>
            </section>

            <section class="card">
                <div class="toolbar">
                    <div>
                        <h2 class="card-title" style="margin-bottom: 2px;">Pratinjau Penjabaran IX (TA {{ $data['tahun'] }})</h2>
                        <small class="muted">Urut abjad Perangkat Daerah &bull; Nama Penerima &amp; Alamat dikosongkan.</small>
                    </div>
                    <div class="actions" style="margin-top: 0;">
                        <input type="text" id="tableFilter" class="filter-input" placeholder="Filter OPD / Sub Kegiatan...">
                        <a href="{{ route('lampiran-xi.download.excel') }}" class="btn btn-success">Download Excel (.xlsx)</a>
                        <a href="{{ route('lampiran-xi.download.pdf') }}" class="btn btn-danger">Download PDF (.pdf)</a>
                        <form action="{{ route('lampiran-xi.clear') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh data pada sesi ini?');" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-outline">Reset</button>
                        </form>
                    </div>
                </div>

                <div class="scroll-hint">&larr; Geser tabel ke samping untuk melihat seluruh kolom &rarr;</div>
                <div class="table-wrap">
                    <table class="preview" id="previewTable">
                        <thead>
                            <tr>
                                <th style="width: 52px;">No</th>
                                <th style="width: 21%;">Nama Penerima</th>
                                <th style="width: 15%;">Alamat Penerima</th>
                                <th>Bentuk</th>
                                <th style="width: 165px;">Jumlah (Rp)</th>
                                <th style="width: 82px;">Aksi</th>
                            </tr>
                        </thead>
                        @foreach ($data['opds'] as $opdGroup)
                            <tbody class="opd-section" data-search="{{ mb_strtolower($opdGroup['opd'] . ' ' . implode(' ', array_column($opdGroup['sub_kegiatans'], 'sub_kegiatan_nama'))) }}">
                                <tr class="opd-row">
                                    <td></td>
                                    <td colspan="2">{{ $opdGroup['opd'] }}</td>
                                    <td></td>
                                    <td class="text-right"></td>
                                    <td></td>
                                </tr>
                                @foreach ($opdGroup['sub_kegiatans'] as $sub)
                                    <tr class="sub-row">
                                        <td></td>
                                        <td colspan="2">Sub Kegiatan : {{ $sub['sub_kegiatan_nama'] }}</td>
                                        <td></td>
                                        <td class="text-right amount">{{ number_format($sub['total'], 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('lampiran-xi.remove', $sub['entry_key']) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline btn-sm" title="Hapus Sub Kegiatan">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @foreach ($sub['items'] as $idx => $item)
                                        <tr>
                                            <td class="text-right">{{ $idx + 1 }}</td>
                                            <td></td>
                                            <td></td>
                                            <td>{{ $item['bentuk'] }}</td>
                                            <td class="text-right">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                                            <td></td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        @endforeach
                    </table>
                </div>
            </section>
        @else
            <section class="card" style="text-align: center; padding: 36px 20px;">
                <p style="margin: 0 0 4px; font-weight: 700; color: #0f172a;">Belum Ada Data yang Diunggah</p>
                <p class="muted" style="margin: 0; font-size: 0.85rem;">
                    Unggah file <code>MASTER.xlsx</code> atau file RKA Belanja di atas untuk menampilkan pratinjau dan mengunduh hasil Excel/PDF.
                </p>
            </section>
        @endif
    @endif
@endsection

@push('scripts')
<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const selectedFiles = document.getElementById('selectedFiles');

    function renderFiles(files) {
        if (!files || files.length === 0 || !selectedFiles) {
            if (selectedFiles) selectedFiles.innerHTML = '';
            return;
        }
        const items = Array.from(files).map(f => `<li>${f.name} (${(f.size / 1024).toFixed(1)} KB)</li>`).join('');
        selectedFiles.innerHTML = `<strong>${files.length} file siap diproses:</strong><ul>${items}</ul>`;
    }

    fileInput?.addEventListener('change', () => renderFiles(fileInput.files));
    dropzone?.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('dragover'); });
    dropzone?.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
    dropzone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0 && fileInput) {
            fileInput.files = e.dataTransfer.files;
            renderFiles(fileInput.files);
        }
    });

    const tplInput = document.getElementById('tplInput');
    const tplFilename = document.getElementById('tplFilename');
    tplInput?.addEventListener('change', () => {
        if (tplInput.files && tplInput.files[0] && tplFilename) {
            tplFilename.textContent = tplInput.files[0].name;
        }
    });

    const tableFilter = document.getElementById('tableFilter');
    tableFilter?.addEventListener('input', () => {
        const q = tableFilter.value.trim().toLowerCase();
        document.querySelectorAll('.opd-section').forEach(tb => {
            const hay = tb.dataset.search || '';
            tb.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
    });
</script>
@endpush
