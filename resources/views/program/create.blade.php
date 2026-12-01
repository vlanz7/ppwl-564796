@extends('layout.template')

@section('title', 'Tambah Program')

@section('headline')
    <h2 class="herotext">Tambah Program</h2>
@endsection

@section('subheadline')
    <p class="herotext">Tambahkan program pelatihan baru yang akan ditampilkan pada halaman Home.</p>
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
          action="{{ route('program.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label for="nama">Nama Program</label>
            <input type="text"
                   id="nama"
                   name="nama"
                   class="form-control"
                   value="{{ old('nama') }}"
                   required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi"
                      name="deskripsi"
                      class="form-control"
                      rows="4"
                      required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label for="biaya">Biaya</label>
            <input type="number"
                   id="biaya"
                   name="biaya"
                   class="form-control"
                   value="{{ old('biaya') }}"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label for="durasi">Durasi</label>
            <input type="text"
                   id="durasi"
                   name="durasi"
                   class="form-control"
                   value="{{ old('durasi') }}"
                   required>
        </div>

        <div class="form-group">
            <label for="kuota">Kuota</label>
            <input type="number"
                   id="kuota"
                   name="kuota"
                   class="form-control"
                   value="{{ old('kuota') }}"
                   min="1"
                   required>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar Program</label>
            <input type="file"
                   name="gambar"
                   id="gambar"
                   class="form-control"
                   accept=".jpg,.jpeg,.png"
                   required>

            <small class="form-text text-muted">
                Format: JPG, JPEG, PNG. Maksimal 2 MB.
            </small>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('home') }}#program" class="btn btn-edit">
                Batal
            </a>

            <button type="submit" class="btn btn-add">
                Simpan Program
            </button>
        </div>

    </form>
</div>
@endsection