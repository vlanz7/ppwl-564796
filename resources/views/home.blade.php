@extends('layout.template')

@section('title', 'Hoshizora Gakuin')
@section('home-page', 'true')

@section('content')
@if (session('pesan'))
    <div class="alert alert-success mx-3 mt-3">{{ session('pesan') }}</div>
@endif

<section class="hg-home-hero" id="home">
    <div class="hg-hero-overlay"></div>
    <div class="hg-hero-content">
        <h1>Wujudkan Mimpimu<br><span>Bekerja di Jepang</span></h1>
        <p>Program pelatihan bahasa Jepang dan persiapan kerja terlengkap dengan bimbingan instruktur berpengalaman.</p>
        <div class="hg-hero-actions">
            <a href="#program" class="btn btn-add">Lihat Program</a>
            <a href="#about" class="btn hg-btn-outline">Tentang Kami</a>
        </div>
    </div>
</section>

<section class="hg-features" aria-label="Keunggulan Hoshizora Gakuin">
    <article><span class="hg-feature-icon">語</span><h3>Belajar Bahasa Jepang</h3><p>Kurikulum terstruktur dari N5 hingga N3 dengan instruktur native dan berpengalaman. Metode komunikatif dan menyenangkan.</p></article>
    <article><span class="hg-feature-icon">✈</span><h3>Penyaluran Kerja Jepang</h3><p>Jaringan kerjasama dengan 50+ perusahaan di Jepang. Proses seleksi transparan dan pendampingan penuh hingga keberangkatan.</p></article>
    <article><span class="hg-feature-icon">✓</span><h3>Sertifikat Resmi</h3><p>Sertifikat pelatihan diakui resmi oleh Disnaker dan BNSP. Meningkatkan nilai dan kepercayaan diri Anda di mata perusahaan Jepang.</p></article>
</section>

<section class="hg-section hg-about" id="about">
    <div class="hg-about-image"><img src="https://images.unsplash.com/photo-1606920294061-f3db54fdc890?q=80" alt="LPK Hoshizora Gakuin"><div class="hg-image-badge"><strong>10+</strong><span>Tahun<br>Pengalaman</span></div></div>
    <div class="hg-about-copy">
        <p class="hg-eyebrow">TENTANG KAMI</p>
        <h2>{{ $aboutPage->judul ?? 'Lembaga Pelatihan Kerja Jepang Terpercaya' }}</h2>
        <p>{{ $aboutPage->paragraf_1 ?? 'LPK Hoshizora Gakuin adalah lembaga pelatihan kerja yang fokus pada persiapan tenaga kerja Indonesia untuk bekerja di Jepang. Didirikan sejak 2016, kami telah membantu lebih dari 500 alumni mewujudkan mimpi mereka berkarir di Negeri Sakura.' }}</p>
        <p>{{ $aboutPage->paragraf_2 ?? 'Dengan instruktur berpengalaman, fasilitas modern, dan kurikulum yang terus diperbarui sesuai kebutuhan industri Jepang, kami berkomitmen memberikan yang terbaik untuk setiap peserta didik kami.' }}</p>
        <ul class="hg-check-list">
            @foreach (preg_split('/\r\n|\r|\n/', $aboutPage->poin ?? "Terdaftar resmi di Kemnaker RI\nInstruktur bersertifikat & berpengalaman\nFasilitas belajar modern & nyaman\nJaminan penyaluran kerja ke Jepang") as $point)
                @if (trim($point) !== '') <li>{{ trim($point) }}</li> @endif
            @endforeach
        </ul>
        @if (auth()->user()->level === 'admin')
            <a href="{{ route('about.edit') }}" class="btn btn-edit">Edit</a>
        @endif
    </div>
</section>

<section class="hg-stats">
    <div><strong>500+</strong><span>Alumni Sukses</span></div><div><strong>10+</strong><span>Tahun Pengalaman</span></div><div><strong>50+</strong><span>Partner Jepang</span></div><div><strong>95%</strong><span>Tingkat Penyaluran</span></div>
</section>

<section class="hg-section" id="program">
    <div class="hg-section-heading"><h2>Program Yang <span>Kami Tawarkan</span></h2><p>Pilih program yang sesuai dengan tujuan dan kebutuhan Anda. Kami siap mendampingi dari awal hingga keberangkatan.</p></div>
    <div class="program-header hg-program-admin">
        @if (auth()->user()->level === 'admin') <a href="{{ route('program.create') }}" class="btn btn-add">+ Tambah Program</a> @endif
        <form action="{{ route('program.search') }}" method="GET" class="hg-search-form"><input type="text" name="kata" value="{{ request('kata') }}" class="form-control" placeholder="Cari program..."><button class="btn btn-add" type="submit">Cari</button></form>
    </div>
    <div class="program-grid hg-program-grid">
        @forelse ($programs as $program)
            <article class="program-card hg-program-card">
                @if ($program->gambar)<img src="{{ asset('storage/'.$program->gambar) }}" alt="{{ $program->nama_program }}" class="program-image">@else <div class="hg-no-image">Hoshizora Gakuin</div>@endif
                <h3>{{ $program->nama_program }}</h3><p>{{ $program->deskripsi }}</p>
                <div class="hg-program-meta"><span>Biaya</span><strong>Rp {{ number_format($program->biaya,0,',','.') }}</strong><span>Durasi</span><strong>{{ $program->durasi }}</strong><span>Kuota</span><strong>{{ $program->kuota }}</strong></div>
                @if (auth()->user()->level === 'admin')<div class="program-actions"><a href="{{ route('program.edit',$program->id_program) }}" class="btn btn-edit">Edit</a><form action="{{ route('program.destroy',$program->id_program) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus program ini?')">@csrf @method('DELETE')<button class="btn btn-delete" type="submit">Hapus</button></form></div>@endif
            </article>
        @empty <p class="empty-message">Belum ada program yang ditambahkan.</p> @endforelse
    </div>
</section>

<section class="hg-process" id="sistem"><div class="hg-section-heading"><h2>Sistem <span>Pelajaran Kami</span></h2><p>Proses terstruktur dari pendaftaran hingga keberangkatan ke Jepang dengan pendampingan penuh di setiap tahap.</p></div>
    <div class="hg-steps">
        @foreach ([['Pendaftaran','Daftar secara online atau datang langsung ke kantor LPK kami. Lengkapi formulir pendaftaran dan dokumen yang diperlukan. Proses cepat dan mudah.'],['Seleksi & Tes Awal','Peserta mengikuti tes kesehatan, tes fisik, dan wawancara motivasi. Kami memastikan setiap calon peserta siap secara mental dan fisik.'],['Pelatihan Bahasa Jepang','Belajar bahasa Jepang intensif selama 6–12 bulan. Mencakup hiragana, katakana, kanji, percakapan, dan persiapan ujian JLPT N4/N3.'],['Pembekalan Kerja & Budaya','Pelatihan etos kerja Jepang, budaya, tata krama, dan keterampilan teknis sesuai bidang yang dipilih. Simulasi lingkungan kerja nyata.'],['Keberangkatan ke Jepang','Pendampingan penuh dalam pengurusan visa, tiket, dan persiapan keberangkatan. Tim kami siap mendampingi hingga Anda tiba dan beradaptasi di Jepang.']] as $index => $step)
            <article><span class="hg-step-number">{{ str_pad($index+1,2,'0',STR_PAD_LEFT) }}</span><div><h3>{{ $step[0] }}</h3><p>{{ $step[1] }}</p></div></article>
        @endforeach
    </div>
</section>

<section class="hg-section hg-gallery-section" id="galeri-preview"><div class="hg-section-heading"><h2>Galeri <span>Hoshizora Gakuin</span></h2><p>Dokumentasi kegiatan dan program Hoshizora Gakuin.</p></div>
    @if($galeriPreview->count())<div class="hg-gallery-grid">@foreach($galeriPreview as $foto)<a href="{{ asset('storage/'.$foto->foto) }}" data-lightbox="home-gallery" data-title="{{ $foto->judul }}" class="hg-gallery-item"><img src="{{ asset('storage/'.$foto->foto) }}" alt="{{ $foto->judul }}"><span>{{ $foto->judul }}</span></a>@endforeach</div>@else<p class="hg-gallery-empty">Dokumentasi foto program belum tersedia.</p>@endif
    <div class="hg-center"><a href="{{ route('galeri.index') }}" class="btn btn-add">Selengkapnya di Galeri</a></div>
</section>

<section class="hg-contact-cta" id="cta">
    <div class="hg-cta-content">
        <h2>
            Tunggu Apalagi?
            <span>Daftar Sekarang Juga!</span>
        </h2>

        <p>
            Jangan tunda lagi impian Anda. Ratusan alumni kami
            sudah merasakan manfaatnya. Giliran Anda mewujudkan
            karir impian di Jepang!
        </p>

        <div class="hg-cta-actions">
            <a href="#contact" class="btn hg-btn-outline-white">
                <i class="fa-solid fa-phone"></i>
                Hubungi Kami
            </a>

            <a href="{{ route('pendaftaran.create') }}"
                class="btn hg-btn-white">
                <i class="fa-solid fa-user-plus"></i>
                Daftar Sekarang
            </a>
        </div>

        <div class="hg-cta-badges">
            <span>
                <i class="fa-solid fa-certificate"></i>
                Terdaftar Resmi Kemnaker
            </span>

            <span>
                <i class="fa-solid fa-medal"></i>
                LPK Terpercaya lebih dari 10 Tahun
            </span>

            <span>
                <i class="fa-solid fa-users"></i>
                500+ Alumni
            </span>
        </div>
    </div>
</section>

<section class="hg-section hg-contact-section" id="contact">
    <div class="hg-section-heading">
        <h2>Siap Membantu <span>Perjalanan Anda</span>
        </h2>

        <p>
            Tim kami siap menjawab pertanyaan dan membantu proses
            pendaftaran Anda. Jangan ragu untuk menghubungi kami.
        </p>
    </div>

    <div class="hg-contact-grid">
        <div class="hg-contact-info">

            <div class="hg-contact-item">
                <span class="hg-contact-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </span>

                <div>
                    <h4>Alamat Kantor</h4>
                    <p>
                        Jalan Lontar street No. 3, Menteng Atas,
                        Setiabudi, Jakarta Selatan 12960
                    </p>
                </div>
            </div>

            <div class="hg-contact-item">
                <span class="hg-contact-icon">
                    <i class="fa-solid fa-phone"></i>
                </span>
                <div>
                    <h4>Telepon / WhatsApp</h4>
                    <p>+62 895-3658-09922</p>
                    <a href="https://wa.me/62895365809922"
                       target="_blank">
                        Chat WhatsApp
                    </a>
                </div>
            </div>

            <div class="hg-contact-item">
                <span class="hg-contact-icon">
                    <i class="fa-solid fa-envelope"></i>
                </span>
                <div>
                    <h4>Email</h4>
                    <p>
                        keishamanda03@gmail.com<br>
                        lpkhg@hoshizoragakuin.id
                    </p>
                </div>
            </div>

            <div class="hg-contact-item">
                <span class="hg-contact-icon">
                    <i class="fa-solid fa-clock"></i>
                </span>
                <div>
                    <h4>Jam Operasional</h4>
                    <p>Senin – Jumat: 08.00 – 17.00 WIB</p>
                </div>
            </div>

        </div>

        <div class="hg-contact-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.18669867!2d106.68905!3d-6.22921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1706000000000!5m2!1sid!2sid"
                width="100%"
                height="100%"
                style="border:0"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi LPK Hoshizora Gakuin">
            </iframe>
        </div>
    </div>
</section>
@endsection
