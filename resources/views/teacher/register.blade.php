<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Akun Guru — Literasi Ceria</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/literasi-ceria.css?v={{ filemtime(public_path('css/literasi-ceria.css')) }}" />
</head>
<body>
  <div class="lc-login-split">
    <div class="lc-login-brand">
      <img src="/images/logo-literasi-ceria.png" alt="Logo resmi Literasi Ceria" width="403" height="428" />
      <p>Daftar akun guru untuk mengelola materi kelas, membuat tugas, dan mengirim pengingat.</p>
    </div>

    <div class="lc-login-area">
      <div class="lc-login-card">
        <h1>Daftar Guru 👩‍🏫</h1>
        <p style="font-size: 0.92rem; color: var(--ink-muted);">
          Pendaftaran hanya untuk guru. Siswa SD tetap langsung belajar tanpa akun.
        </p>

        @if ($errors->any())
          <div class="lc-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('guru.register.submit') }}" style="display: flex; flex-direction: column; gap: 12px;">
          @csrf

          <div class="lc-field">
            <label for="name">Nama Lengkap Guru</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ibu Sari Wijaya" required autofocus />
          </div>

          <div class="lc-field">
            <label for="school_name">Nama Sekolah</label>
            <input id="school_name" type="text" name="school_name" value="{{ old('school_name') }}" placeholder="Contoh: SDN 1 Harapan Bangsa" required />
          </div>

          <div class="lc-field">
            <label for="email">Email Guru</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="guru@sekolah.sch.id" required />
          </div>

          <div class="lc-field">
            <label for="password">Kata Sandi (min. 6 karakter)</label>
            <input id="password" type="password" name="password" placeholder="••••••" required />
          </div>

          <div class="lc-field">
            <label for="password_confirmation">Ulangi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••" required />
          </div>

          <button type="submit" class="lc-btn lc-btn-navy lc-btn-block">Daftar &amp; Masuk →</button>
        </form>

        <p style="font-size: 0.92rem; text-align: center;">
          Sudah punya akun?
          <a href="{{ route('guru.login') }}" style="color: var(--navy); text-decoration: underline;">Masuk Guru</a>
        </p>
        <a href="{{ route('home') }}" style="font-size: 0.9rem; color: var(--teal-deep); text-align: center; font-weight: 800;">
          ← Kembali ke Beranda Siswa
        </a>
      </div>
    </div>
  </div>
</body>
</html>
