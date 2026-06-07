<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Kesalahan Sistem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .error-card{
            max-width:650px;
            text-align:center;
            background:#fff;
            padding:40px;
            border-radius:15px;
            box-shadow:0 0 25px rgba(0,0,0,.08);
        }
    </style>
</head>
<body>

<div class="error-card">
    <h1 class="display-1 fw-bold text-danger">500</h1>

    <h3>Terjadi Kesalahan Sistem</h3>

    <p class="text-muted">
        Maaf, terjadi kesalahan pada sistem SIMPEG BPN.
        Silakan coba kembali beberapa saat lagi atau hubungi administrator.
    </p>

    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        Kembali ke Dashboard
    </a>
</div>

</body>
</html>