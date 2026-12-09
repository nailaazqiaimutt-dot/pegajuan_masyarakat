<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Syarat Pengajuan Bantuan | Pengajuan Masyarakat</title>
    <meta name="description" content="Daftar syarat dan dokumen yang harus disiapkan untuk mengajukan bantuan.">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #087e8b;
            --primary-dark: #075b69;
            --navy: #142b45;
            --text: #52657b;
            --muted: #8291a3;
            --bg: #f5f9fb;
            --white: #ffffff;
            --border: #e8eef2;
            --soft: #e9f7f6;
            --shadow: 0 18px 55px rgba(20,43,69,.09);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 100px; }
        body { font-family: 'DM Sans', sans-serif; color: var(--navy); background: var(--bg); overflow-x: hidden; }
        a { text-decoration: none; }
        .container { width: min(1160px, 90%); margin: auto; }

        /* NAVBAR */
        .navbar { height: 82px; position: sticky; top: 0; z-index: 1000; background: rgba(255,255,255,.94); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(232,238,242,.9); }
        .nav-inner { height: 100%; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        .brand { display: flex; align-items: center; gap: 11px; color: var(--navy); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; letter-spacing: -.5px; }
        .brand span { color: var(--primary); }
        .brand-icon { width: 42px; height: 42px; border-radius: 13px; display: grid; place-items: center; color: white; background: linear-gradient(135deg, #0c9a9b, #076475); box-shadow: 0 7px 17px rgba(8,126,139,.22); font-size: 21px; }
        .nav-links { display: flex; align-items: center; gap: 32px; }
        .nav-links a { font-size: 13px; font-weight: 700; color: #617187; transition: .2s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 13px 21px; border-radius: 10px; font-size: 13px; font-weight: 800; transition: .25s; cursor: pointer; border: 0; font-family: inherit; }
        .btn-primary { background: var(--primary); color: white; box-shadow: 0 7px 18px rgba(8,126,139,.19); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .btn-light { color: var(--primary); background: white; border: 1px solid #d8e8e9; }
        .btn-light:hover { background: var(--soft); transform: translateY(-2px); }

        /* HERO */
        .hero { background: linear-gradient(135deg, #f1fafa 0%, #ffffff 60%); padding: 70px 0 60px; border-bottom: 1px solid var(--border); }
        .hero small { display: inline-block; color: var(--primary); background: var(--soft); padding: 8px 15px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 1.3px; margin-bottom: 18px; }
        .hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: clamp(30px, 4.6vw, 46px); line-height: 1.15; letter-spacing: -1.3px; max-width: 760px; margin-bottom: 18px; }
        .hero h1 span { color: var(--primary); }
        .hero p { color: var(--text); font-size: 16px; line-height: 1.8; max-width: 680px; margin-bottom: 30px; }
        .search { display: flex; align-items: center; gap: 12px; background: white; border: 1px solid #d8e8e9; border-radius: 14px; padding: 6px 8px 6px 18px; max-width: 560px; box-shadow: var(--shadow); }
        .search input { flex: 1; border: 0; outline: 0; font-size: 14px; font-family: inherit; padding: 12px 0; color: var(--navy); background: transparent; }
        .search span { font-size: 18px; }
        .chips { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
        .chip { background: white; border: 1px solid var(--border); padding: 8px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #617187; }

        /* UMUM */
        section { padding: 64px 0; }
        .section-heading { margin-bottom: 34px; }
        .section-heading small { color: var(--primary); font-weight: 800; font-size: 11px; letter-spacing: 1.5px; }
        .section-heading h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 30px; letter-spacing: -.8px; margin: 8px 0; }
        .section-heading p { color: var(--text); font-size: 14px; line-height: 1.8; max-width: 640px; }

        /* SYARAT UMUM */
        .umum-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .umum-card { background: white; border: 1px solid var(--border); border-radius: 18px; padding: 24px; box-shadow: 0 8px 26px rgba(20,43,69,.04); }
        .umum-card .ic { width: 46px; height: 46px; border-radius: 13px; background: var(--soft); display: grid; place-items: center; font-size: 22px; margin-bottom: 15px; }
        .umum-card h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; margin-bottom: 8px; }
        .umum-card p { color: var(--text); font-size: 13px; line-height: 1.7; }

        /* KATEGORI */
        .cat-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; align-items: start; }
        .cat-card { background: white; border: 1px solid var(--border); border-radius: 20px; padding: 28px; box-shadow: 0 10px 32px rgba(20,43,69,.05); transition: .25s; }
        .cat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .cat-top { display: flex; gap: 16px; align-items: flex-start; margin-bottom: 18px; }
        .cat-ic { width: 54px; height: 54px; border-radius: 16px; background: var(--soft); display: grid; place-items: center; font-size: 26px; flex-shrink: 0; }
        .cat-top h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; letter-spacing: -.3px; margin-bottom: 6px; }
        .cat-top p { color: var(--text); font-size: 13px; line-height: 1.7; }
        .cat-label { font-size: 11px; font-weight: 800; letter-spacing: 1.2px; color: var(--primary); margin: 4px 0 12px; }
        .checklist { list-style: none; display: grid; gap: 10px; }
        .checklist li { display: flex; gap: 11px; align-items: flex-start; font-size: 13.5px; color: #3d4f66; line-height: 1.55; padding: 11px 14px; background: #f7fbfb; border: 1px solid #e3f0f0; border-radius: 11px; }
        .checklist li::before { content: '✓'; width: 21px; height: 21px; border-radius: 50%; background: var(--primary); color: white; font-size: 12px; font-weight: 800; display: grid; place-items: center; flex-shrink: 0; margin-top: 1px; }
        .cat-foot { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .cat-foot .btn { padding: 11px 17px; font-size: 12px; }
        .empty { display: none; text-align: center; padding: 50px 20px; background: white; border: 1px dashed #cddde0; border-radius: 18px; color: var(--muted); font-size: 14px; }
        .empty.show { display: block; }
        .empty div { font-size: 38px; margin-bottom: 8px; }

        /* LANGKAH */
        .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; counter-reset: s; }
        .step { background: white; border: 1px solid var(--border); border-radius: 18px; padding: 24px; position: relative; }
        .step::before { counter-increment: s; content: '0' counter(s); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 30px; font-weight: 800; color: #cfe7e8; display: block; margin-bottom: 8px; }
        .step h3 { font-size: 15px; margin-bottom: 7px; font-family: 'Plus Jakarta Sans', sans-serif; }
        .step p { font-size: 13px; color: var(--text); line-height: 1.7; }

        /* CATATAN */
        .note { background: #fff8e6; border: 1px solid #f6e3ac; color: #7a5b0b; border-radius: 14px; padding: 18px 22px; font-size: 13.5px; line-height: 1.8; margin-top: 30px; }

        /* CTA */
        .cta-box { background: linear-gradient(135deg, #087e8b, #075b69); color: white; border-radius: 24px; padding: 48px 40px; text-align: center; }
        .cta-box h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 28px; margin-bottom: 12px; letter-spacing: -.6px; }
        .cta-box p { color: #d4eef0; font-size: 14px; line-height: 1.8; max-width: 560px; margin: 0 auto 24px; }
        .cta-box .btn { background: white; color: var(--primary); }
        .cta-box .btn + .btn { background: transparent; color: white; border: 1px solid rgba(255,255,255,.5); margin-left: 8px; }

        /* FOOTER */
        footer { background: #122b40; color: #d7e2e9; padding: 36px 0 20px; margin-top: 30px; }
        .footer-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; padding-bottom: 22px; }
        .footer-row strong { color: white; font-family: 'Plus Jakarta Sans', sans-serif; }
        .footer-row a { color: #b8cad6; font-size: 13px; margin-left: 18px; }
        .footer-row a:hover { color: white; }
        .copyright { border-top: 1px solid rgba(255,255,255,.1); padding-top: 19px; text-align: center; color: #9aafbd; font-size: 11px; }

        @media (max-width: 980px) {
            .umum-grid, .steps { grid-template-columns: repeat(2, 1fr); }
            .cat-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 720px) {
            .navbar { height: auto; padding: 14px 0; }
            .nav-inner { flex-wrap: wrap; }
            .nav-links { order: 3; width: 100%; gap: 20px; overflow-x: auto; }
            .umum-grid, .steps { grid-template-columns: 1fr; }
            .hero { padding: 48px 0 42px; }
            .cta-box { padding: 36px 22px; }
            .cta-box .btn + .btn { margin: 10px 0 0; }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container nav-inner">

            <a href="{{ route('welcome') }}" class="brand">
                <div class="brand-icon">▦</div>
                <div>PENGAJUAN <span>MASYARAKAT</span></div>
            </a>

            <div class="nav-links">
                <a href="{{ route('welcome') }}">Beranda</a>
                <a href="#syarat-umum">Syarat Umum</a>
                <a href="#syarat-bantuan" class="active">Syarat Bantuan</a>
                <a href="#langkah">Langkah</a>
            </div>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('welcome') }}" class="btn btn-primary">Ke Dashboard →</a>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-primary">Masuk →</a>
                @endauth
            </div>

        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">
        <div class="container">
            <small>INFORMASI PERSYARATAN</small>
            <h1>Syarat <span>Pengajuan Bantuan</span> yang Perlu Anda Siapkan</h1>
            <p>
                Cek dokumen dan persyaratan untuk setiap jenis bantuan sebelum mengajukan,
                agar proses verifikasi berjalan cepat dan pengajuan tidak perlu diperbaiki berulang kali.
            </p>

            <div class="search">
                <span>🔍</span>
                <input type="text" id="cari" placeholder="Cari jenis bantuan, contoh: pendidikan, kesehatan, UMKM..." autocomplete="off">
            </div>

            <div class="chips">
                <span class="chip">{{ $kategori->count() }} jenis bantuan</span>
                <span class="chip">Upload PDF / JPG / PNG</span>
                <span class="chip">Maks. 2 MB per file</span>
            </div>
        </div>
    </header>

    <!-- SYARAT UMUM -->
    <section id="syarat-umum">
        <div class="container">

            <div class="section-heading">
                <small>BERLAKU UNTUK SEMUA BANTUAN</small>
                <h2>Syarat Umum</h2>
                <p>Ketentuan dasar yang berlaku untuk seluruh jenis pengajuan bantuan.</p>
            </div>

            <div class="umum-grid">
                <div class="umum-card">
                    <div class="ic">🪪</div>
                    <h3>Warga Terdaftar</h3>
                    <p>Pemohon adalah warga dengan KTP dan Kartu Keluarga yang masih berlaku.</p>
                </div>
                <div class="umum-card">
                    <div class="ic">👤</div>
                    <h3>Punya Akun</h3>
                    <p>Pemohon sudah mendaftar dan masuk ke sistem sebagai akun masyarakat.</p>
                </div>
                <div class="umum-card">
                    <div class="ic">📎</div>
                    <h3>Dokumen Jelas</h3>
                    <p>Dokumen difoto atau dipindai dengan jelas, terbaca, dan tidak terpotong.</p>
                </div>
                <div class="umum-card">
                    <div class="ic">✅</div>
                    <h3>Data Benar</h3>
                    <p>Data dan keterangan yang diisi sesuai kondisi sebenarnya dan dapat diverifikasi.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- SYARAT PER BANTUAN -->
    <section id="syarat-bantuan" style="padding-top:0;">
        <div class="container">

            <div class="section-heading">
                <small>DOKUMEN PER JENIS BANTUAN</small>
                <h2>Syarat Setiap Jenis Bantuan</h2>
                <p>Pilih jenis bantuan yang Anda butuhkan, lalu siapkan seluruh dokumen pada daftar berikut.</p>
            </div>

            <div class="cat-grid" id="catGrid">
                @forelse($kategori as $k)
                    <article class="cat-card" id="kategori-{{ $k->id }}"
                             data-nama="{{ \Illuminate\Support\Str::lower($k->nama_kategori . ' ' . $k->deskripsi . ' ' . $k->persyaratan) }}">

                        <div class="cat-top">
                            <div class="cat-ic">{{ $k->ikon }}</div>
                            <div>
                                <h3>{{ $k->nama_kategori }}</h3>
                                <p>{{ $k->deskripsi ?: 'Layanan bantuan untuk masyarakat.' }}</p>
                            </div>
                        </div>

                        <div class="cat-label">DOKUMEN YANG DIPERLUKAN</div>

                        @if(count($k->daftar_syarat))
                            <ul class="checklist">
                                @foreach($k->daftar_syarat as $syarat)
                                    <li>{{ $syarat }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p style="font-size:13px;color:var(--muted);">
                                Persyaratan belum dicantumkan. Silakan hubungi petugas.
                            </p>
                        @endif

                        <div class="cat-foot">
                            @auth
                                @if(auth()->user()->role === 'masyarakat')
                                    <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn btn-primary">Ajukan Bantuan →</a>
                                @endif
                            @else
                                <a href="{{ url('/login') }}" class="btn btn-primary">Masuk untuk Mengajukan →</a>
                            @endauth
                        </div>

                    </article>
                @empty
                    <div class="empty show" style="grid-column:1/-1;">
                        <div>📭</div>
                        Belum ada jenis bantuan yang tersedia saat ini.
                    </div>
                @endforelse
            </div>

            <div class="empty" id="kosong">
                <div>🔎</div>
                Tidak ada jenis bantuan yang cocok dengan pencarian Anda.
            </div>

            <div class="note">
                <strong>Catatan:</strong> petugas dapat meminta dokumen tambahan jika diperlukan.
                Jika status pengajuan menjadi <em>Perlu Perbaikan</em>, lengkapi dokumen sesuai catatan
                petugas — Anda akan menerima notifikasi di akun Anda.
            </div>

        </div>
    </section>

    <!-- LANGKAH -->
    <section id="langkah" style="padding-top:10px;">
        <div class="container">

            <div class="section-heading">
                <small>SETELAH DOKUMEN SIAP</small>
                <h2>Langkah Mengajukan</h2>
            </div>

            <div class="steps">
                <div class="step">
                    <h3>Daftar &amp; Masuk</h3>
                    <p>Buat akun masyarakat lalu masuk ke sistem.</p>
                </div>
                <div class="step">
                    <h3>Buat Pengajuan</h3>
                    <p>Pilih jenis bantuan, isi judul, dan jelaskan kebutuhan Anda.</p>
                </div>
                <div class="step">
                    <h3>Upload Dokumen</h3>
                    <p>Unggah dokumen persyaratan melalui menu Dokumen.</p>
                </div>
                <div class="step">
                    <h3>Pantau Status</h3>
                    <p>Setiap perubahan status dikirim sebagai notifikasi ke akun Anda.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section style="padding-top:10px;">
        <div class="container">
            <div class="cta-box">
                <h2>Dokumen Sudah Siap?</h2>
                <p>Mulai ajukan bantuan sekarang dan pantau setiap perkembangannya langsung dari akun Anda.</p>

                @auth
                    @if(auth()->user()->role === 'masyarakat')
                        <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn">Buat Pengajuan →</a>
                        <a href="{{ route('masyarakat.dokumen.upload') }}" class="btn">Upload Dokumen</a>
                    @else
                        <a href="{{ route('welcome') }}" class="btn">Ke Dashboard →</a>
                    @endif
                @else
                    <a href="{{ url('/register') }}" class="btn">Daftar Akun Masyarakat →</a>
                    <a href="{{ url('/login') }}" class="btn">Masuk</a>
                @endauth
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-row">
                <strong>PENGAJUAN MASYARAKAT</strong>
                <div>
                    <a href="{{ route('welcome') }}">Beranda</a>
                    <a href="{{ url('/login') }}">Masuk</a>
                    <a href="{{ url('/register') }}">Daftar</a>
                </div>
            </div>
            <div class="copyright">
                © {{ date('Y') }} Sistem Informasi Pengajuan Masyarakat. Semua hak dilindungi.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var input = document.getElementById('cari');
            var cards = document.querySelectorAll('#catGrid .cat-card');
            var kosong = document.getElementById('kosong');
            if (!input) return;

            input.addEventListener('input', function () {
                var q = input.value.trim().toLowerCase();
                var tampil = 0;
                cards.forEach(function (c) {
                    var cocok = !q || (c.getAttribute('data-nama') || '').indexOf(q) !== -1;
                    c.style.display = cocok ? '' : 'none';
                    if (cocok) tampil++;
                });
                kosong.classList.toggle('show', cards.length > 0 && tampil === 0);
            });
        })();
    </script>

</body>
</html>
