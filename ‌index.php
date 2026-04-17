<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Kota Indonesia</title>
    <style>
        /* Menggunakan Google Fonts untuk tampilan lebih modern */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f7f6;
            color: #333;
            line-height: 1.6;
        }

        /* Header dengan Gradasi */
        header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 2.5rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Container Utama */
        .container {
            display: flex;
            max-width: 1200px;
            margin: 30px auto;
            gap: 20px;
            padding: 0 20px;
        }

        /* Sidebar / Navigasi */
        nav {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            height: fit-content;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        nav h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            display: inline-block;
        }

        nav ul {
            list-style: none;
        }

        nav ul li {
            margin: 10px 0;
        }

        nav ul li a {
            text-decoration: none;
            color: #555;
            font-weight: 400;
            transition: 0.3s;
            display: block;
            padding: 8px 12px;
            border-radius: 5px;
        }

        nav ul li a:hover {
            background-color: #3498db;
            color: white;
            padding-left: 20px;
        }

        /* Konten Utama */
        main {
            flex: 3;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        .city-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
            background-color: #ddd; /* Placeholder jika gambar tidak muncul */
        }

        main h2 {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 15px;
        }

        main p {
            margin-bottom: 15px;
            text-align: justify;
            color: #666;
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            nav {
                order: 2;
            }
            main {
                order: 1;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Kota di Indonesia</h1>
    </header>

    <div class="container">
        <!-- Navigasi Samping -->
        <nav>
            <h3>Menu Kota</h3>
            <ul>
                <li><a href="#">Jakarta</a></li>
                <li><a href="#">Depok</a></li>
                <li><a href="#">Surabaya</a></li>
                <li><a href="#">Bandung</a></li>
                <li><a href="#">Yogyakarta</a></li>
            </ul>
        </nav>

        <!-- Konten Artikel -->
        <main>
            <!-- Gambar Placeholder (Bisa diganti dengan URL gambar asli) -->
            <img src="https://images.unsplash.com/photo-1555899434-94d1368aa7af?auto=format&fit=crop&w=800&q=80" alt="Jakarta City" class="city-image">
            
            <h2>Jakarta</h2>
            <p>
                Ibu kota Jakarta merupakan suatu wilayah yang padat penduduk dan menjadi pusat pemerintahan Republik Indonesia. Sebagai kota metropolitan terbesar di Asia Tenggara, Jakarta menawarkan perpaduan antara gedung pencakar langit modern dan warisan budaya yang kaya.
            </p>
            <p>
                DKI Jakarta mempunyai banyak tempat rekreasi menarik seperti Kepulauan Seribu yang eksotis, Taman Impian Jaya Ancol sebagai pusat hiburan keluarga, dan juga beberapa pulau yang ada di sekitar Teluk Jakarta yang menawarkan pemandangan indah.
            </p>
        </main>
    </div>

    <footer>
        <p>&copy; 2023 Panduan Kota Indonesia - Dibuat dengan &hearts;</p>
    </footer>

    <!-- Bagian Form -->
     <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <style>
        /* Menggunakan font modern */
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f3f4f6;
            --text-color: #333;
            --success-color: #2ecc71;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--text-color);
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #555;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        }

        /* Layout dua kolom untuk nilai */
        .grid-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 20px;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #357abd;
        }

        /* Styling box hasil */
        #result-box {
            margin-top: 25px;
            padding: 20px;
            background-color: var(--secondary-color);
            border-radius: 8px;
            border-left: 5px solid var(--success-color);
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .result-item {
            margin-bottom: 8px;
            font-size: 0.95rem;
            color: #444;
        }

        .result-item b {
            color: #000;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Input Data Siswa</h2>
    <form id="studentForm">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" placeholder="Contoh: Budi Santoso" required>
        </div>

        <div class="form-group">
            <label for="tgl_lahir">Tanggal Lahir</label>
            <input type="date" id="tgl_lahir" required>
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor WhatsApp</label>
            <input type="tel" id="no_hp" placeholder="0812xxxx" required>
        </div>

        <div class="grid-row">
            <div class="form-group">
                <label for="tugas1">Nilai Tugas 1</label>
                <input type="number" id="tugas1" min="0" max="100" placeholder="0-100" required>
            </div>
            <div class="form-group">
                <label for="tugas2">Nilai Tugas 2</label>
                <input type="number" id="tugas2" min="0" max="100" placeholder="0-100" required>
            </div>
        </div>

        <button type="submit" id="btnSubmit">Proses & Tampilkan</button>
    </form>

    <!-- Tempat menampilkan hasil -->
    <div id="result-box">
        <h3 style="margin-top:0; color:var(--success-color);">Ringkasan Data:</h3>
        <div class="result-item">Nama: <b id="resNama">-</b></div>
        <div class="result-item">Tanggal Lahir: <b id="resTgl">-</b></div>
        <div class="result-item">No. HP: <b id="resHp">-</b></div>
        <hr style="border: 0; border-top: 1px solid #ccc; margin: 10px 0;">
        <div class="result-item">Rata-rata Nilai: <b id="resRata">-</b></div>
    </div>
</div>

<script>
    document.getElementById('studentForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Ambil value
        const nama = document.getElementById('nama').value;
        const tgl = document.getElementById('tgl_lahir').value;
        const hp = document.getElementById('no_hp').value;
        const t1 = parseFloat(document.getElementById('tugas1').value);
        const t2 = parseFloat(document.getElementById('tugas2').value);

        // Hitung rata-rata
        const rataRata = (t1 + t2) / 2;

        // Masukkan ke box hasil
        document.getElementById('resNama').innerText = nama;
        document.getElementById('resTgl').innerText = tgl;
        document.getElementById('resHp').innerText = hp;
        document.getElementById('resRata').innerText = rataRata.toFixed(2);

        // Tampilkan box hasil dengan efek
        const resultBox = document.getElementById('result-box');
        resultBox.style.display = 'block';
        
        // Scroll otomatis ke hasil (untuk tampilan mobile)
        resultBox.scrollIntoView({ behavior: 'smooth' });
    });
</script>

</body>
</html>

</body>
</html>