
@extends('layouts.storefront')

@section('robots', 'noindex,nofollow')
@section('title', 'حساب کاربری | شهباز')
@section('page-type', 'account')

@section('page-styles')
<style>
@layer pages {

/* =========================================
   SHAHBAZ ACCOUNT
   Premium Account Dashboard
========================================= */

.account-page {
    --account-olive: #354638;
    --account-olive-dark: #29392D;
    --account-olive-soft: #E9EEE7;
    --account-cream: #F5F2E9;
    --account-white: #FFFEFA;
    --account-text: #292D25;
    --account-muted: #777D72;
    --account-line: #E8E6DD;
    --account-gold: #B7A58A;

    padding-top: 28px;
    padding-bottom: 105px;
    color: var(--account-text);
}

/* =========================================
   PAGE HEADER
========================================= */

.account-page > .section-heading {
    margin-bottom: 26px;
    text-align: right;
}

.account-page > .section-heading .section-kicker {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    margin-bottom: 9px;

    color: var(--account-olive);
    font-size: 11px;
    font-weight: 750;
}

.account-page > .section-heading h1 {
    margin: 0;

    color: var(--account-text);
    font-size: clamp(23px, 3vw, 30px);
    font-weight: 850;
    letter-spacing: -.6px;
}

.account-page > .section-heading p {
    margin: 8px 0 0;

    color: var(--account-muted);
    font-size: 11px;
    line-height: 2;
}


/* =========================================
   MAIN LAYOUT
========================================= */

.account-layout {
    display: grid;
    grid-template-columns: 275px minmax(0, 1fr);
    align-items: start;
    gap: 22px;
}

.account-sidebar,
.profile-form,
.account-shortcuts a {
    border: 1px solid var(--account-line);
    border-radius: 18px;

    background: var(--account-white);

    box-shadow: 0 5px 22px rgb(41 45 37 / 3%);
}

.account-main {
    min-width: 0;
}


/* =========================================
   PROFILE SIDEBAR
========================================= */

.account-sidebar {
    position: relative;

    display: flex;
    flex-direction: column;
    align-items: center;

    overflow: hidden;

    padding: 27px 20px 20px;

    text-align: center;
}

.account-sidebar::before {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;

    height: 4px;

    background: var(--account-olive);

    content: "";
}

.account-avatar {
    display: grid;

    width: 76px;
    height: 76px;

    margin-bottom: 13px;

    place-items: center;

    border: 5px solid #F4F5EF;
    border-radius: 50%;

    background: var(--account-olive-soft);
    color: var(--account-olive);
}

.account-avatar .icon {
    width: 32px;
    height: 32px;

    stroke-width: 1.7;
}

.account-sidebar > strong {
    color: var(--account-text);

    font-size: 14px;
    font-weight: 800;
}

.account-sidebar > span:not(.account-avatar) {
    margin-top: 6px;

    color: var(--account-muted);

    font-size: 10px;
    line-height: 1.9;

    overflow-wrap: anywhere;
}


/* Sidebar Buttons */

.account-sidebar > .button,
.account-sidebar form .button {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    min-height: 43px;

    margin-top: 11px;
    padding: 0 14px;

    border-radius: 11px;

    font-family: inherit;
    font-size: 10px;
    font-weight: 750;

    text-decoration: none;
    cursor: pointer;

    transition:
        background .2s ease,
        color .2s ease,
        transform .2s ease,
        box-shadow .2s ease;
}

.account-sidebar .button-dark {
    border: 1px solid var(--account-olive);

    background: var(--account-olive);
    color: #FFFFFF;
}

.account-sidebar .button-dark:hover {
    background: var(--account-olive-dark);

    box-shadow: 0 5px 13px rgb(53 70 56 / 15%);
}

.account-sidebar .button-light {
    border: 1px solid var(--account-line);

    background: #F8F7F2;
    color: var(--account-text);
}

.account-sidebar .button-light:hover {
    border-color: #C9D1C3;

    background: var(--account-olive-soft);
}

.account-sidebar .button:active {
    transform: scale(.98);
}

.account-sidebar form {
    width: 100%;
    margin: 0;
}


/* =========================================
   ACCOUNT NOTICE
========================================= */

.account-notice {
    display: flex;
    align-items: center;
    gap: 13px;

    margin-bottom: 17px;
    padding: 15px 17px;

    border: 1px solid #DDE4D8;
    border-right: 4px solid var(--account-olive);
    border-radius: 14px;

    background: #F1F4EE;
}

.account-notice > span {
    display: grid;

    width: 39px;
    height: 39px;

    flex: 0 0 auto;

    place-items: center;

    border-radius: 12px;

    background: #E1E9DE;
    color: var(--account-olive);
}

.account-notice > span .icon {
    width: 19px;
    height: 19px;
}

.account-notice strong {
    display: block;

    color: var(--account-olive-dark);

    font-size: 11px;
    font-weight: 800;
}

.account-notice p {
    margin: 4px 0 0;

    color: #687265;

    font-size: 9px;
    line-height: 1.9;
}


/* =========================================
   PROFILE FORM
========================================= */

.profile-form {
    margin-top: 0;
    padding: 25px;
}

.form-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;

    margin-bottom: 24px;
    padding-bottom: 18px;

    border-bottom: 1px solid var(--account-line);
}

.form-heading h2 {
    margin: 0;

    color: var(--account-text);

    font-size: 16px;
    font-weight: 850;
}

.form-heading p {
    margin: 6px 0 0;

    color: var(--account-muted);

    font-size: 10px;
    line-height: 1.9;
}

.form-heading > span {
    display: grid;

    width: 43px;
    height: 43px;

    flex: 0 0 auto;

    place-items: center;

    border: 1px solid #E2E8DE;
    border-radius: 13px;

    background: var(--account-olive-soft);
    color: var(--account-olive);
}

.form-heading > span .icon {
    width: 20px;
    height: 20px;
}


/* Form Grid */

.form-grid {
    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.form-grid label {
    display: flex;
    flex-direction: column;
    gap: 8px;

    color: #555D52;

    font-size: 10px;
    font-weight: 700;
}

.form-grid input {
    width: 100%;
    height: 46px;
    min-width: 0;

    padding: 0 13px;

    border: 1px solid #E4E5DD;
    border-radius: 11px;

    outline: none;

    background: #FAF9F5;
    color: var(--account-text);

    font-family: inherit;
    font-size: 11px;

    transition:
        border-color .2s ease,
        background .2s ease,
        box-shadow .2s ease;
}

.form-grid input:hover {
    border-color: #CDD5C9;
}

.form-grid input:focus {
    border-color: var(--account-olive);

    background: #FFFFFF;

    box-shadow: 0 0 0 3px rgb(53 70 56 / 9%);
}

.form-grid input::placeholder {
    color: #A1A49B;
}

.form-grid input[readonly] {
    background: #F0F0EA;
    color: #777D72;

    cursor: not-allowed;
}

.form-grid label small {
    color: var(--account-muted);

    font-size: 9px;
    line-height: 1.8;
}

.full-field {
    grid-column: 1 / -1;
}


/* =========================================
   FORM ACTIONS
========================================= */

.form-actions {
    display: flex;
    align-items: center;
    gap: 12px;

    margin-top: 24px;
}

.form-actions .button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 155px;
    min-height: 44px;

    padding: 0 23px;

    border: 1px solid var(--account-olive);
    border-radius: 11px;

    background: var(--account-olive);
    color: #FFFFFF;

    font-family: inherit;
    font-size: 10px;
    font-weight: 800;

    cursor: pointer;

    transition:
        background .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
}

.form-actions .button:hover {
    background: var(--account-olive-dark);

    box-shadow: 0 5px 15px rgb(53 70 56 / 15%);
}

.form-actions .button:active {
    transform: scale(.98);
}


/* =========================================
   SHORTCUT CARDS
========================================= */

.account-shortcuts {
    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;

    margin-top: 16px;
}

.account-shortcuts a {
    display: flex;

    min-width: 0;
    min-height: 82px;

    align-items: center;
    gap: 12px;

    padding: 14px;

    color: var(--account-text);
    text-decoration: none;

    transition:
        border-color .2s ease,
        background .2s ease,
        transform .2s ease,
        box-shadow .2s ease;
}

.account-shortcuts a:hover {
    border-color: #C9D5C5;

    background: #FCFCF8;

    box-shadow: 0 7px 20px rgb(41 45 37 / 6%);

    transform: translateY(-2px);
}

.account-shortcuts .shortcut-icon {
    display: grid;

    width: 43px;
    height: 43px;

    flex: 0 0 auto;

    place-items: center;

    border-radius: 13px;

    background: var(--account-olive-soft);
    color: var(--account-olive);
}

.account-shortcuts .shortcut-icon .icon {
    width: 21px;
    height: 21px;
}

.account-shortcuts .shortcut-copy {
    display: flex;

    min-width: 0;
    flex: 1;

    flex-direction: column;
    gap: 5px;
}

.account-shortcuts .shortcut-copy strong {
    color: var(--account-text);

    font-size: 10px;
    font-weight: 800;
}

.account-shortcuts .shortcut-copy small {
    color: var(--account-muted);

    font-size: 9px;
    line-height: 1.7;
}

.account-shortcuts a > .icon {
    width: 17px;
    height: 17px;

    flex: 0 0 auto;

    color: var(--account-olive);
}


/* =========================================
   AUTH COMPONENTS
========================================= */

.auth-page {
    display: flex;
    justify-content: center;

    padding: 15px 0 50px;
}

.auth-card {
    width: min(100%, 570px);

    padding: clamp(22px, 5vw, 42px);

    border: 1px solid #E8E6DD;
    border-radius: 22px;

    background: #FFFEFA;

    box-shadow: 0 10px 35px rgb(41 45 37 / 5%);
}

.auth-card h1 {
    margin: 8px 0;

    color: #292D25;

    font-size: 25px;
    font-weight: 850;
}

.auth-card > p {
    color: #777D72;

    font-size: 11px;
    line-height: 2;
}

.auth-card .profile-form {
    padding: 0;

    border: 0;
    border-radius: 0;

    background: transparent;
    box-shadow: none;
}

.auth-card .form-grid {
    grid-template-columns: 1fr;
}

.auth-card .button-full {
    width: 100%;
    margin-top: 16px;
}

.auth-separator {
    display: flex;
    align-items: center;
    gap: 12px;

    margin: 22px 0;

    color: #777D72;
    font-size: 10px;
}

.auth-separator::before,
.auth-separator::after {
    content: "";

    height: 1px;
    flex: 1;

    background: #E8E6DD;
}

.auth-switch {
    margin-top: 22px;

    text-align: center;
    font-size: 11px;
}

.auth-switch a {
    color: #354638;

    font-weight: 800;
    text-decoration: none;
}

.remember-field {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-top: 12px;

    color: #777D72;
    font-size: 11px;
}


/* =========================================
   ACCESSIBILITY
========================================= */

.account-page a:focus-visible,
.account-page button:focus-visible,
.account-page input:focus-visible {
    outline: 2px solid var(--account-olive);
    outline-offset: 3px;
}


/* =========================================
   RESPONSIVE - TABLET
========================================= */

@media (max-width: 900px) {

    .account-layout {
        grid-template-columns: 235px minmax(0, 1fr);
        gap: 15px;
    }

    .profile-form {
        padding: 20px;
    }
}


/* =========================================
   RESPONSIVE - MOBILE
========================================= */

@media (max-width: 680px) {

    .account-page {
        padding-top: 17px;
        padding-bottom: 100px;
    }

    .account-page > .section-heading {
        margin-bottom: 17px;
    }

    .account-page > .section-heading h1 {
        font-size: 22px;
    }

    .account-page > .section-heading p {
        font-size: 10px;
    }

    .account-layout {
        grid-template-columns: 1fr;
        gap: 13px;
    }


    /* Mobile Profile */

    .account-sidebar {
        display: grid;

        grid-template-columns: 55px minmax(0, 1fr);
        grid-template-rows: auto auto;

        align-items: center;
        justify-items: start;

        padding: 14px;

        border-radius: 16px;

        text-align: right;
    }

    .account-sidebar::before {
        height: 3px;
    }

    .account-avatar {
        grid-column: 1;
        grid-row: 1 / span 2;

        width: 49px;
        height: 49px;

        margin: 0;

        border-width: 3px;
    }

    .account-avatar .icon {
        width: 23px;
        height: 23px;
    }

    .account-sidebar > strong {
        grid-column: 2;
        grid-row: 1;

        align-self: end;

        font-size: 12px;
    }

    .account-sidebar > span:not(.account-avatar) {
        grid-column: 2;
        grid-row: 2;

        align-self: start;

        margin-top: 3px;

        font-size: 9px;
    }

    .account-sidebar > a.button {
        grid-column: 1 / -1;

        margin-top: 13px;

        font-size: 9px;
    }

    .account-sidebar form {
        grid-column: 1 / -1;

        margin-top: 12px;
    }

    .account-sidebar form .button {
        margin-top: 0;
    }


    /* Mobile Notice */

    .account-notice {
        gap: 10px;

        padding: 12px;

        border-radius: 12px;
    }

    .account-notice > span {
        width: 34px;
        height: 34px;

        border-radius: 10px;
    }

    .account-notice strong {
        font-size: 10px;
    }

    .account-notice p {
        font-size: 9px;
    }


    /* Mobile Form */

    .profile-form {
        padding: 18px 14px;

        border-radius: 16px;
    }

    .form-heading {
        margin-bottom: 18px;
        padding-bottom: 14px;
    }

    .form-heading h2 {
        font-size: 14px;
    }

    .form-heading p {
        font-size: 9px;
    }

    .form-heading > span {
        width: 37px;
        height: 37px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .full-field {
        grid-column: auto;
    }

    .form-grid label {
        font-size: 10px;
    }

    .form-grid input {
        height: 44px;
        font-size: 11px;
    }

    .form-actions {
        margin-top: 19px;
    }

    .form-actions .button {
        width: 100%;
    }


    /* Mobile Shortcuts */

    .account-shortcuts {
        grid-template-columns: 1fr;
        gap: 10px;

        margin-top: 12px;
    }

    .account-shortcuts a {
        min-height: 71px;

        padding: 12px;

        border-radius: 14px;
    }

    .account-shortcuts .shortcut-icon {
        width: 39px;
        height: 39px;
    }


    /* Mobile Auth */

    .auth-page {
        padding-top: 10px;
    }

    .auth-card {
        padding: 21px 16px;

        border-radius: 17px;
    }
}


/* =========================================
   REDUCED MOTION
========================================= */

@media (prefers-reduced-motion: reduce) {

    .account-page *,
    .account-page *::before,
    .account-page *::after {
        transition: none !important;
        animation: none !important;
    }
}

}
</style>
@endsection


@section('content')

<section class="account-page container section-space">

    {{-- Page Heading --}}
    <div class="section-heading">
        <span class="section-kicker">فضای شخصی</span>

        <h3>حساب کاربری</h3>

      
    </div>


    {{-- =====================================
         AUTHENTICATED USER
    ====================================== --}}

    @if(auth()->check())

        <div class="account-layout">

            {{-- Profile Sidebar --}}
            <aside class="account-sidebar">

                <div class="account-avatar">
                    <x-icon name="user" />
                </div>

                <strong>
                    {{ auth()->user()->name }}
                </strong>

                <span dir="ltr">
                    {{ auth()->user()->mobile }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        class="button button-light button-full"
                        type="submit"
                    >
                        خروج از حساب
                    </button>
                </form>

            </aside>


            {{-- Main Content --}}
            <div class="account-main">

                {{-- Account Notice --}}
                <div class="account-notice">

                    <span>
                        <x-icon name="shield" />
                    </span>

                    <div>
                        <strong>حساب تأییدشده</strong>

                        <p>
                            شماره موبایل شناسه اصلی حساب کاربری توست.
                        </p>
                    </div>

                </div>


                {{-- Profile Form --}}
                <form
                    class="profile-form"
                    action="{{ route('account.profile.update') }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    <div class="form-heading">

                        <div>
                            <h2>اطلاعات شخصی</h2>

                            <p>
                                اطلاعات تماس خود را به‌روز نگه دار.
                            </p>
                        </div>

                        <span>
                            <x-icon name="user" />
                        </span>

                    </div>


                    <div class="form-grid">

                        {{-- Full Name --}}
                        <label>
                            نام و نام خانوادگی

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', auth()->user()->name) }}"
                                autocomplete="name"
                                required
                                maxlength="120"
                            >
                        </label>


                        {{-- Mobile --}}
                        <label>
                            شماره موبایل

                            <input
                                type="tel"
                                value="{{ auth()->user()->mobile }}"
                                readonly
                                dir="ltr"
                                autocomplete="tel"
                            >

                            <small>
                                شماره اصلی حساب در این بخش قابل تغییر نیست.
                            </small>
                        </label>


                        {{-- Email --}}
                        <label>
                            ایمیل (اختیاری)

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', auth()->user()->email) }}"
                                autocomplete="email"
                                maxlength="254"
                            >
                        </label>

                    </div>


                    <div class="form-actions">

                        <button
                            class="button button-dark"
                            type="submit"
                        >
                            ذخیره تغییرات
                        </button>

                    </div>

                </form>


                {{-- Account Shortcuts --}}
                <div class="account-shortcuts">

                    <a href="{{ route('cart.index') }}">

                        <span class="shortcut-icon">
                            <x-icon name="shopping-bag" />
                        </span>

                        <span class="shortcut-copy">
                            <strong>سبد خرید من</strong>

                            <small>
                                مشاهده محصولات انتخاب‌شده
                            </small>
                        </span>

                        <x-icon name="arrow" />

                    </a>


                    <a href="{{ route('wishlist.index') }}">

                        <span class="shortcut-icon">
                            <x-icon name="heart" />
                        </span>

                        <span class="shortcut-copy">
                            <strong>علاقه‌مندی‌های من</strong>

                            <small>
                                محصولات مورد علاقه شما
                            </small>
                        </span>

                        <x-icon name="arrow" />

                    </a>

                </div>

            </div>

        </div>


    {{-- =====================================
         GUEST USER
    ====================================== --}}

    @else

        <div class="account-layout">

            {{-- Guest Sidebar --}}
            <aside class="account-sidebar">

                <div class="account-avatar">
                    <x-icon name="user" />
                </div>

                <strong>مهمان شهباز</strong>

                <span>
                    برای دسترسی به امکانات حساب وارد شو.
                </span>

                <a
                    class="button button-dark button-full"
                    href="{{ route('login') }}"
                >
                    ورود به حساب
                </a>

                <a
                    class="button button-light button-full"
                    href="{{ route('register') }}"
                >
                    ساخت حساب جدید
                </a>

            </aside>


            {{-- Guest Main Content --}}
            <div class="account-main">

                <form
                    class="profile-form"
                    action="{{ route('account.guest-profile') }}"
                    method="POST"
                >

                    @csrf

                    <div class="form-heading">

                        <div>
                            <h2>ذخیره اطلاعات مهمان</h2>

                            <p>
                                می‌توانی اطلاعات تماس خود را روی این مرورگر نگه داری؛
                                سپس برای ساخت حساب اقدام کنی.
                            </p>
                        </div>

                        <span>
                            <x-icon name="user" />
                        </span>

                    </div>


                    <div class="form-grid">

                        {{-- Full Name --}}
                        <label>
                            نام و نام خانوادگی

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $guestProfile?->name) }}"
                                autocomplete="name"
                                required
                                maxlength="120"
                            >
                        </label>


                        {{-- Mobile --}}
                        <label>
                            شماره موبایل (اختیاری)

                            <input
                                type="tel"
                                name="mobile"
                                value="{{ old('mobile', $guestProfile?->mobile) }}"
                                dir="ltr"
                                autocomplete="tel"
                                maxlength="32"
                            >
                        </label>


                        {{-- Email --}}
                        <label>
                            ایمیل (اختیاری)

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $guestProfile?->email) }}"
                                autocomplete="email"
                                maxlength="254"
                            >
                        </label>

                    </div>


                    <div class="form-actions">

                        <button
                            class="button button-dark"
                            type="submit"
                        >
                            ذخیره اطلاعات
                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endif

</section>

@endsection

