<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Guru — Literasi Ceria</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/literasi-ceria.css?v={{ filemtime(public_path('css/literasi-ceria.css')) }}" />
</head>
<body>
  <div class="lc-login-split">
    <div class="lc-login-brand">
      <img src="/images/logo-literasi-ceria.png" alt="Logo resmi Literasi Ceria" width="403" height="428" />
      <p>Belajar membaca, mendengar, dan menulis huruf dengan cara yang menyenangkan.</p>
    </div>

    <div class="lc-login-area">
      <div class="lc-login-card">
        <h1>Masuk Guru 👩‍🏫</h1>
        <p style="font-size: 0.94rem; color: var(--ink-muted);">
          Halaman khusus guru kelas. Siswa SD langsung belajar tanpa login.
        </p>

        @if ($errors->any())
          <div class="lc-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('guru.login.submit') }}" style="display: flex; flex-direction: column; gap: 14px;">
          @csrf

          <div class="lc-field">
            <label for="email">Email Guru</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="guru@literasiceria.sch.id" required autofocus />
          </div>

          <div class="lc-field">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" placeholder="••••••" required />
          </div>

          <button type="submit" class="lc-btn lc-btn-navy lc-btn-block">Masuk</button>
        </form>

        <p style="font-size: 0.92rem; text-align: center;">
          Belum punya akun guru?
          <a href="{{ route('guru.register') }}" style="color: var(--navy); text-decoration: underline;">Daftar Guru</a>
        </p>

        <div style="background: var(--bg-cream); border: 1.5px dashed var(--teal); border-radius: 14px; padding: 10px 14px; font-size: 0.82rem; color: var(--ink-muted); text-align: center;">
          Akun guru awal hasil seeder: <strong>guru@literasiceria.sch.id</strong> / <strong>guru1234</strong>
        </div>

        <a href="{{ route('home') }}" style="font-size: 0.92rem; color: var(--teal-deep); text-align: center; font-weight: 800;">
          ← Kembali ke Beranda Siswa (Tanpa Login)
        </a>
      </div>
    </div>
  </div>
</body>
</html>
