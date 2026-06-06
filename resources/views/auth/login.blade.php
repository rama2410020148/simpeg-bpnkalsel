<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — SIMPEG BPN Kalsel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#1a3a5c 0%,#2d6a9f 100%);min-height:100vh;display:flex;align-items:center;}
.login-card{border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.3);}
.logo-circle{width:60px;height:60px;background:#1a3a5c;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;}
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4 col-sm-8">
      <div class="card login-card">
        <div class="card-body p-4">
          <div class="text-center mb-4">
            <div class="logo-circle"><i class="bi bi-building text-white fs-4"></i></div>
            <p class="text-muted small mb-1">Kementerian ATR/BPN</p>
            <h5 class="fw-semibold">Sistem Informasi Kepegawaian</h5>
            <p class="text-muted small">Kanwil BPN Prov. Kalimantan Selatan</p>
          </div>
          @if($errors->any())
          <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}</div>
          @endif
          <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label small fw-semibold">NIP</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP Anda" value="{{ old('nip') }}" required autofocus>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label small fw-semibold">Kata Sandi</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="passInput" class="form-control" placeholder="••••••••" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePass()"><i class="bi bi-eye" id="eyeIcon"></i></button>
              </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem</button>
          </form>
          <div class="alert alert-info mt-3 py-2 small"><i class="bi bi-info-circle me-1"></i>Gunakan NIP dan kata sandi yang didaftarkan oleh Admin Kanwil.</div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
function togglePass(){const p=document.getElementById('passInput'),i=document.getElementById('eyeIcon');if(p.type==='password'){p.type='text';i.className='bi bi-eye-slash';}else{p.type='password';i.className='bi bi-eye';}}
</script>
</body>
</html>
