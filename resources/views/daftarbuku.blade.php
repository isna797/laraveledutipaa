<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Buku Novel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #f7f7ff, #e5e0ff);
            font-family: 'Poppins', sans-serif;
        }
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
        }
        .judul-garis {
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, #8e2de2, #6a11cb);
            border-radius: 10px;
            margin: 10px auto;
        }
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
        .btn-primary {
            background: linear-gradient(90deg, #6a11cb, #8e2de2);
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-5">

        <!-- 📚 Judul Buku -->
        <div class="judul-wrapper">
            <div class="judul-ikon">📚</div>
            <div class="judul-teks">Daftar Buku Novel</div>
            <div class="judul-garis"></div>
        </div>

        <!-- ➕ Tombol Tambah Buku -->
        <div class="text-end mb-3">
            <a href="#" class="btn btn-primary">+ Tambah Buku</a>
        </div>

        <!-- 📖 Tabel Buku -->
        <table class="table table-bordered table-striped text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Novel</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                </tr>
            </thead>
            <tbody>
                @if(count($buku) > 0)
                    @foreach($buku as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['judul'] }}</td>
                            <td>{{ $item['penulis'] }}</td>
                            <td>{{ $item['tahun'] }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="text-muted">Belum ada data buku.</td>
                    </tr>
                @endif
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
