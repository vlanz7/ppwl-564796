@extends('layout.template')

@section('title', 'Dashboard Admin - Data Pendaftaran')

@section('headline')
    <h2 class="herotext">Dashboard Admin</h2>
@endsection

@section('subheadline')
    <p class="herotext">Kelola data pendaftaran peserta dan akun administrator Hoshizora Gakuin.</p>
@endsection

@section('content')
<style>
    .hg-dashboard { max-width: 1240px; margin: 0 auto; padding: 28px 22px 56px; color: #24332c; }
    .hg-dashboard-top { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:22px; }
    .hg-dashboard-top h1 { margin:0; color:#123d2e; font-size:1.35rem; font-weight:800; }
    .hg-dashboard-top p { margin:5px 0 0; color:#718078; font-size:.9rem; }
    .hg-admin-chip { background:#e8f5ee; color:#15543b; border-radius:30px; padding:8px 14px; font-size:.82rem; font-weight:700; white-space:nowrap; }
    .hg-tabs { display:flex; gap:8px; border-bottom:1px solid #e5ece8; margin-bottom:22px; }
    .hg-tabs button { border:0; background:transparent; color:#68776f; padding:12px 18px; font-weight:700; border-bottom:3px solid transparent; cursor:pointer; }
    .hg-tabs button.active { color:#176443; border-bottom-color:#238557; }
    .hg-tab-pane { display:none; }
    .hg-tab-pane.active { display:block; }
    .hg-stat-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:24px; }
    .hg-stat-card { position:relative; overflow:hidden; background:#fff; border:1px solid #e9efeb; border-radius:14px; padding:19px; box-shadow:0 2px 8px rgba(15,61,46,.04); }
    .hg-stat-card:after { content:""; position:absolute; width:66px; height:66px; right:-17px; top:-17px; border-radius:50%; background:#e8f5ee; }
    .hg-stat-card:nth-child(2):after { background:#fff2d6; }
    .hg-stat-card:nth-child(3):after { background:#dff3e8; }
    .hg-stat-card:nth-child(4):after { background:#e4edff; }
    .hg-stat-label { position:relative; z-index:1; color:#77847d; font-size:.76rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }
    .hg-stat-value { position:relative; z-index:1; margin-top:8px; color:#123d2e; font-size:1.55rem; font-weight:800; overflow-wrap:anywhere; }
    .hg-panel { background:#fff; border:1px solid #e7ede9; border-radius:14px; box-shadow:0 2px 8px rgba(15,61,46,.035); margin-bottom:20px; }
    .hg-panel-head { display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap; padding:17px 20px; border-bottom:1px solid #edf1ee; }
    .hg-panel-head h2 { margin:0; color:#173f30; font-size:1.02rem; font-weight:800; }
    .hg-filter-grid { display:flex; flex-wrap:wrap; align-items:end; gap:10px; padding:16px 20px; }
    .hg-filter-field { display:flex; flex-direction:column; gap:5px; min-width:180px; flex:1; }
    .hg-filter-field label, .hg-form-group label { color:#52635a; font-size:.8rem; font-weight:700; }
    .hg-filter-field input, .hg-filter-field select, .hg-form-group input { width:100%; min-height:39px; border:1px solid #dce5df; border-radius:8px; padding:8px 11px; background:#fff; color:#293b32; }
    .hg-btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:38px; border:1px solid transparent; border-radius:8px; padding:8px 14px; font-size:.84rem; font-weight:700; text-decoration:none; cursor:pointer; }
    .hg-btn-primary { background:#218456; color:#fff; }
    .hg-btn-primary:hover { background:#15543b; color:#fff; }
    .hg-btn-light { background:#fff; color:#42544a; border-color:#dce5df; }
    .hg-btn-danger { background:#c83e3e; color:#fff; }
    .hg-table-wrap { width:100%; overflow-x:auto; }
    .hg-table { width:100%; min-width:700px; border-collapse:separate; border-spacing:0; font-size:.88rem; }
    .hg-table th, .hg-table td { padding:13px 15px; border-bottom:1px solid #edf1ee; text-align:left; vertical-align:middle; }
    .hg-table thead th { background:#f7faf8; color:#718078; font-size:.72rem; letter-spacing:.06em; text-transform:uppercase; white-space:nowrap; }
    .hg-table tbody tr:hover { background:#fbfdfb; }
    .hg-status { display:inline-block; border-radius:20px; padding:5px 10px; background:#fff2d6; color:#8b5a00; font-size:.75rem; font-weight:700; white-space:nowrap; }
    .hg-status.status-diterima { background:#def4e7; color:#17613e; }
    .hg-status.status-ditolak { background:#fde5e5; color:#9b2929; }
    .hg-status.status-diverifikasi { background:#e4edff; color:#28549b; }
    .hg-empty { padding:36px 16px !important; color:#78867e; text-align:center !important; }
    .hg-table-foot { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; padding:14px 18px; color:#68776f; font-size:.84rem; }
    .hg-table-foot .pagination { margin:0; }
    .hg-admin-form { padding:18px 20px; border-bottom:1px solid #edf1ee; background:#fbfdfb; }
    .hg-form-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
    .hg-form-group { display:flex; flex-direction:column; gap:6px; }
    .hg-form-actions { display:flex; gap:8px; margin-top:14px; }
    .hg-inline-form { display:inline; }
    .hg-edit-box { display:none; min-width:240px; margin-top:10px; padding:12px; background:#f7faf8; border:1px solid #e4ece7; border-radius:9px; }
    .hg-edit-box.open { display:block; }
    .hg-edit-box .hg-form-group { margin-bottom:9px; }
    .hg-alert { margin-bottom:16px; border-radius:9px; padding:11px 14px; }
    .hg-modal-backdrop { display:none; position:fixed; inset:0; z-index:1050; background:rgba(15,35,26,.55); align-items:center; justify-content:center; padding:18px; }
    .hg-modal-backdrop.show { display:flex; }
    .hg-modal { width:100%; max-width:500px; background:#fff; border-radius:14px; box-shadow:0 20px 60px rgba(0,0,0,.2); overflow:hidden; }
    .hg-modal-head, .hg-modal-foot { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:15px 19px; }
    .hg-modal-head { border-bottom:1px solid #edf1ee; }
    .hg-modal-head h3 { margin:0; color:#173f30; font-size:1rem; font-weight:800; }
    .hg-modal-body { padding:18px 19px; }
    .hg-modal-foot { justify-content:flex-end; border-top:1px solid #edf1ee; }
    .hg-modal-close { border:0; background:transparent; color:#68776f; font-size:1.5rem; line-height:1; cursor:pointer; }
    @media(max-width:850px) { .hg-stat-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .hg-form-grid { grid-template-columns:1fr 1fr; } }
    @media(max-width:560px) { .hg-dashboard { padding:20px 13px 40px; } .hg-dashboard-top { align-items:flex-start; flex-direction:column; } .hg-stat-grid { grid-template-columns:1fr 1fr; gap:10px; } .hg-stat-card { padding:14px; } .hg-stat-value { font-size:1.15rem; } .hg-tabs button { padding:11px 12px; } .hg-form-grid { grid-template-columns:1fr; } }
</style>

<div class="hg-dashboard">
    <div class="hg-dashboard-top">
        <div>
            <h1>Dashboard Pendaftar</h1>
            <p>Admin / Data Pendaftaran</p>
        </div>
        <div class="hg-admin-chip">
            <i class="fas fa-circle" style="font-size:7px; vertical-align:middle;"></i>
            {{ auth()->user()->email }}
        </div>
    </div>

    @if (session('pesan'))
        <div class="alert alert-success hg-alert">{{ session('pesan') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger hg-alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="hg-tabs" role="tablist" aria-label="Menu dashboard admin">
        <button type="button" class="active" id="tab-pendaftaran" role="tab"
            aria-controls="panel-pendaftaran" aria-selected="true" data-tab="pendaftaran">
            <i class="fas fa-clipboard-list"></i> Pendaftaran
        </button>
        <button type="button" id="tab-admin" role="tab"
            aria-controls="panel-admin" aria-selected="false" data-tab="admin">
            <i class="fas fa-users-cog"></i> Kelola Admin
        </button>
    </div>

    {{-- TAB PENDAFTARAN --}}
    <section class="hg-tab-pane active" id="panel-pendaftaran" role="tabpanel" aria-labelledby="tab-pendaftaran">
        {{-- Statistik yang sudah tersedia pada dashboard Laravel --}}
        <div class="hg-stat-grid">
            <article class="hg-stat-card">
                <div class="hg-stat-label">Total Pendaftaran</div>
                <div class="hg-stat-value">{{ number_format($totalPendaftaran, 0, ',', '.') }}</div>
            </article>
            <article class="hg-stat-card">
                <div class="hg-stat-label">Total Biaya Program</div>
                <div class="hg-stat-value">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
            </article>
            <article class="hg-stat-card">
                <div class="hg-stat-label">Biaya Tertinggi</div>
                <div class="hg-stat-value">Rp {{ number_format($biayaTertinggi ?? 0, 0, ',', '.') }}</div>
            </article>
            <article class="hg-stat-card">
                <div class="hg-stat-label">Biaya Terendah</div>
                <div class="hg-stat-value">Rp {{ number_format($biayaTerendah ?? 0, 0, ',', '.') }}</div>
            </article>
        </div>

        {{-- Panel daftar pendaftar dengan filter yang sudah digunakan --}}
        <section class="hg-panel">
            <div class="hg-panel-head">
                <h2>Daftar Pendaftar</h2>
                <span class="text-muted small">Kelola dan pantau pendaftaran peserta</span>
            </div>

            <form action="{{ route('pendaftaran.index') }}" method="GET" class="hg-filter-grid">
                <div class="hg-filter-field">
                    <label for="id_program">Filter Program</label>
                    <select name="id_program" id="id_program">
                        <option value="">Semua Program</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id_program }}"
                                {{ request('id_program') == $program->id_program ? 'selected' : '' }}>
                                {{ $program->nama_program }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="hg-filter-field">
                    <label for="nama">Cari Nama Peserta</label>
                    <input type="text" name="nama" id="nama"
                        placeholder="Masukkan nama peserta" value="{{ request('nama') }}">
                </div>

                <div class="hg-filter-field">
                    <label for="tanggal">Tanggal Pendaftaran</label>
                    <input type="text" name="tanggal" id="tanggal" class="date"
                        placeholder="Pilih tanggal" value="{{ request('tanggal') }}" autocomplete="off">
                </div>

                <div style="display:flex; gap:8px; align-items:end;">
                    <button type="submit" class="hg-btn hg-btn-primary">
                        <i class="fas fa-search"></i> Terapkan
                    </button>
                    <a href="{{ route('pendaftaran.index') }}" class="hg-btn hg-btn-light">Reset</a>
                </div>
            </form>

            <div class="hg-table-wrap">
                <table class="hg-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Program</th>
                            <th>Tanggal Pendaftaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftarans as $pendaftaran)
                            @php
                                $statusClass = 'status-' . \Illuminate\Support\Str::slug($pendaftaran->status_pendaftaran);
                            @endphp
                            <tr>
                                <td>{{ $no + $loop->iteration }}</td>
                                <td>{{ $pendaftaran->peserta->nama }}</td>
                                <td>{{ $pendaftaran->program->nama_program }}</td>
                                <td>{{ $pendaftaran->tanggal_pendaftaran->format('d/m/Y') }}</td>
                                <td>
                                    <span class="hg-status {{ $statusClass }}">
                                        {{ $pendaftaran->status_pendaftaran }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="hg-btn hg-btn-primary hg-btn-status"
                                        data-id="{{ $pendaftaran->id_pendaftaran }}"
                                        data-nama="{{ $pendaftaran->peserta->nama }}"
                                        data-status="{{ $pendaftaran->status_pendaftaran }}">
                                        <i class="fas fa-edit"></i> Ubah Status
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="hg-empty">
                                    <i class="far fa-folder-open fa-2x mb-2"></i><br>
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="hg-table-foot">
                <strong>Jumlah Pendaftaran: {{ $jumlahPendaftaran }}</strong>
                {{ $pendaftarans->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </section>
    </section>

    {{-- TAB KELOLA ADMIN --}}
    <section class="hg-tab-pane" id="panel-admin" role="tabpanel" aria-labelledby="tab-admin">
        <section class="hg-panel">
            <div class="hg-panel-head">
                <h2>Daftar Akun Admin</h2>
                <button type="button" class="hg-btn hg-btn-primary" id="btnTambahAdmin">
                    <i class="fas fa-plus"></i> Tambah Admin
                </button>
            </div>

            <div class="hg-admin-form" id="formTambahAdmin" hidden>
                <form action="{{ route('admin.store') }}" method="POST">
                    @csrf
                    <div class="hg-form-grid">
                        <div class="hg-form-group">
                            <label for="admin_email">Email</label>
                            <input type="email" id="admin_email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="hg-form-group">
                            <label for="admin_password">Password</label>
                            <input type="password" id="admin_password" name="password" required>
                        </div>
                        <div class="hg-form-group">
                            <label for="admin_password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="admin_password_confirmation"
                                name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="hg-form-actions">
                        <button type="submit" class="hg-btn hg-btn-primary">Simpan Admin</button>
                        <button type="button" class="hg-btn hg-btn-light" id="btnBatalTambah">Batal</button>
                    </div>
                </form>
            </div>

            <div class="hg-table-wrap">
                <table class="hg-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $admin)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>
                                    <button type="button" class="hg-btn hg-btn-light"
                                        onclick="toggleEditAdmin({{ $admin->id }})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                    <form action="{{ route('admin.destroy', $admin->id) }}" method="POST"
                                        class="hg-inline-form"
                                        onsubmit="return confirm('Yakin ingin menghapus akun Admin ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="hg-btn hg-btn-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>

                                    <div class="hg-edit-box" id="editAdmin{{ $admin->id }}">
                                        <form action="{{ route('admin.update', $admin->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="hg-form-group">
                                                <label>Email</label>
                                                <input type="email" name="email" value="{{ $admin->email }}" required>
                                            </div>
                                            <div class="hg-form-group">
                                                <label>Password Baru (Opsional)</label>
                                                <input type="password" name="password">
                                            </div>
                                            <div class="hg-form-group">
                                                <label>Konfirmasi Password Baru</label>
                                                <input type="password" name="password_confirmation">
                                            </div>
                                            <div class="hg-form-actions">
                                                <button type="submit" class="hg-btn hg-btn-primary">Simpan Perubahan</button>
                                                <button type="button" class="hg-btn hg-btn-light"
                                                    onclick="toggleEditAdmin({{ $admin->id }})">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="hg-empty">Belum ada akun Admin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</div>

{{-- Modal ubah status mengikuti pola modal pada referensi ZIP --}}
<div class="hg-modal-backdrop" id="modalStatus" role="dialog" aria-modal="true" aria-labelledby="modalStatusTitle">
    <div class="hg-modal">
        <div class="hg-modal-head">
            <h3 id="modalStatusTitle">Ubah Status Pendaftaran</h3>
            <button type="button" class="hg-modal-close" id="closeModalStatus" aria-label="Tutup">&times;</button>
        </div>
        <form id="formStatus" method="POST">
            @csrf
            @method('PATCH')
            <div class="hg-modal-body">
                <p class="mb-2"><strong>Nama Peserta:</strong> <span id="modalNamaPeserta">-</span></p>
                <div class="hg-form-group">
                    <label for="modalStatusSelect">Status Pendaftaran</label>
                    <select name="status_pendaftaran" id="modalStatusSelect" class="form-control" required>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Diverifikasi">Diverifikasi</option>
                        <option value="Diterima">Diterima</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
            <div class="hg-modal-foot">
                <button type="button" class="hg-btn hg-btn-light" id="cancelModalStatus">Batal</button>
                <button type="submit" class="hg-btn hg-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tab Pendaftaran dan Kelola Admin
    const tabButtons = document.querySelectorAll('.hg-tabs [data-tab]');
    const tabPanels = document.querySelectorAll('.hg-tab-pane');

    tabButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.dataset.tab;

            tabButtons.forEach(function (item) {
                const active = item === button;
                item.classList.toggle('active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            tabPanels.forEach(function (panel) {
                panel.classList.toggle('active', panel.id === 'panel-' + target);
            });
        });
    });

    // Form tambah admin
    const formTambah = document.getElementById('formTambahAdmin');
    document.getElementById('btnTambahAdmin')?.addEventListener('click', function () {
        formTambah.hidden = !formTambah.hidden;
    });
    document.getElementById('btnBatalTambah')?.addEventListener('click', function () {
        formTambah.hidden = true;
    });

    // Modal ubah status
    const modal = document.getElementById('modalStatus');
    const formStatus = document.getElementById('formStatus');

    document.querySelectorAll('.hg-btn-status').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('modalNamaPeserta').textContent = button.dataset.nama;
            document.getElementById('modalStatusSelect').value = button.dataset.status;
            formStatus.action = "{{ url('/pendaftaran') }}/" + button.dataset.id + "/status";
            modal.classList.add('show');
        });
    });

    function closeStatusModal() {
        modal.classList.remove('show');
    }

    document.getElementById('closeModalStatus').addEventListener('click', closeStatusModal);
    document.getElementById('cancelModalStatus').addEventListener('click', closeStatusModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeStatusModal();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeStatusModal();
    });
});

function toggleEditAdmin(id) {
    document.getElementById('editAdmin' + id).classList.toggle('open');
}
</script>
@endsection