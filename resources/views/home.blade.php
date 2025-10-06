<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome | Edutipa</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffe6f0, #fff5f9, #ffffff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      border: none;
      border-radius: 25px;
      box-shadow: 0 10px 30px rgba(255, 182, 193, 0.4);
      padding: 50px;
      text-align: center;
      max-width: 550px;
      width: 90%;
      backdrop-filter: blur(10px);
      animation: fadeIn 1s ease-in-out;
    }

    h1 {
      font-weight: 600;
      font-size: 2rem;
      color: #ff4d94;
      text-shadow: 0 0 8px #ffb6c1;
      margin-bottom: 15px;
    }

    p {
      color: #ff7faa;
      font-size: 1.05rem;
      margin-bottom: 35px;
    }

    .btn-edutipa {
      background: linear-gradient(90deg, #ff80bf, #ff4d94);
      color: white;
      border: none;
      border-radius: 30px;
      padding: 12px 35px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 0 12px rgba(255, 120, 160, 0.4);
      text-decoration: none;
    }

    .btn-edutipa:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 25px rgba(255, 120, 160, 0.7);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Welcome to Edutipa </h1>
    <p>Tempat yang penuh inspirasi, semangat, dan warna.  
       Jadikan setiap langkahmu bermakna bersama Edutipa!</p>
    <a href="/" class="btn btn-edutipa">Kembali ke Beranda</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
