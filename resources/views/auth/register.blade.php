@extends('layouts.storefront')
@section('robots', 'noindex,nofollow')
@section('title', 'ثبت‌نام | شهباز')
@section('page-type', 'account')

@section('page-styles')

<style>
/* SHAHBAZ inline styles: registration page. */
@layer pages {
.account-page {
padding-top: 15px;
  padding-bottom: 110px;
}


.account-layout {
display: grid;
  grid-template-columns: 270px minmax(0, 1fr);
  align-items: start;
  gap: 25px;
}
.account-sidebar {
display: flex;
  flex-direction: column;
  align-items: center;
  padding: 28px 20px 20px;
  border: 1px solid var(--line);
  background: rgb(255 255 255 / 55%);
  text-align: center;
}
.account-avatar {
display: grid;
  width: 75px;
  height: 75px;
  margin-bottom: 10px;
  place-items: center;
  border-radius: 50%;
  background: var(--warm-beige);
  color: var(--terracotta);
}
.account-avatar .icon {
width: 33px;
  height: 33px;
}
.account-sidebar>strong {
color: var(--espresso);
  font-size: 14px;
}
.guest-label {
margin-top: 2px;
  color: #858585;
  font-size: 9px;
}
.account-sidebar nav {
display: flex;
  flex-direction: column;
  width: 100%;
  gap: 4px;
  margin-top: 24px;
  padding-top: 17px;
  border-top: 1px solid var(--line);
}
.account-sidebar nav a {
display: flex;
  align-items: center;
  justify-content: space-between;
  min-height: 43px;
  padding: 0 11px;
  color: #747A71;
  font-size: 10px;
  text-align: right;
}
.account-sidebar nav a .icon {
width: 16px;
  height: 16px;
}
.account-sidebar nav a.is-active,
.account-sidebar nav a:hover {
background: var(--surface);
  color: var(--espresso);
}
.account-main {
min-width: 0;
}
.account-notice {
display: flex;
  align-items: flex-start;
  gap: 13px;
  padding: 17px 18px;
  border: 1px solid #D9DAD2;
  background: #F1F1EC;
}
.account-notice>span {
display: grid;
  width: 34px;
  height: 34px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 50%;
  background: var(--warm-beige);
  color: var(--terracotta);
}
.account-notice>span .icon {
width: 18px;
  height: 18px;
}
.account-notice strong {
color: var(--espresso);
  font-size: 11px;
}
.account-notice p {
margin: 2px 0 0;
  color: #747A71;
  font-size: 9px;
  line-height: 2;
}
.profile-form {
margin-top: 18px;
  padding: 24px;
  border: 1px solid var(--line);
  background: rgb(255 255 255 / 58%);
}
.form-heading {
display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 21px;
}
.form-heading h2 {
margin: 0;
  color: var(--espresso);
  font-size: 17px;
}
.form-heading p {
margin: 2px 0 0;
  color: var(--muted);
  font-size: 9px;
}
.form-heading>span {
display: grid;
  width: 38px;
  height: 38px;
  place-items: center;
  background: var(--surface);
  color: var(--terracotta);
}
.form-grid {
display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 15px;
}
.form-grid label {
display: flex;
  flex-direction: column;
  gap: 6px;
  color: #6F746D;
  font-size: 10px;
}
.form-grid input {
width: 100%;
  height: 43px;
  padding: 0 12px;
  border: 1px solid var(--line);
  outline: none;
  background: var(--white);
  color: var(--espresso);
  font-size: 11px;
}
.form-grid input:focus {
border-color: var(--muted-gold);
  box-shadow: 0 0 0 3px rgb(183 165 138 / 10%);
}
.form-grid input::placeholder {
color: #858585;
}
.full-field {
grid-column: 1 / -1;
}
.form-actions {
display: flex;
  align-items: center;
  gap: 14px;
  margin-top: 22px;
}
.form-actions>span {
color: #858585;
  font-size: 9px;
}
.account-shortcuts {
display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-top: 16px;
}
.account-shortcuts a {
display: grid;
  grid-template-columns: 40px 1fr 18px;
  grid-template-rows: auto auto;
  align-items: center;
  gap: 0 10px;
  padding: 15px;
  border: 1px solid var(--line);
  background: rgb(255 255 255 / 55%);
}
.account-shortcuts a>span {
display: grid;
  grid-row: 1 / span 2;
  width: 38px;
  height: 38px;
  place-items: center;
  background: var(--surface);
  color: var(--terracotta);
}
.account-shortcuts a>strong {
align-self: end;
  color: var(--espresso);
  font-size: 10px;
}
.account-shortcuts a>small {
align-self: start;
  color: var(--muted);
  font-size: 8px;
}
.account-shortcuts a>.icon {
grid-column: 3;
  grid-row: 1 / span 2;
  width: 15px;
  height: 15px;
  color: var(--terracotta);
}


@media (max-width: 680px) {
.account-page {
padding-bottom: 75px;
}
.account-layout {
grid-template-columns: 1fr;
    gap: 13px;
}
.account-sidebar {
display: grid;
    grid-template-columns: 54px 1fr;
    grid-template-rows: auto auto;
    align-items: center;
    justify-items: start;
    padding: 13px;
    text-align: right;
}
.account-avatar {
grid-row: 1 / span 2;
    width: 48px;
    height: 48px;
    margin: 0;
}
.account-avatar .icon {
width: 25px;
    height: 25px;
}
.account-sidebar>strong {
align-self: end;
}
.guest-label {
align-self: start;
    margin: 0;
}
.account-sidebar nav {
grid-column: 1 / -1;
    flex-direction: row;
    gap: 4px;
    margin-top: 12px;
    padding-top: 10px;
}
.account-sidebar nav a {
flex: 1;
    justify-content: center;
    min-height: 36px;
    padding: 0 4px;
    font-size: 8px;
}
.account-sidebar nav a .icon {
display: none;
}
.account-notice {
gap: 9px;
    padding: 12px;
}
.account-notice strong {
font-size: 10px;
}
.account-notice p {
font-size: 8px;
}
.profile-form {
padding: 16px 13px;
}
.form-grid {
grid-template-columns: 1fr;
    gap: 12px;
}
.full-field {
grid-column: auto;
}
.form-grid label {
font-size: 9px;
}
.form-grid input {
height: 42px;
    font-size: 10px;
}
.form-actions {
align-items: flex-start;
    flex-direction: column;
    gap: 7px;
}
.form-actions .button {
width: 100%;
}
.account-shortcuts {
grid-template-columns: 1fr;
}
}


@keyframes shahbaz-account-arrive {
  from {
    opacity: 0;
    filter: blur(7px);
    transform: translateY(9px) scale(.99);
  }

  to {
    opacity: 1;
    filter: blur(0);
    transform: translateY(0) scale(1);
  }
}
body[data-page="account"] #page-main.page-motion-enter {
animation: shahbaz-account-arrive .58s cubic-bezier(.22, .68, 0, 1) both;
}
.account-shortcuts a {
transition: box-shadow .28s ease, border-color .28s ease, background-color .28s ease;
}


.auth-page {
display:flex; justify-content:center;
}
.auth-card {
width:min(100%,570px); padding:clamp(22px,5vw,42px); border:1px solid var(--line); background:rgb(255 255 255 / 72%);
}
.auth-card h1 {
margin:8px 0; color:var(--espresso); font-size:27px;
}
.auth-card>p {
color:var(--muted); font-size:11px; line-height:2;
}
.auth-card .profile-form {
padding:0; border:0; background:transparent;
}
.auth-card .form-grid {
grid-template-columns:1fr;
}
.auth-card .button-full {
margin-top:16px;
}
.auth-separator {
display:flex; align-items:center; gap:12px; margin:22px 0; color:var(--muted); font-size:10px;
}
.auth-separator::before,
.auth-separator::after {
content:""; height:1px; flex:1; background:var(--line);
}
.auth-switch {
margin-top:22px; text-align:center;
}
.auth-switch a {
color:var(--terracotta); text-decoration:none;
}
.remember-field {
display:flex; align-items:center; gap:8px; margin-top:12px; color:var(--muted); font-size:11px;
}
.account-sidebar .button {
display:flex; margin-top:10px; justify-content:center; text-decoration:none;
}
.account-sidebar form {
margin-top:12px;
}
.account-sidebar form .button {
width:100%;
}
.account-main .account-notice {
margin-bottom:18px;
}
@media (max-width:760px) {
.auth-card {
padding:22px 17px;
}
}
}
</style>
@endsection

@section('content')
<section class="container section-space auth-page"><div class="auth-card"><span class="section-kicker">به شهباز خوش آمدی</span><h1>ساخت حساب کاربری</h1><p>شماره موبایل شناسه اصلی حساب است؛ ایمیل اختیاری است.</p>
@if(session('otp_notice'))<div class="account-notice" role="status"><span><x-icon name="check" /></span><div><strong>{{ session('otp_notice') }}</strong></div></div><form action="{{ route('auth.register.otp.verify') }}" method="POST" class="profile-form">@csrf<input type="hidden" name="mobile" value="{{ session('otp_mobile') }}"><label>کد تأیید پیامک‌شده<input type="text" name="code" required inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9۰-۹٠-٩]{6}" dir="ltr"></label><button class="button button-dark button-full" type="submit">تأیید شماره و ساخت حساب</button></form><form action="{{ route('auth.register.otp.resend') }}" method="POST" class="profile-form">@csrf<input type="hidden" name="mobile" value="{{ session('otp_mobile') }}"><button class="button button-light button-full" type="submit">ارسال مجدد کد</button></form>
@else
<form class="profile-form" action="{{ route('auth.register.otp.request') }}" method="POST">@csrf<div class="form-grid"><label>نام و نام خانوادگی<input type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="120" autocomplete="name"></label><label>شماره موبایل<input type="tel" name="mobile" value="{{ old('mobile') }}" required dir="ltr" inputmode="tel" autocomplete="tel" placeholder="0912xxxxxxx"></label><label>ایمیل (اختیاری)<input type="email" name="email" value="{{ old('email') }}" maxlength="254" autocomplete="email"></label><label>رمز عبور<input type="password" name="password" required minlength="8" autocomplete="new-password"></label><label>تکرار رمز عبور<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label></div><button class="button button-dark button-full" type="submit">ارسال کد تأیید</button></form>
@endif
<p class="auth-switch">قبلاً ثبت‌نام کرده‌ای؟ <a href="{{ route('login') }}">وارد شو</a></p></div></section>
@endsection
