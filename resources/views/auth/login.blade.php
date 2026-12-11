@extends('layouts.storefront')

@section('robots', 'noindex,nofollow')
@section('title', 'ورود به حساب | شهباز')
@section('page-type', 'account')
@php
    $otpMobile = session('otp_mobile', old('mobile', ''));

    $showOtpScreen = session()->has('otp_notice')
        || $errors->has('code')
        || $errors->has('otp');
@endphp
@section('page-styles')
<style>
@layer pages {

/* =====================================================
   SHAHBAZ AUTHENTICATION
   Premium Olive / Warm Ivory
===================================================== */

.auth-page {
    min-height: 620px;
    padding-top: 35px;
    padding-bottom: 90px;
}

.auth-shell {
    width: min(100%, 1050px);
    min-height: 650px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: .88fr 1.12fr;
    direction: ltr;
    overflow: hidden;
    border: 1px solid #DADDD2;
    background: #F9F8F3;
    box-shadow: 0 25px 80px rgb(42 54 39 / 8%);
    animation: shahbaz-auth-enter .65s ease both;
}

/* BRAND PANEL */

.auth-brand-panel {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
    padding: 46px 42px;
    overflow: hidden;
    background:
        radial-gradient(circle at 10% 85%, rgb(183 193 153 / 15%), transparent 35%),
        linear-gradient(145deg, #354735 0%, #26372D 55%, #202F27 100%);
    color: #F5F4EB;
    direction: ltr;
}

.auth-brand-panel::before,
.auth-brand-panel::after {
    position: absolute;
    content: "";
    pointer-events: none;
    border: 1px solid rgb(231 235 215 / 12%);
    border-radius: 50%;
}

.auth-brand-panel::before {
    width: 390px;
    height: 390px;
    top: 17%;
    left: -190px;
}

.auth-brand-panel::after {
    width: 300px;
    height: 300px;
    top: 25%;
    left: -145px;
}

.brand-top,
.brand-center,
.brand-bottom {
    position: relative;
    z-index: 1;
}

.brand-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.brand-logo {
    color: #F6F5ED;
    font-family: Georgia, serif;
    font-size: 25px;
    font-weight: 600;
    letter-spacing: 5px;
}

.brand-version {
    padding: 7px 10px;
    border: 1px solid rgb(235 235 218 / 20%);
    color: #C4CBB6;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: 1.5px;
}

.brand-center {
    margin-top: 35px;
    margin-bottom: 35px;
}

.brand-overline {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 23px;
    color: #C5CDB8;
    font-family: Arial, sans-serif;
    font-size: 9px;
    letter-spacing: 2.5px;
}

.brand-overline::before {
    width: 27px;
    height: 1px;
    content: "";
    background: #B5BD94;
}

.brand-center h2 {
    margin: 0;
    color: #F7F6EE;
    font-family: Georgia, serif;
    font-size: clamp(35px, 4vw, 49px);
    font-weight: 400;
    line-height: 1.18;
    letter-spacing: -1.5px;
}

.brand-center h2 em {
    color: #C4CCA9;
    font-weight: 400;
}

.brand-description {
    max-width: 285px;
    margin-top: 22px;
    color: #C0C8B8;
    font-family: Arial, sans-serif;
    font-size: 11px;
    line-height: 2;
}

.brand-decoration {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 48px;
}

.brand-decoration span {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border: 1px solid rgb(235 235 218 / 20%);
    border-radius: 50%;
    color: #D4DAC5;
    font-family: Georgia, serif;
    font-size: 13px;
}

.brand-decoration small {
    color: #AEB9A9;
    font-family: Arial, sans-serif;
    font-size: 9px;
    letter-spacing: 1px;
}

.brand-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 17px;
    border-top: 1px solid rgb(235 235 218 / 15%);
    color: #AEB8A6;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: 1.4px;
}

/* MAIN AUTH PANEL */

.auth-content-panel {
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: clamp(30px, 5vw, 65px);
    background:
        radial-gradient(circle at 100% 0%, rgb(226 228 214 / 35%), transparent 32%),
        #F9F8F3;
    direction: rtl;
}

.auth-topline {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 42px;
}

.auth-topline-brand {
    color: #354735;
    font-family: Georgia, serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 2px;
}

.auth-secure-label {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #87917D;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: 1.1px;
}

.auth-secure-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #82966C;
    box-shadow: 0 0 0 4px rgb(130 150 108 / 12%);
}

/* SCREEN TRANSITIONS */

.auth-screen {
    width: 100%;
    animation: shahbaz-screen-enter .4s cubic-bezier(.2, .7, .2, 1) both;
}

.auth-screen[hidden] {
    display: none !important;
}

.auth-screen.is-active {
    display: block;
}

.auth-heading {
    margin-bottom: 29px;
}

.auth-kicker {
    display: block;
    margin-bottom: 11px;
    color: #858F78;
    font-family: Arial, sans-serif;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 2px;
    direction: ltr;
    text-align: right;
}

.auth-heading h1 {
    margin: 0;
    color: #293A2E;
    font-size: clamp(24px, 3vw, 31px);
    font-weight: 700;
    line-height: 1.6;
}

.auth-heading p {
    margin: 8px 0 0;
    color: #84887C;
    font-size: 10px;
    line-height: 2.1;
}

/* FIELDS */

.auth-form {
    width: 100%;
}

.auth-fields {
    display: grid;
    grid-template-columns: 1fr;
    gap: 17px;
}

.auth-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
    color: #56614F;
    font-size: 10px;
    font-weight: 600;
}

.auth-field input {
    width: 100%;
    height: 51px;
    padding: 0 15px;
    border: 1px solid #DDE0D5;
    border-radius: 5px;
    outline: none;
    background: #FFFFFF;
    color: #2C3B30;
    font-family: inherit;
    font-size: 12px;
    font-weight: 400;
    transition: border-color .25s ease, box-shadow .25s ease, background .25s ease;
}

.auth-field input:hover {
    border-color: #BEC7B2;
}

.auth-field input:focus {
    border-color: #788A67;
    background: #FEFEFA;
    box-shadow: 0 0 0 4px rgb(120 138 103 / 10%);
}

.auth-field input::placeholder {
    color: #B2B6AA;
}

.auth-field input[dir="ltr"] {
    text-align: left;
    letter-spacing: .5px;
}

.auth-password-wrap {
    position: relative;
}

.auth-password-wrap input {
    padding-left: 46px;
}

.auth-password-hint {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #A1A897;
    font-family: Arial, sans-serif;
    font-size: 9px;
    letter-spacing: 1px;
    pointer-events: none;
}

/* REMEMBER ME */

.auth-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 17px;
}

.remember-field {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #777F70;
    font-size: 10px;
    cursor: pointer;
}

.remember-field input {
    width: 15px;
    height: 15px;
    accent-color: #596E4E;
    cursor: pointer;
}

.auth-option-note {
    color: #A1A696;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: .8px;
}

/* BUTTONS */

.auth-button {
    position: relative;
    width: 100%;
    min-height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 18px;
    border: 1px solid transparent;
    border-radius: 5px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition:
        background .25s ease,
        color .25s ease,
        border-color .25s ease,
        box-shadow .25s ease,
        transform .25s ease;
}

.auth-button:active {
    transform: translateY(1px) scale(.99);
}

.auth-button-primary {
    margin-top: 22px;
    background: #354735;
    color: #FFFFFF;
    box-shadow: 0 7px 18px rgb(53 71 53 / 13%);
}

.auth-button-primary:hover {
    background: #26372D;
    color: #FFFFFF;
    box-shadow: 0 10px 24px rgb(53 71 53 / 20%);
}

.auth-button-secondary {
    border-color: #354735;
    background: #43583F;
    color: #FFFFFF;
}

.auth-button-secondary:hover {
    border-color: #26372D;
    background: #26372D;
    color: #FFFFFF;
    box-shadow: 0 8px 20px rgb(53 71 53 / 15%);
}

.auth-button-outline {
    margin-top: 13px;
    border-color: #DDE0D5;
    background: transparent;
    color: #5D6A53;
}

.auth-button-outline:hover {
    border-color: #9BA98C;
    background: #F0F1E9;
}

.auth-button:disabled {
    opacity: .48;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.auth-button-arrow {
    font-family: Arial, sans-serif;
    font-size: 15px;
    line-height: 1;
    transition: transform .25s ease;
}

.auth-button:hover .auth-button-arrow {
    transform: translateX(-3px);
}

/* DIVIDER */

.auth-separator {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 25px 0 18px;
    color: #A0A495;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: 1.3px;
}

.auth-separator::before,
.auth-separator::after {
    height: 1px;
    flex: 1;
    content: "";
    background: #E1E3D9;
}

/* FOOTER */

.auth-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    margin-top: 28px;
    color: #909587;
    font-size: 10px;
}

.auth-footer a {
    color: #536B48;
    font-weight: 700;
    text-decoration: none;
    transition: color .2s ease;
}

.auth-footer a:hover {
    color: #293A2E;
}

.auth-bottom-note {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 33px;
    color: #A3A899;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: 1px;
}

/* BACK BUTTON */

.auth-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 23px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #77836D;
    font-family: inherit;
    font-size: 10px;
    cursor: pointer;
    transition: color .2s ease, transform .2s ease;
}

.auth-back:hover {
    color: #354735;
    transform: translateX(3px);
}

.auth-back span {
    font-family: Arial, sans-serif;
    font-size: 16px;
}

/* =====================================================
   OTP PHONE CARD - PREMIUM OLIVE DESIGN
===================================================== */

.otp-phone-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 23px;
    padding: 17px 18px;
    overflow: hidden;
    border: 1px solid #D6DFCD;
    border-radius: 9px;
    background:
        linear-gradient(115deg, rgb(232 237 225 / 95%), rgb(245 246 239 / 98%));
    box-shadow: 0 5px 16px rgb(57 75 49 / 5%);
    animation: otp-card-arrive .45s cubic-bezier(.2, .7, .2, 1) both;
}

.otp-phone-card::before {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    width: 4px;
    content: "";
    background: linear-gradient(180deg, #718665, #354735);
}

.otp-phone-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.otp-phone-info small {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #77856C;
    font-size: 9px;
    font-weight: 500;
}

.otp-phone-info small::before {
    width: 6px;
    height: 6px;
    flex: 0 0 auto;
    content: "";
    border-radius: 50%;
    background: #718665;
    box-shadow: 0 0 0 3px rgb(113 134 101 / 12%);
}

.otp-phone-info strong {
    color: #30432F;
    font-family: Arial, sans-serif;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1.2px;
    direction: ltr;
    text-align: right;
}

.otp-change-number {
    position: relative;
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 35px;
    padding: 0 13px;
    border: 1px solid #C7D2BD;
    border-radius: 6px;
    background: #FFFFFF;
    color: #40583A;
    font-family: inherit;
    font-size: 9px;
    font-weight: 600;
    cursor: pointer;
    transition:
        background .25s ease,
        color .25s ease,
        border-color .25s ease,
        box-shadow .25s ease,
        transform .25s ease;
}

.otp-change-number::before {
    content: "↻";
    font-family: Arial, sans-serif;
    font-size: 13px;
}

.otp-change-number:hover {
    border-color: #536B48;
    background: #354735;
    color: #FFFFFF;
    box-shadow: 0 5px 12px rgb(53 71 53 / 15%);
    transform: translateY(-1px);
}

.otp-change-number:active {
    transform: scale(.97);
}

/* OTP DESCRIPTION */

.otp-description {
    margin: -11px 0 22px;
    color: #858B7D;
    font-size: 10px;
    line-height: 2.1;
}

/* OTP INPUTS */

.otp-inputs {
    display: flex;
    justify-content: center;
    gap: 10px;
    direction: ltr;
    margin: 8px 0 17px;
}

.otp-digit {
    width: 49px;
    height: 54px;
    padding: 0;
    border: 1px solid #D8DED1;
    border-radius: 7px;
    outline: none;
    background: #FFFFFF;
    color: #354735;
    font-family: Arial, sans-serif;
    font-size: 21px;
    font-weight: 600;
    text-align: center;
    direction: ltr;
    transition:
        border-color .2s ease,
        background .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
}

.otp-digit:hover {
    border-color: #A9B69B;
}

.otp-digit:focus {
    border-color: #667E59;
    background: #FBFCF8;
    box-shadow: 0 0 0 4px rgb(102 126 89 / 11%);
    transform: translateY(-2px);
}

.otp-digit.is-filled {
    border-color: #9BAA8D;
    background: #F1F4EA;
}

.otp-error {
    margin: 0 0 12px;
    color: #A34D43;
    font-size: 10px;
    line-height: 1.8;
}

.otp-error:empty {
    display: none;
}

/* COUNTDOWN */

.otp-resend-area {
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid #E1E4DA;
    text-align: center;
}

.otp-timer-text {
    margin-bottom: 12px;
    color: #8A9181;
    font-size: 10px;
}

.otp-timer-text strong {
    display: inline-block;
    min-width: 42px;
    margin-right: 4px;
    color: #536849;
    font-family: Arial, sans-serif;
    font-size: 13px;
    letter-spacing: 1px;
    direction: ltr;
}

.otp-resend-form {
    width: 100%;
}

.otp-resend-button {
    width: 100%;
    min-height: 45px;
    border: 1px solid #D8DED1;
    border-radius: 6px;
    background: #E9EBE3;
    color: #77836D;
    font-family: inherit;
    font-size: 10px;
    font-weight: 600;
    cursor: not-allowed;
    transition: .25s ease;
}

.otp-resend-button.is-ready,
.otp-resend-button:enabled {
    border-color: #354735;
    background: #354735;
    color: #FFFFFF;
    cursor: pointer;
    box-shadow: 0 6px 16px rgb(53 71 53 / 13%);
}

.otp-resend-button:enabled:hover {
    background: #26372D;
    box-shadow: 0 8px 20px rgb(53 71 53 / 18%);
}

/* NOTICES */

.auth-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 19px;
    padding: 12px 13px;
    border: 1px solid #D9E1D1;
    border-radius: 6px;
    background: #F0F4EB;
    color: #536849;
    font-size: 10px;
    line-height: 2;
}

.auth-notice-icon {
    width: 23px;
    height: 23px;
    flex: 0 0 auto;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #DDE7D3;
    color: #4F6A43;
    font-family: Arial, sans-serif;
    font-size: 12px;
}

.auth-error {
    margin-top: 6px;
    color: #A34D43;
    font-size: 9px;
    line-height: 1.8;
}

/* =====================================================
   THREE SECOND LOADING SCREEN
===================================================== */

.auth-loading {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: grid;
    place-items: center;
    padding: 24px;
    background:
        radial-gradient(circle at 50% 35%, rgb(142 158 116 / 18%), transparent 32%),
        linear-gradient(145deg, #354735, #202F27);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity .35s ease, visibility .35s ease;
}

.auth-loading.is-visible {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.auth-loading-content {
    width: min(100%, 340px);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    animation: loader-content-enter .55s ease both;
}

.auth-loading-logo {
    margin-bottom: 37px;
    color: #F4F3E9;
    font-family: Georgia, serif;
    font-size: 29px;
    font-weight: 600;
    letter-spacing: 7px;
}

.auth-loading-mark {
    position: relative;
    width: 82px;
    height: 82px;
    display: grid;
    place-items: center;
    margin-bottom: 30px;
    border: 1px solid rgb(235 239 221 / 20%);
    border-radius: 50%;
}

.auth-loading-mark::before,
.auth-loading-mark::after {
    position: absolute;
    content: "";
    border-radius: 50%;
}

.auth-loading-mark::before {
    inset: 5px;
    border: 2px solid transparent;
    border-top-color: #D2DDBB;
    border-left-color: #D2DDBB;
    animation: auth-loader-spin 1.2s linear infinite;
}

.auth-loading-mark::after {
    inset: 14px;
    border: 1px solid rgb(218 226 198 / 25%);
}

.auth-loading-letter {
    color: #F1F2E6;
    font-family: Georgia, serif;
    font-size: 27px;
    letter-spacing: 1px;
}

.auth-loading-title {
    margin: 0;
    color: #F4F3E9;
    font-size: 15px;
    font-weight: 600;
}

.auth-loading-description {
    margin: 9px 0 25px;
    color: #C4CDB9;
    font-size: 10px;
    line-height: 2;
}

.auth-loading-progress {
    width: 100%;
    height: 3px;
    overflow: hidden;
    border-radius: 10px;
    background: rgb(236 240 222 / 18%);
}

.auth-loading-progress span {
    display: block;
    width: 100%;
    height: 100%;
    border-radius: inherit;
    background: #D4DDBA;
    transform: scaleX(0);
    transform-origin: right;
}

.auth-loading.is-visible .auth-loading-progress span {
    animation: auth-progress-fill 3s linear forwards;
}

.auth-loading-caption {
    margin-top: 15px;
    color: #AEBBA4;
    font-family: Arial, sans-serif;
    font-size: 8px;
    letter-spacing: 2px;
}

/* ANIMATIONS */

@keyframes shahbaz-auth-enter {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes shahbaz-screen-enter {
    from {
        opacity: 0;
        filter: blur(4px);
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        filter: blur(0);
        transform: translateY(0);
    }
}

@keyframes otp-card-arrive {
    from {
        opacity: 0;
        transform: translateY(7px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes auth-loader-spin {
    to {
        transform: rotate(360deg);
    }
}

@keyframes auth-progress-fill {
    to {
        transform: scaleX(1);
    }
}

@keyframes loader-content-enter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */

@media (max-width: 760px) {
    .auth-page {
        min-height: auto;
        padding-top: 10px;
        padding-bottom: 75px;
    }

    .auth-shell {
        grid-template-columns: 1fr;
        min-height: auto;
    }

    .auth-content-panel {
        order: 1;
        padding: 30px clamp(19px, 6vw, 35px) 28px;
    }

    .auth-brand-panel {
        order: 2;
        min-height: 245px;
        padding: 25px 27px;
    }

    .brand-center {
        margin: 27px 0;
    }

    .brand-center h2 {
        font-size: 34px;
    }

    .brand-description {
        max-width: 310px;
        margin-top: 12px;
    }

    .brand-decoration {
        margin-top: 18px;
    }

    .auth-topline {
        margin-bottom: 32px;
    }

    .auth-bottom-note {
        margin-top: 24px;
    }
}

@media (max-width: 420px) {
    .auth-content-panel {
        padding: 25px 17px;
    }

    .auth-topline {
        margin-bottom: 27px;
    }

    .auth-heading h1 {
        font-size: 25px;
    }

    .otp-phone-card {
        padding: 14px 13px;
        gap: 8px;
    }

    .otp-phone-info strong {
        font-size: 13px;
    }

    .otp-change-number {
        min-height: 33px;
        padding: 0 9px;
        font-size: 8px;
    }

    .otp-inputs {
        gap: 7px;
    }

    .otp-digit {
        width: 43px;
        height: 50px;
        font-size: 19px;
    }

    .auth-brand-panel {
        min-height: 225px;
        padding: 23px 20px;
    }

    .brand-logo {
        font-size: 22px;
    }

    .brand-version {
        font-size: 7px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .auth-shell,
    .auth-screen,
    .otp-phone-card,
    .auth-loading-content {
        animation: none !important;
    }

    .auth-button,
    .auth-field input,
    .otp-digit,
    .otp-change-number {
        transition: none !important;
    }

    .auth-loading-mark::before {
        animation-duration: 4s;
    }
}

}
</style>
@endsection

@section('content')
<section class="container section-space auth-page">

    <div
        class="auth-shell"
        data-auth-root
        data-initial-screen="{{ $showOtpScreen ? 'otp' : 'password' }}"
    >

        {{-- BRAND PANEL --}}
        <aside class="auth-brand-panel">

            <div class="brand-top">
                <div class="brand-logo">SHAHBAZ</div>
                <span class="brand-version">MEMBER ACCESS / 01</span>
            </div>

            <div class="brand-center">
                <span class="brand-overline">THE SHAHBAZ EXPERIENCE</span>

                <h2>
                    Less noise.<br>
                    <em>More identity.</em>
                </h2>

                <p class="brand-description">
                    A refined space for your personal style.
                    Welcome back to a world of simplicity,
                    confidence and timeless design.
                </p>

                <div class="brand-decoration">
                    <span>S</span>
                    <small>YOUR STYLE. YOUR STORY.</small>
                </div>
            </div>

            <div class="brand-bottom">
                <span>SHAHBAZ STUDIO</span>
                <span>EST. 2026</span>
            </div>

        </aside>

        {{-- AUTH CONTENT --}}
        <main class="auth-content-panel">

            <div class="auth-topline">
                <span class="auth-topline-brand">SHAHBAZ.</span>

                <span class="auth-secure-label">
                    <span class="auth-secure-dot"></span>
                    SECURE ACCOUNT ACCESS
                </span>
            </div>

            {{-- SCREEN 1: PASSWORD LOGIN --}}
            <section
                class="auth-screen"
                data-auth-screen="password"
                @if($showOtpScreen) hidden @endif
            >

                <div class="auth-heading">
                    <span class="auth-kicker">WELCOME BACK / 01</span>
                    <h1>ورود به شهباز</h1>
                    <p>
                        برای ادامه، وارد حساب کاربری خودت شو.
                        به دنیای شهباز خوش برگشتی.
                    </p>
                </div>

                <form
                    class="auth-form"
                    action="{{ route('auth.login.password') }}"
                    method="POST"
                    data-loading-submit
                >
                    @csrf

                    <div class="auth-fields">

                        <label class="auth-field">
                            شماره موبایل

                            <input
                                type="tel"
                                name="mobile"
                                value="{{ old('mobile', $otpMobile) }}"
                                required
                                dir="ltr"
                                inputmode="tel"
                                autocomplete="tel"
                                placeholder="0912xxxxxxx"
                            >

                            @error('mobile')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="auth-field">
                            رمز عبور

                            <div class="auth-password-wrap">
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="رمز عبور خود را وارد کن"
                                >

                                <span class="auth-password-hint">••••••</span>
                            </div>

                            @error('password')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </label>

                    </div>

                    <div class="auth-options">
                        <label class="remember-field">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                            >
                            مرا به خاطر بسپار
                        </label>

                        <span class="auth-option-note">PRIVATE & SECURE</span>
                    </div>

                    <button class="auth-button auth-button-primary" type="submit">
                        ورود به حساب
                        <span class="auth-button-arrow">←</span>
                    </button>

                </form>

                <div class="auth-separator">
                    <span>OR CONTINUE WITH SMS</span>
                </div>

                <button
                    class="auth-button auth-button-secondary"
                    type="button"
                    data-show-screen="phone"
                >
                    ورود با پیامک
                    <span class="auth-button-arrow">←</span>
                </button>

                <div class="auth-footer">
                    حساب کاربری نداری؟
                    <a href="{{ route('register') }}">ثبت‌نام کن</a>
                </div>

            </section>

            {{-- SCREEN 2: MOBILE NUMBER --}}
            <section
                class="auth-screen"
                data-auth-screen="phone"
                hidden
            >

                <button
                    class="auth-back"
                    type="button"
                    data-show-screen="password"
                >
                    <span>→</span>
                    بازگشت به ورود با رمز عبور
                </button>

                <div class="auth-heading">
                    <span class="auth-kicker">PHONE VERIFICATION / 02</span>
                    <h1>ورود با پیامک</h1>
                    <p>
                        شماره موبایلت رو وارد کن تا کد ورود یک‌بارمصرف
                        برات ارسال بشه.
                    </p>
                </div>

                <form
                    class="auth-form"
                    action="{{ route('auth.login.otp.request') }}"
                    method="POST"
                >
                    @csrf

                    <div class="auth-fields">
                        <label class="auth-field">
                            شماره موبایل

                            <input
                                type="tel"
                                name="mobile"
                                value="{{ old('mobile', $otpMobile) }}"
                                required
                                dir="ltr"
                                inputmode="tel"
                                autocomplete="tel"
                                placeholder="0912xxxxxxx"
                            >

                            @error('mobile')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>

                    <button class="auth-button auth-button-primary" type="submit">
                        ادامه
                        <span class="auth-button-arrow">←</span>
                    </button>

                </form>

                <div class="auth-footer">
                    با ادامه، درخواست ورود امن به حساب خودت رو ثبت می‌کنی.
                </div>

            </section>

            {{-- SCREEN 3: OTP VERIFICATION --}}
            <section
                class="auth-screen"
                data-auth-screen="otp"
                @unless($showOtpScreen) hidden @endunless
            >

                <button
                    class="auth-back"
                    type="button"
                    data-show-screen="phone"
                >
                    <span>→</span>
                    بازگشت
                </button>

                <div class="auth-heading">
                    <span class="auth-kicker">SECURITY CHECK / 03</span>
                    <h1>تأیید شماره موبایل</h1>
                    <p>
                        کد ورود یک‌بارمصرف برای شماره زیر ارسال شده است.
                        کد را در کادرهای زیر وارد کن.
                    </p>
                </div>

                <div class="otp-phone-card">

                    <div class="otp-phone-info">
                        <small>کد ارسال‌شده به این شماره</small>
                        <strong dir="ltr">{{ $otpMobile }}</strong>
                    </div>

                    <button
                        class="otp-change-number"
                        type="button"
                        data-show-screen="phone"
                    >
                        تغییر شماره
                    </button>

                </div>

                @if(session('otp_notice'))
                    <div class="auth-notice" role="status">
                        <span class="auth-notice-icon">✓</span>
                        <span>{{ session('otp_notice') }}</span>
                    </div>
                @endif

                <p class="otp-description">
                    کد ۶ رقمی ارسال‌شده را وارد کن.
                </p>

                <form
                    class="auth-form"
                    action="{{ route('auth.login.otp.verify') }}"
                    method="POST"
                    data-otp-form
                    data-loading-submit
                >
                    @csrf

                    <input
                        type="hidden"
                        name="mobile"
                        value="{{ $otpMobile }}"
                    >

                    <input
                        type="hidden"
                        name="code"
                        value="{{ old('code') }}"
                        data-otp-value
                    >

                    <div class="otp-inputs" dir="ltr">
                        @for($i = 0; $i < 6; $i++)
                            <input
                                class="otp-digit"
                                type="text"
                                inputmode="numeric"
                                maxlength="1"
                                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                aria-label="رقم {{ $i + 1 }} کد تأیید"
                                data-otp-digit
                            >
                        @endfor
                    </div>

                    <div class="otp-error" data-otp-error role="alert">
                        @error('code')
                            {{ $message }}
                        @enderror

                        @error('otp')
                            {{ $message }}
                        @enderror
                    </div>

                    <button
                        class="auth-button auth-button-primary"
                        type="submit"
                    >
                        تأیید کد و ورود
                        <span class="auth-button-arrow">←</span>
                    </button>

                </form>

                {{-- RESEND TIMER --}}
                <div class="otp-resend-area">

                    <div class="otp-timer-text">
                        <span data-otp-timer-label>
                            امکان ارسال مجدد تا
                        </span>

                        <strong data-otp-countdown>02:00</strong>
                    </div>

                    <form
                        action="{{ route('auth.login.otp.request') }}"
                        method="POST"
                        class="otp-resend-form"
                    >
                        @csrf

                        <input
                            type="hidden"
                            name="mobile"
                            value="{{ $otpMobile }}"
                        >

                        <button
                            type="submit"
                            class="otp-resend-button"
                            data-otp-resend
                            disabled
                        >
                            ارسال مجدد کد
                        </button>

                    </form>

                </div>

            </section>

            <div class="auth-bottom-note">
                <span>SHAHBAZ</span>
                <span>·</span>
                <span>DESIGNED WITH CARE</span>
            </div>

        </main>

    </div>

    {{-- FULL SCREEN LOADING --}}
    <div
        class="auth-loading"
        data-auth-loading
        aria-hidden="true"
        role="status"
        aria-live="polite"
    >
        <div class="auth-loading-content">

            <div class="auth-loading-logo">SHAHBAZ</div>

            <div class="auth-loading-mark">
                <span class="auth-loading-letter">S</span>
            </div>

            <h2 class="auth-loading-title">
                در حال ورود به حساب کاربری
            </h2>

            <p class="auth-loading-description">
                در حال آماده‌سازی فضای شخصی تو در شهباز...
            </p>

            <div class="auth-loading-progress">
                <span></span>
            </div>

            <div class="auth-loading-caption">
                YOUR STYLE. YOUR STORY.
            </div>

        </div>
    </div>

</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('[data-auth-root]');

    if (!root) return;

    /* ==========================================
       SCREEN SWITCHING
    ========================================== */

    const screens = Array.from(
        root.querySelectorAll('[data-auth-screen]')
    );

    function showScreen(name) {
        screens.forEach(function (screen) {
            const active = screen.dataset.authScreen === name;

            screen.hidden = !active;
            screen.classList.toggle('is-active', active);
        });

        if (name === 'phone') {
            const phoneInput = root.querySelector(
                '[data-auth-screen="phone"] input[name="mobile"]'
            );

            if (phoneInput) {
                window.setTimeout(function () {
                    phoneInput.focus();
                }, 100);
            }
        }

        if (name === 'otp') {
            const firstDigit = root.querySelector('[data-otp-digit]');

            if (firstDigit) {
                window.setTimeout(function () {
                    firstDigit.focus();
                }, 120);
            }
        }
    }

    root.querySelectorAll('[data-show-screen]').forEach(function (button) {
        button.addEventListener('click', function () {
            showScreen(button.dataset.showScreen);
        });
    });

    showScreen(root.dataset.initialScreen || 'password');


    /* ==========================================
       OTP INPUTS
    ========================================== */

    const otpForm = root.querySelector('[data-otp-form]');
    const otpBoxes = Array.from(
        root.querySelectorAll('[data-otp-digit]')
    );
    const otpHidden = root.querySelector('[data-otp-value]');
    const otpError = root.querySelector('[data-otp-error]');

    function normalizeDigits(value) {
        return String(value || '')
            .replace(/[۰-۹]/g, function (digit) {
                return String('۰۱۲۳۴۵۶۷۸۹'.indexOf(digit));
            })
            .replace(/[٠-٩]/g, function (digit) {
                return String('٠١٢٣٤٥٦٧٨٩'.indexOf(digit));
            })
            .replace(/[^0-9]/g, '');
    }

    function syncOtpValue() {
        if (!otpHidden) return '';

        const value = otpBoxes.map(function (box) {
            return normalizeDigits(box.value).slice(0, 1);
        }).join('');

        otpHidden.value = value;

        otpBoxes.forEach(function (box) {
            box.classList.toggle('is-filled', box.value.length > 0);
        });

        return value;
    }

    function fillOtpFrom(startIndex, value) {
        const digits = normalizeDigits(value).slice(0, 6);

        if (!digits) return;

        digits.split('').forEach(function (digit, offset) {
            const target = otpBoxes[startIndex + offset];

            if (target) {
                target.value = digit;
            }
        });

        syncOtpValue();

        const nextIndex = Math.min(
            startIndex + digits.length,
            otpBoxes.length - 1
        );

        if (otpBoxes[nextIndex]) {
            otpBoxes[nextIndex].focus();
        }
    }

    otpBoxes.forEach(function (box, index) {

        box.addEventListener('input', function () {
            const digits = normalizeDigits(box.value);

            box.value = '';

            if (digits.length > 1) {
                fillOtpFrom(index, digits);
                return;
            }

            if (digits.length === 1) {
                box.value = digits;
                syncOtpValue();

                if (otpBoxes[index + 1]) {
                    otpBoxes[index + 1].focus();
                }
            } else {
                syncOtpValue();
            }
        });

        box.addEventListener('keydown', function (event) {

            if (
                event.key === 'Backspace' &&
                box.value === '' &&
                otpBoxes[index - 1]
            ) {
                otpBoxes[index - 1].focus();
                otpBoxes[index - 1].value = '';
                syncOtpValue();
            }

            if (
                event.key === 'ArrowLeft' &&
                otpBoxes[index + 1]
            ) {
                otpBoxes[index + 1].focus();
            }

            if (
                event.key === 'ArrowRight' &&
                otpBoxes[index - 1]
            ) {
                otpBoxes[index - 1].focus();
            }
        });

        box.addEventListener('paste', function (event) {
            event.preventDefault();

            const pastedText = (
                event.clipboardData ||
                window.clipboardData
            ).getData('text');

            fillOtpFrom(index, pastedText);
        });

    });

    /* Restore previously entered code after validation errors. */

    if (otpHidden && otpHidden.value) {
        fillOtpFrom(0, otpHidden.value);
    }

    if (otpForm) {
        otpForm.addEventListener('submit', function (event) {
            const value = syncOtpValue();

            if (value.length !== 6) {
                event.preventDefault();

                if (otpError) {
                    otpError.textContent =
                        'لطفاً هر ۶ رقم کد تأیید را وارد کن.';
                }

                const firstEmpty = otpBoxes.find(function (box) {
                    return box.value === '';
                });

                if (firstEmpty) {
                    firstEmpty.focus();
                }

                return;
            }

            if (otpError) {
                otpError.textContent = '';
            }
        });
    }


    /* ==========================================
       THREE SECOND LOADING BEFORE LOGIN SUBMIT
    ========================================== */

    const loadingLayer = document.querySelector('[data-auth-loading]');
    const loadingForms = root.querySelectorAll('[data-loading-submit]');

    let loginSubmitting = false;

    loadingForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {

            if (loginSubmitting) {
                event.preventDefault();
                return;
            }

            if (form === otpForm) {
                const code = syncOtpValue();

                if (code.length !== 6) {
                    return;
                }
            }

            event.preventDefault();
            loginSubmitting = true;

            if (loadingLayer) {
                loadingLayer.classList.add('is-visible');
                loadingLayer.setAttribute('aria-hidden', 'false');
            }

            document.body.style.overflow = 'hidden';

            const submitButton = event.submitter;

            if (submitButton) {
                submitButton.disabled = true;
            }

            window.setTimeout(function () {
                HTMLFormElement.prototype.submit.call(form);
            }, 1900);
        });
    });


    /* ==========================================
       TWO MINUTE RESEND COUNTDOWN
    ========================================== */

    const countdown = root.querySelector('[data-otp-countdown]');
    const timerLabel = root.querySelector('[data-otp-timer-label]');
    const resendButton = root.querySelector('[data-otp-resend]');

    if (countdown && resendButton) {
        let remainingSeconds = 120;

        resendButton.disabled = true;

        function updateCountdown() {
            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;

            countdown.textContent =
                String(minutes).padStart(2, '0') +
                ':' +
                String(seconds).padStart(2, '0');

            if (remainingSeconds <= 0) {
                resendButton.disabled = false;
                resendButton.classList.add('is-ready');

                countdown.textContent = '00:00';

                if (timerLabel) {
                    timerLabel.textContent =
                        'اکنون می‌توانی کد جدید درخواست کنی';
                }

                return;
            }

            resendButton.disabled = true;
            resendButton.classList.remove('is-ready');

            remainingSeconds--;
            window.setTimeout(updateCountdown, 1000);
        }

        updateCountdown();
    }


    /* ==========================================
       RESEND FORM PROTECTION
    ========================================== */

    const resendForm = root.querySelector('.otp-resend-form');

    if (resendForm && resendButton) {
        resendForm.addEventListener('submit', function (event) {
            if (resendButton.disabled) {
                event.preventDefault();
                return;
            }

            resendButton.disabled = true;
            resendButton.textContent = 'در حال ارسال درخواست...';
        });
    }

});
</script>
@endpush
