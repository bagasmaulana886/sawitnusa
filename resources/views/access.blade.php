<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SawitNusa · Kebun Sei Rokan</title>
<link rel="icon" type="image/svg+xml" href="/sawitnusa-icon.svg">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/app.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
@php($register = request()->routeIs('register'))
<div class="access">
<section class="cover"><h1>Catatan panen<br>satu tim.</h1></section>
<form method="post">
@csrf
<div class="logo"><img src="/sawitnusa.svg" alt="" width="36" height="36" style="flex:none">SawitNusa</div>
<h2>{{ $register ? 'Buat akun' : 'Masuk ke kebun' }}</h2>
@if ($errors->any())<p role="alert" class="item red">{{ $errors->first() }}</p>@endif
@if ($register)
<label>Nama lengkap<input name="name" value="{{ old('name') }}" required maxlength="70"></label>
<label>Nama kebun baru<input name="estate" value="{{ old('estate') }}" placeholder="Isi jika membuat kebun sendiri"></label>
<label>Atau kode undangan tim<input name="invite" value="{{ old('invite') }}" placeholder="Untuk bergabung ke kebun yang ada"></label>
@endif
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
<label>Kata sandi<input type="password" name="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}" @if($register) minlength="10" placeholder="Minimal 10 karakter" @endif></label>
@if ($register)<label>Ulangi kata sandi<input type="password" name="password_confirmation" required autocomplete="new-password"></label>@endif
<button class="primary">{{ $register ? 'Buat akun' : 'Masuk' }}</button>
<br><br><a href="{{ $register ? '/login' : '/register' }}">{{ $register ? 'Sudah punya akun? Masuk' : 'Daftar atau gabung tim' }}</a>
<p><a href="https://porto-bagas-delta.vercel.app/#karya">← Portofolio Bagas</a></p>
</form></div></html>