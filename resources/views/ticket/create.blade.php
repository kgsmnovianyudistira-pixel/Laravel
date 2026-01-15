<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Pelaporan Kerusakan Lab</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">Sistem Pelaporan Lab</div>
        <ul>
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#lapor">Lapor Kerusakan</a></li>
            <li><a href="/admin">Admin</a></li>
        </ul>
    </nav>

    <!-- HERO / BERANDA -->
    <section class="hero" id="beranda">
        <div class="container">
            <h1>Sistem Pelaporan Kerusakan Laboratorium</h1>
            <p>
                Sistem untuk melaporkan kerusakan laboratorium
            </p>
            <a href="#lapor">Laporkan Kerusakan</a>
        </div>
    </section>


    <!-- FORM LAPOR -->
    <section id="lapor">
        <div class="container">

            <!-- Judul -->
            <div class="form-header">
                <h2>Form Pelaporan Kerusakan</h2>
                <p>
                    Silakan isi formulir berikut untuk melaporkan kerusakan
                    fasilitas laboratorium secara resmi.
                </p>
            </div>

            <!-- Card Form -->
            <div class="card form-center">
                @if(session('success'))
                <div class="success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="/ticket">
                    @csrf

                    <label>Nama Pelapor</label> <input type="text" name="nama" placeholder="Masukkan nama" required> 
                    <label>Nama Lab</label> <input type="text" name="nama_lab" placeholder="Contoh: Lab 1" required> 
                    <label>No PC</label> <input type="text" name="no_pc" placeholder="Nomor PC" required> 
                    <label>Jenis Kerusakan</label> <input type="text" name="jenis_kerusakan" placeholder="Hardware / Software / Jaringan" required> 
                    <label>Keterangan</label> 
                    <textarea name="keterangan" rows="3" placeholder="Tambahkan detail kerusakan (opsional)"></textarea> 
                    <button type="submit">Kirim Laporan</button>
                </form>
            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Sistem Pelaporan Kerusakan Lab by rpl 2
    </footer>

</body>

</html>