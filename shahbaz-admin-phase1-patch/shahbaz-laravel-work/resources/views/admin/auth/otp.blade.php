@extends('admin.auth.layout')

@section('title', 'تأیید شماره موبایل')

@section('content')
    <h1>تأیید شماره موبایل</h1>
    <p>کد شش‌رقمی را برای شماره <strong dir="ltr">{{ $mobile }}</strong> وارد کن.</p>
    @if ($developmentOtpEnabled)
        <div class="notice">حالت توسعه فعال است؛ پیامک واقعی ارسال نمی‌شود.</div>
        <div class="dev-code" aria-label="کد آزمایشی">{{ $developmentOtpCode }}</div>
    @endif
    <form method="POST" action="{{ route('admin.login.otp.verify') }}">
        @csrf
        <input type="hidden" name="mobile" value="{{ $mobile }}">
        <div class="field">
            <label for="code">کد تأیید</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" placeholder="------" maxlength="6" minlength="6" required>
        </div>
        <button class="btn" type="submit">تأیید و ادامه</button>
    </form>
    <a class="back-link" href="{{ route('admin.login') }}">تغییر شماره موبایل</a>
@endsection
