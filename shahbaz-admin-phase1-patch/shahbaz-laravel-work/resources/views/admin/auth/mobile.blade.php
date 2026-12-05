@extends('admin.auth.layout')

@section('title', 'ورود مدیران')

@section('content')
    <h1>ورود به مدیریت فروشگاه</h1>
    <p>شماره موبایلی را وارد کن که برای حساب عضو پنل ثبت شده است.</p>
    <form method="POST" action="{{ route('admin.login.otp.request') }}">
        @csrf
        <div class="field">
            <label for="mobile">شماره موبایل</label>
            <input id="mobile" name="mobile" type="tel" inputmode="numeric" autocomplete="tel" placeholder="09123456789" value="{{ old('mobile') }}" required maxlength="16">
        </div>
        <button class="btn" type="submit">دریافت کد تأیید</button>
    </form>
    <a class="back-link" href="{{ route('storefront.home') }}">بازگشت به فروشگاه</a>
@endsection
