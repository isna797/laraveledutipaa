<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Cerpen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f7f7ff, #e5e0ff);
            font-family: 'Poppins', sans-serif;
        }

        /* === Judul Keren === */
        .judul-wrapper {
            text-align: center;
            margin-bottom: 40px;
        }

        .judul-ikon {
            font-size: 48px;
            animation: bounce 1.5s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .judul-teks {
            font-weight: 800;
            font-size: 2.2rem;
            background: linear-gradient(90deg, #6a11cb, #8e2de2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .judul-garis {
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, #8e2de2, #6a11cb);
            border-radius: 10px;
            margin: 10px auto;
        }

        /* === Card dan Tabel === */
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

        /* === Input Search === */
        .search-box {
            width: 300px;
            margin-bottom: 20px;
            border-radius: 20px;
            padding: 8px 15px;
            border: 1px solid #c5b3ff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .search-box:focus {
            outline: none;
            border-color: #8e2de2;
            box-shadow: 0 0 8px rgba(142, 45, 226, 0.4);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card p-5">

            <!-- 🎨 Judul -->
            <div class="judul-wrapper">
                <div class="judul-ikon">📚</div>
                <div class="judul-teks">Daftar Cerpen Indonesia</div>
                <div class="judul-garis"></div>
            </div>

            <!-- 🔍 Kolom Pencarian -->
            <div class="d-flex justify-content-center">
                <input type="text" id="searchInput" class="search-box" placeholder="Cari cerpen...">
            </div>

            <!-- 📖 Tabel Data -->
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
        </div>
    </div>

    <!-- 🔎 Script Searching -->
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
