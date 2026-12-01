@extends('layout.template')
@section('title', 'Edit Konten Tentang Kami')
@section('headline')<h2 class="herotext">Edit Konten Tentang Kami</h2>@endsection
@section('subheadline')<p class="herotext">Perbarui teks bagian Tentang Kami yang ditampilkan pada halaman Home.</p>@endsection
@section('content')
<div class="hg-content-editor">
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form action="{{ route('about.update') }}" method="POST">@csrf @method('PUT')
        <div class="form-group"><label for="judul">Judul</label><input id="judul" name="judul" class="form-control" value="{{ old('judul',$aboutPage->judul) }}" required></div>
        <div class="form-group"><label for="paragraf_1">Paragraf Pertama</label><textarea id="paragraf_1" name="paragraf_1" class="form-control" rows="5" required>{{ old('paragraf_1',$aboutPage->paragraf_1) }}</textarea></div>
        <div class="form-group"><label for="paragraf_2">Paragraf Kedua</label><textarea id="paragraf_2" name="paragraf_2" class="form-control" rows="5" required>{{ old('paragraf_2',$aboutPage->paragraf_2) }}</textarea></div>
        <div class="form-group"><label for="poin">Poin Keunggulan (satu poin per baris)</label><textarea id="poin" name="poin" class="form-control" rows="6" required>{{ old('poin',$aboutPage->poin) }}</textarea></div>
        <div class="d-flex justify-content-between"><a href="{{ route('home') }}#about" class="btn btn-edit">Batal</a><button type="submit" class="btn btn-add">Simpan Konten</button></div>
    </form>
</div>
@endsection