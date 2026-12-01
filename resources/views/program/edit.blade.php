@extends('layout.template')

@section('title', 'Edit Program')

@section('headline')
    <h2 class="herotext">Edit Program</h2>
@endsection

@section('subheadline')
    <p class="herotext">Perbarui informasi program pelatihan yang ditampilkan pada halaman Home.</p>
@endsection

@section('content')
<div class="hg-content-editor">

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('program.update', $program->id_program) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama">Nama Program</label>
            <input type="text"
                   id="nama"
                   name="nama"
                   class="form-control"
                   value="{{ old('nama', $program->nama_program) }}"
                   required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi"
                      name="deskripsi"
                      class="form-control"
                      rows="4"
                      required>{{ old('deskripsi', $program->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label for="biaya">Biaya</label>
            <input type="number"
                   id="biaya"
                   name="biaya"
                   class="form-control"
                   value="{{ old('biaya', $program->biaya) }}"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label for="durasi">Durasi</label>
            <input type="text"
                   id="durasi"
                   name="durasi"
                   class="form-control"
                   value="{{ old('durasi', $program->durasi) }}"
                   required>
        </div>

        <div class="form-group">
            <label for="kuota">Kuota</label>
            <input type="number"
                   id="kuota"
                   name="kuota"
                   class="form-control"
                   value="{{ old('kuota', $program->kuota) }}"
                   min="1"
                   required>
        </div>

        <div class="form-group">
            <label>Gambar Program Saat Ini</label>

            <div>
                @if($program->gambar)
                    <img src="{{ asset('storage/' . $program->gambar) }}"
                         alt="Gambar {{ $program->nama_program }}"
                         style="width: 250px; max-width: 100%; height: auto; border-radius: 8px;">
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label for="gambar">Ganti Gambar Program</label>

            <input type="file"
                   name="gambar"
                   id="gambar"
                   class="form-control"
                   accept=".jpg,.jpeg,.png">

            <small class="form-text text-muted">
                Kosongkan jika tidak ingin mengganti gambar.
                Format JPG, JPEG, PNG. Maksimal 2 MB.
            </small>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('home') }}#program" class="btn btn-edit">
                Batal
            </a>

            <button type="submit" class="btn btn-add">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection