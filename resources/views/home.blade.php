<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Cerpen & Kirim Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f7f7ff, #e5e0ff);
            font-family: 'Poppins', sans-serif;
        }

        /* === Judul Cerpen === */
        .judul-wrapper { text-align: center; margin-bottom: 40px; }
        .judul-ikon { font-size: 48px; animation: bounce 1.5s infinite; }
        @keyframes bounce { 0%,100%{transform:translateY(0);}50%{transform:translateY(-5px);} }
        .judul-teks {
            font-weight: 800; font-size: 2.2rem;
            background: linear-gradient(90deg, #6a11cb, #8e2de2);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .judul-garis {
            width: 100px; height: 5px;
            background: linear-gradient(90deg, #8e2de2, #6a11cb);
            border-radius: 10px; margin: 10px auto;
        }

        /* === Card Cerpen === */
        .card {
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .table thead {
            background-color: #6a11cb;
            color: #fff;
        }
        .table tbody tr:hover {
            background-color: #f3e8ff;
        }
        .search-box {
            width: 300px; margin-bottom: 20px;
            border-radius: 20px; padding: 8px 15px;
            border: 1px solid #c5b3ff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .search-box:focus {
            outline: none; border-color: #8e2de2;
            box-shadow: 0 0 8px rgba(142,45,226,0.4);
        }

        /* === Form Kirim Pesan === */
        .pesan-card {
            margin-top: 50px;
            padding: 40px;
            border-radius: 20px;
            background: linear-gradient(135deg, #ffffff, #f4edff);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .pesan-card h3 {
            text-align: center;
            color: #6a11cb;
            font-weight: 700;
            margin-bottom: 25px;
        }
        .form-control {
            border-radius: 15px;
            border: 1px solid #c5b3ff;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: #8e2de2;
            box-shadow: 0 0 6px rgba(142, 45, 226, 0.4);
        }
        .btn-primary {
            background: linear-gradient(90deg, #6a11cb, #8e2de2);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(142, 45, 226, 0.4);
        }
        .alert {
            border-radius: 15px;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="container mt-5">

    <div class="card p-5">
        <!-- 🎨 Judul Cerpen -->
        <div class="judul-wrapper">
            <div class="judul-ikon">📚</div>
            <div class="judul-teks">Daftar Cerpen Indonesia</div>
            <div class="judul-garis"></div>
        </div>

        <!-- 🔍 Search -->
        <div class="d-flex justify-content-center">
            <input type="text" id="searchInput" class="search-box" placeholder="Cari cerpen...">
        </div>

        <!-- 📖 Tabel Cerpen -->
        <table class="table table-bordered table-striped text-center align-middle" id="cerpenTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Cerpen</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['judul'] }}</td>
                        <td>{{ $item['penulis'] }}</td>
                        <td>{{ $item['tahun'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- ✉️ Kirim Pesan -->
        <div class="pesan-card">
            <h3> message 📬 </h3>
            <form action="/submit" method="POST" class="mx-auto" style="max-width: 500px;">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Anda:</label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Pesan:</label>
                    <textarea id="message" name="message" class="form-control" rows="3" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                </div>
            </form>

            <!-- 💬 Hasil Pesan di bawah form -->
            @if(session('nama') && session('pesan'))
                <div class="alert alert-success mt-4 text-center">
                    <strong>Pesan Terkirim!</strong><br>
                    <b>Nama:</b> {{ session('nama') }}<br>
                    <b>Pesan:</b> {{ session('pesan') }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('cerpenTable');
    const rows = table.getElementsByTagName('tr');

    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        }
    });
</script>
</body>
</html>
