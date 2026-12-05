@extends('admin.auth.layout')

@section('title', 'رمز عبور مدیر')

@section('content')
    <h1>رمز عبور اختصاصی</h1>
    <p>شماره موبایل تأیید شد. رمز عبور حساب مدیریتی را وارد کن.</p>
    <form method="POST" action="{{ route('admin.login.password.submit') }}">
        @csrf
        <div class="field">
            <label for="password">رمز عبور</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required maxlength="200">
        </div>
        <button class="btn" type="submit">ورود به پنل مدیریت</button>
    </form>
    <a class="back-link" href="{{ route('admin.login') }}">شروع دوباره فرایند ورود</a>
@endsection
