@extends('layouts.storefront')
@section('robots', 'noindex,nofollow')
@section('title', 'حساب کاربری | شهباز')
@section('page-type', 'account')

@section('page-styles')

<style>
/* SHAHBAZ inline styles: account page. */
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
<section class="account-page container section-space"><div class="section-heading"><span class="section-kicker">فضای شخصی</span><h1>حساب کاربری</h1><p>مدیریت اطلاعات و دسترسی‌های حساب شهباز</p></div>
@if(auth()->check())
<div class="account-layout"><aside class="account-sidebar"><div class="account-avatar"><x-icon name="user" /></div><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->mobile }}</span><form action="{{ route('logout') }}" method="POST">@csrf<button class="button button-light button-full" type="submit">خروج از حساب</button></form></aside>
<div class="account-main"><div class="account-notice"><span><x-icon name="shield" /></span><div><strong>حساب تأییدشده</strong><p>شماره موبایل شناسه اصلی حساب کاربری توست.</p></div></div>
<form class="profile-form" action="{{ route('account.profile.update') }}" method="POST">@csrf @method('PUT')<div class="form-heading"><h2>اطلاعات شخصی</h2><p>اطلاعات تماس خود را به‌روز نگه دار.</p></div><div class="form-grid"><label>نام و نام خانوادگی<input type="text" name="name" value="{{ old('name',auth()->user()->name) }}" required maxlength="120"></label><label>شماره موبایل<input type="tel" value="{{ auth()->user()->mobile }}" readonly dir="ltr"><small>شماره اصلی حساب در این بخش قابل تغییر نیست.</small></label><label>ایمیل (اختیاری)<input type="email" name="email" value="{{ old('email',auth()->user()->email) }}" maxlength="254"></label></div><div class="form-actions"><button class="button button-dark" type="submit">ذخیره تغییرات</button></div></form>
<div class="account-shortcuts"><a href="{{ route('cart.index') }}">مشاهده سبد خرید <x-icon name="arrow" /></a><a href="{{ route('wishlist.index') }}">مشاهده علاقه‌مندی‌ها <x-icon name="arrow" /></a></div></div></div>
@else
<div class="account-layout"><aside class="account-sidebar"><div class="account-avatar"><x-icon name="user" /></div><strong>مهمان شهباز</strong><span>برای دسترسی به امکانات حساب وارد شو.</span><a class="button button-dark button-full" href="{{ route('login') }}">ورود به حساب</a><a class="button button-light button-full" href="{{ route('register') }}">ساخت حساب جدید</a></aside><div class="account-main"><form class="profile-form" action="{{ route('account.guest-profile') }}" method="POST">@csrf<div class="form-heading"><h2>ذخیره اطلاعات مهمان</h2><p>می‌توانی اطلاعات تماس خود را روی این مرورگر نگه داری؛ سپس برای ساخت حساب اقدام کنی.</p></div><div class="form-grid"><label>نام و نام خانوادگی<input type="text" name="name" value="{{ old('name',$guestProfile?->name) }}" required maxlength="120"></label><label>شماره موبایل (اختیاری)<input type="tel" name="mobile" value="{{ old('mobile',$guestProfile?->mobile) }}" dir="ltr" maxlength="32"></label><label>ایمیل (اختیاری)<input type="email" name="email" value="{{ old('email',$guestProfile?->email) }}" maxlength="254"></label></div><div class="form-actions"><button class="button button-dark" type="submit">ذخیره اطلاعات</button></div></form></div></div>
@endif
</section>
@endsection
