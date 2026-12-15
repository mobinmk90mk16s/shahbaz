<!doctype html>
<html lang="fa" dir="rtl">
<head>
    @php
        $defaultSeoTitle = \App\Models\StoreSetting::getValue(
            'seo.title',
            'شهباز | فروشگاه اینترنتی پوشاک'
        );
        $defaultSeoDescription = \App\Models\StoreSetting::getValue(
            'seo.description',
            'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.'
        );
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <meta name="theme-color" content="#F7F8F3">
    <meta name="description" content="@yield('description', $defaultSeoDescription)">
    <meta name="robots" content="@yield('robots', 'index,follow')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="شهباز">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $defaultSeoTitle)">
    <meta property="og:description" content="@yield('description', 'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.')">
    <meta property="og:image" content="{{ asset('assets/images/shahbaz-hero-banner.png') }}">

    <meta name="twitter:card" content="summary_large_image">

    <title>@yield('title', 'شهباز | فروشگاه اینترنتی پوشاک')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap">

    @stack('head')

    <style>
        /* =========================================================
           SHAHBAZ — DESIGN SYSTEM
           Warm ivory / Olive green / Natural sand
        ========================================================= */

        :root {
            color-scheme: light;

            /* Brand colors */
            --olive-950: #202B22;
            --olive-900: #29372B;
            --olive-800: #354638;
            --olive-700: #435A45;
            --olive-600: #586F57;
            --olive-500: #71836C;
            --olive-100: #E8EDE5;
            --olive-50: #F1F4EE;

            --sand-700: #95846B;
            --sand-600: #A89578;
            --sand-500: #B7A58A;
            --sand-300: #D8CCB8;
            --sand-200: #E7DFD1;
            --sand-100: #F2EDE4;

            /* Surfaces */
            --ivory: #F7F8F3;
            --paper: #FBFCF8;
            --white: #FFFFFF;
            --surface: #F0F2EC;
            --surface-strong: #E9EDE5;
            --surface-olive: #E8EDE5;

            /* Text */
            --text: #252D26;
            --text-strong: #1F2821;
            --muted: #737B72;
            --muted-light: #969D93;
            --placeholder: #A4AAA1;

            /* Borders */
            --line: #E3E7DE;
            --line-strong: #D5DCCF;

            /* Status */
            --success: #47734F;
            --success-bg: #EDF5ED;
            --warning: #A47A37;
            --warning-bg: #FAF3E6;
            --danger: #A84F49;
            --danger-bg: #FAEFED;
            --info: #52718A;
            --info-bg: #EDF3F7;

            /* Compatibility with existing page styles */
            --espresso: var(--text-strong);
            --terracotta: var(--olive-800);
            --warm-beige: var(--sand-500);
            --muted-gold: var(--sand-500);
            --olive: var(--olive-800);
            --khaki: var(--sand-500);
            --footer-text: rgba(247, 248, 243, .92);
            --footer-muted: rgba(247, 248, 243, .68);
            --divider: rgba(183, 165, 138, .32);
            --slot-border: rgba(183, 165, 138, .42);

            /* Typography */
            --font: "Vazirmatn", Tahoma, Arial, sans-serif;
            --font-size-xs: 10px;
            --font-size-sm: 12px;
            --font-size-md: 14px;
            --font-size-lg: 17px;

            /* Layout */
            --container: 1280px;
            --header-height: 76px;
            --footer-height: 231px;
            --mobile-nav-height: 68px;

            /* Radius */
            --radius-xs: 6px;
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 22px;
            --radius-xl: 30px;
            --radius-pill: 999px;

            /* Shadows */
            --shadow-xs: 0 2px 8px rgb(32 43 34 / 4%);
            --shadow-sm: 0 5px 18px rgb(32 43 34 / 6%);
            --shadow-md: 0 12px 32px rgb(32 43 34 / 9%);
            --shadow-lg: 0 22px 60px rgb(32 43 34 / 12%);

            /* Motion */
            --ease: 220ms cubic-bezier(.2, .7, .2, 1);
            --ease-slow: 380ms cubic-bezier(.2, .7, .2, 1);
        }


        /* =========================================================
           RESET & GLOBAL
        ========================================================= */

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            min-width: 320px;
            scroll-behavior: smooth;
            scroll-padding-top: 110px;
            scrollbar-color: #C4CCBD var(--ivory);
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background: var(--ivory);
            color: var(--text);
            font-family: var(--font);
            font-size: var(--font-size-md);
            line-height: 1.9;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        body.lock-scroll,
        body.inventory-modal-open {
            overflow: hidden;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        button {
            color: inherit;
        }

        button:disabled,
        .button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        svg.icon {
            display: block;
            flex: 0 0 auto;
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.65;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        ::selection {
            background: rgb(88 111 87 / 20%);
            color: var(--olive-950);
        }

        :focus-visible {
            outline: 3px solid rgb(88 111 87 / 55%);
            outline-offset: 3px;
        }

        [hidden] {
            display: none !important;
        }

        #page-main {
            min-height: 55vh;
        }

        .container {
            width: min(calc(100% - 64px), var(--container));
            margin-inline: auto;
        }

        .section-space {
            padding-block: 104px;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .skip-link {
            position: fixed;
            z-index: 10000;
            top: 12px;
            right: 12px;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            background: var(--olive-900);
            color: var(--white);
            box-shadow: var(--shadow-md);
            transform: translateY(-160%);
            transition: transform var(--ease);
        }

        .skip-link:focus {
            transform: translateY(0);
        }

        .page-loading {
            display: grid;
            min-height: 280px;
            padding: 60px 20px;
            place-items: center;
            color: var(--muted);
            text-align: center;
        }

        .noscript-note {
            margin: 0;
            padding: 14px;
            background: var(--warning-bg);
            color: var(--text);
            text-align: center;
        }


        /* =========================================================
           BRAND & ICON BUTTONS
        ========================================================= */

        .brand {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 10px;
            color: var(--olive-900);
        }

        .action-icon-wrap {
            position: relative;
            display: inline-grid;
            place-items: center;
        }

        .action-icon-wrap > .icon {
            width: 20px;
            height: 20px;
        }

        .tiny-count,
        .cart-count {
            position: absolute;
            top: -6px;
            left: -8px;
            display: grid;
            min-width: 18px;
            height: 18px;
            padding-inline: 4px;
            place-items: center;
            border: 2px solid var(--ivory);
            border-radius: var(--radius-pill);
            background: var(--olive-800);
            color: var(--white);
            font-size: 9px;
            line-height: 1;
            font-weight: 700;
        }

        .icon-button {
            display: inline-grid;
            width: 42px;
            height: 42px;
            padding: 9px;
            place-items: center;
            border: 1px solid transparent;
            border-radius: 50%;
            background: transparent;
            color: var(--olive-900);
            cursor: pointer;
            transition:
                background var(--ease),
                color var(--ease),
                border-color var(--ease),
                transform var(--ease);
        }

        .icon-button:hover {
            border-color: var(--line);
            background: var(--olive-50);
            color: var(--olive-700);
        }

        .icon-button:active {
            transform: scale(.94);
        }


        /* =========================================================
           BUTTON SYSTEM
        ========================================================= */

        .button {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 22px;
            border: 1px solid transparent;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition:
                color var(--ease),
                background var(--ease),
                border-color var(--ease),
                box-shadow var(--ease),
                transform var(--ease);
        }

        .button:hover {
            transform: translateY(-2px);
        }

        .button:active {
            transform: translateY(0) scale(.98);
        }

        .button .icon {
            width: 17px;
            height: 17px;
        }

        .button-dark {
            background: var(--olive-800);
            color: var(--white);
            box-shadow: 0 4px 12px rgb(53 70 56 / 12%);
        }

        .button-dark:hover {
            background: var(--olive-900);
            box-shadow: 0 7px 18px rgb(53 70 56 / 18%);
        }

        .button-light {
            border-color: var(--line);
            background: var(--white);
            color: var(--olive-900);
        }

        .button-light:hover {
            border-color: var(--sand-300);
            background: var(--sand-100);
        }

        .button-outline {
            border-color: var(--olive-700);
            background: transparent;
            color: var(--olive-800);
        }

        .button-outline:hover {
            background: var(--olive-50);
        }

        .button-full {
            width: 100%;
        }


        /* =========================================================
           SECTION HEADINGS & LINKS
        ========================================================= */

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--olive-700);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .015em;
        }

        .eyebrow::before {
            display: inline-block;
            width: 24px;
            height: 2px;
            border-radius: var(--radius-pill);
            background: var(--sand-500);
            content: "";
        }

        .eyebrow-light {
            color: var(--sand-300);
        }

        .section-heading {
            margin-bottom: 42px;
        }

        .section-heading.centered {
            text-align: center;
        }

        .section-heading.centered .eyebrow {
            justify-content: center;
        }

        .section-heading h2 {
            margin: 10px 0 7px;
            color: var(--olive-950);
            font-size: clamp(27px, 3.2vw, 40px);
            font-weight: 700;
            letter-spacing: -.04em;
            line-height: 1.6;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
            line-height: 2;
        }

        .section-heading-row {
            display: flex;
            align-items: end;
            justify-content: space-between;            gap: 20px;
        }

        .section-heading-row h2 {
            margin: 10px 0 5px;
            color: var(--olive-950);
            font-size: clamp(26px, 3vw, 37px);
            font-weight: 700;
            line-height: 1.6;
        }

        .text-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--olive-700);
            font-size: 11px;
            font-weight: 700;
            transition: gap var(--ease), color var(--ease);
        }

        .text-link:hover {
            gap: 14px;
            color: var(--olive-950);
        }

        .text-link .icon {
            width: 17px;
            height: 17px;
        }


        /* =========================================================
           IMAGES
        ========================================================= */

        .shop-image {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 235px;
            object-fit: cover;
            object-position: center;
            transition: transform .6s cubic-bezier(.2, .7, .2, 1);
        }


        /* =========================================================
           BREADCRUMBS
        ========================================================= */

        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin: 0 0 22px;
            padding-top: 24px;
            padding-bottom: 18px;
            color: var(--muted);
            font-size: 10px;
        }

        .breadcrumb a {
            color: inherit;
            transition: color var(--ease);
        }

        .breadcrumb a:hover {
            color: var(--olive-700);
        }

        .breadcrumb .icon {
            width: 13px;
            height: 13px;
            color: var(--sand-600);
            transform: rotate(180deg);
        }


        /* =========================================================
           LISTING PAGES
        ========================================================= */

        .listing-section {
            padding-top: 72px;
            padding-bottom: 105px;
        }

        .listing-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
        }

        .listing-heading h2 {
            margin: 8px 0 5px;
            color: var(--olive-950);
            font-size: 30px;
            font-weight: 700;
        }

        .listing-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        #listing-count {
            color: var(--muted);
            font-size: 10px;
            white-space: nowrap;
        }

        .utility-page {
            padding-top: 20px;
            padding-bottom: 110px;
        }


        /* =========================================================
           EMPTY STATES
        ========================================================= */

        .large-empty-state {
            display: flex;
            min-height: 330px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
            border: 1px dashed var(--line-strong);
            border-radius: var(--radius-lg);
            background: rgb(255 255 255 / 54%);
            text-align: center;
        }

        .large-empty-state > span {
            display: grid;
            width: 68px;
            height: 68px;
            margin-bottom: 16px;
            place-items: center;
            border: 1px solid var(--sand-300);
            border-radius: 50%;
            background: var(--sand-100);
            color: var(--olive-700);
        }

        .large-empty-state > span .icon {
            width: 29px;
            height: 29px;
        }

        .large-empty-state h1,
        .large-empty-state h2 {
            margin: 0 0 7px;
            color: var(--olive-950);
            font-size: 22px;
            font-weight: 700;
        }

        .large-empty-state p {
            max-width: 430px;
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 11px;
            line-height: 2.1;
        }

        .empty-state {
            display: flex;
            min-height: 350px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
            text-align: center;
        }

        .empty-state[hidden] {
            display: none !important;
        }

        .empty-state-icon {
            display: grid;
            width: 68px;
            height: 68px;
            margin-bottom: 15px;
            place-items: center;
            border: 1px solid var(--line-strong);
            border-radius: 50%;
            background: var(--surface);
            color: var(--olive-700);
        }

        .empty-state-icon .icon {
            width: 28px;
            height: 28px;
        }

        .empty-state h3 {
            margin: 0 0 7px;
            color: var(--olive-950);
            font-size: 16px;
            font-weight: 700;
        }

        .empty-state p {
            max-width: 280px;
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 10px;
            line-height: 2.1;
        }


        /* =========================================================
           QUANTITY & CART
        ========================================================= */

        .quantity-control {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            gap: 9px;
            margin-top: 8px;
            padding: 3px 6px;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            background: var(--paper);
        }

        .quantity-control button {
            display: grid;
            width: 27px;
            height: 27px;
            padding: 5px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--olive-700);
            cursor: pointer;
            transition: background var(--ease);
        }

        .quantity-control button:hover {
            background: var(--olive-100);
        }

        .quantity-control button .icon {
            width: 13px;
            height: 13px;
        }

        .quantity-control b {
            min-width: 20px;
            color: var(--olive-950);
            font-size: 11px;
            text-align: center;
        }

        .remove-item {
            display: grid;
            width: 34px;
            height: 34px;
            padding: 7px;
            place-items: center;
            border: 1px solid transparent;
            border-radius: 50%;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            transition: color var(--ease), background var(--ease);
        }

        .remove-item:hover {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .remove-item .icon {
            width: 17px;
            height: 17px;
        }

        .order-summary {
            position: sticky;
            top: 110px;
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background: var(--white);
            box-shadow: var(--shadow-xs);
        }

        .order-summary h2 {
            margin: 0 0 19px;
            padding-bottom: 13px;
            border-bottom: 1px solid var(--line);
            color: var(--olive-950);
            font-size: 17px;
            font-weight: 700;
        }

        .order-summary > div {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 11px;
        }

        .order-summary > div strong {
            color: var(--olive-950);
            font-weight: 700;
        }

        .order-summary p {
            margin: 16px 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 2;
        }

        .order-summary small {
            display: block;
            margin-top: 12px;
            color: var(--muted-light);
            font-size: 9px;
            text-align: center;
        }

        .cart-items,
        .wishlist-items {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .variant-note {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        .wishlist-add-cart {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            padding: 5px 0;
            border: 0;
            border-bottom: 1px solid var(--sand-500);
            background: transparent;
            color: var(--olive-700);
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: color var(--ease), border-color var(--ease);
        }

        .wishlist-add-cart:hover {
            border-color: var(--olive-800);
            color: var(--olive-950);
        }


        /* =========================================================
           FORMS & INPUTS
        ========================================================= */

        input,
        select,
        textarea {
            accent-color: var(--olive-700);
        }

        input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        select,
        textarea {
            color: var(--text);
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--placeholder);
            opacity: 1;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
        }


        /* =========================================================
           ACCOUNT NOTICES
        ========================================================= */

        .account-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-block: 16px;
            padding: 15px 17px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background: var(--white);
            box-shadow: var(--shadow-xs);
        }

        .account-notice > span {
            display: grid;
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            place-items: center;
            border-radius: 50%;
            background: var(--olive-100);
            color: var(--olive-800);
        }

        .account-notice > span .icon {
            width: 18px;
            height: 18px;
        }

        .account-notice strong {
            display: block;
            color: var(--olive-950);
            font-size: 11px;
            font-weight: 700;
        }

        .account-notice ul {
            margin: 6px 0 0;
            padding-right: 17px;
            color: var(--muted);
            font-size: 10px;
        }


        /* =========================================================
           SETTINGS & TOASTS
        ========================================================= */

        .settings-popover {
            position: fixed;
            z-index: 160;
            right: 12px;
            bottom: calc(78px + env(safe-area-inset-bottom));
            display: flex;
            width: 230px;
            flex-direction: column;
            padding: 9px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background: var(--white);
            box-shadow: var(--shadow-lg);
        }

        .settings-popover[hidden] {
            display: none !important;
        }

        .settings-popover a {
            display: flex;
            min-height: 43px;
            align-items: center;
            gap: 10px;
            padding: 0 12px;
            border-radius: var(--radius-sm);
            color: var(--text);
            font-size: 11px;
            transition: background var(--ease), color var(--ease);
        }

        .settings-popover a:hover {
            background: var(--olive-50);
            color: var(--olive-800);
        }

        .settings-popover .icon {
            width: 17px;
            height: 17px;
        }

        .toast-region {
            position: fixed;
            z-index: 500;
            right: 50%;
            bottom: 24px;
            display: flex;
            width: min(90vw, 380px);            flex-direction: column;
            gap: 9px;
            transform: translateX(50%);
            pointer-events: none;
        }

        .toast-message {
            padding: 12px 17px;
            border: 1px solid rgb(255 255 255 / 12%);
            border-radius: var(--radius-sm);
            background: var(--olive-900);
            color: var(--white);
            box-shadow: var(--shadow-md);
            font-size: 11px;
            text-align: center;
            animation: toastIn 220ms ease both;
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateY(9px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* =========================================================
           FOOTER COMPATIBILITY
        ========================================================= */

        .description-line {
            margin: 0;
            color: var(--footer-text);
            font-size: 11px;
            line-height: 1.8;
            white-space: nowrap;
        }

        .description-second {
            margin-top: 3px;
        }


        /* =========================================================
           PAGE TRANSITIONS & MOTION
        ========================================================= */

        @keyframes shahbaz-home-arrive {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shahbaz-wishlist-arrive {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shahbaz-utility-arrive {
            from {
                opacity: 0;
                transform: translateX(13px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes shahbaz-image-settle {
            from {
                opacity: .72;
                transform: scale(1.035);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes accordion-content-in {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #page-main.page-motion-enter {
            animation: shahbaz-home-arrive .55s cubic-bezier(.22, .68, 0, 1) both;
        }

        body[data-page="wishlist"] #page-main.page-motion-enter {
            animation: shahbaz-wishlist-arrive .48s cubic-bezier(.22, .68, 0, 1) both;
        }

        .motion-ready .reveal-item {
            opacity: 0;
            transform: translateY(19px);
            filter: blur(2px);
            transition:
                opacity .58s cubic-bezier(.22, .68, 0, 1) var(--reveal-delay, 0ms),
                transform .58s cubic-bezier(.22, .68, 0, 1) var(--reveal-delay, 0ms),
                filter .58s ease var(--reveal-delay, 0ms);
        }

        .motion-ready .reveal-item.is-revealed {
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
        }

        body.page-leaving #page-main {
            opacity: 0;
            filter: blur(2px);
            transform: translateY(-7px) scale(.996);
            pointer-events: none;
            transition: opacity 150ms ease, filter 150ms ease, transform 150ms ease;
        }

        .benefits-grid article {
            transition:
                box-shadow var(--ease-slow),
                border-color var(--ease-slow),
                background-color var(--ease-slow);
        }


        /* =========================================================
           RESPONSIVE — TABLET
        ========================================================= */

        @media (max-width: 1120px) {
            .container {
                width: min(calc(100% - 48px), var(--container));
            }

            .section-space {
                padding-block: 88px;
            }
        }

        @media (max-width: 900px) {
            .action-icon-wrap > .icon {
                width: 19px;
                height: 19px;
            }

            .order-summary {
                top: 90px;
            }

            [data-last-drops-prev],
            [data-last-drops-next] {
                display: none !important;
            }
        }


        /* =========================================================
           RESPONSIVE — MOBILE
        ========================================================= */

        @media (max-width: 680px) {
            html {
                scroll-padding-top: 80px;
            }

            body {
                padding-bottom: calc(var(--mobile-nav-height) + env(safe-area-inset-bottom));
                font-size: 13px;
            }

            .container {
                width: min(calc(100% - 32px), var(--container));
            }

            .section-space {
                padding-block: 68px;
            }

            .brand {
                gap: 6px;
            }

            .section-heading {
                margin-bottom: 27px;
            }

            .section-heading h2 {
                font-size: 27px;
            }

            .section-heading p {
                font-size: 10px;
            }

            .section-heading-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            .section-heading-row h2 {
                font-size: 27px;
            }

            .shop-image {
                min-height: 220px;
            }

            .empty-state {
                min-height: 300px;
            }

            .settings-popover {
                right: 9px;
                bottom: calc(72px + env(safe-area-inset-bottom));
            }

            .toast-region {
                bottom: calc(75px + env(safe-area-inset-bottom));
            }

            .breadcrumb {
                gap: 7px;
                padding-top: 16px;
                padding-bottom: 12px;
                font-size: 9px;
            }

            .listing-section {
                padding-top: 50px;
                padding-bottom: 72px;
            }

            .listing-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .listing-heading h2 {
                font-size: 25px;
            }

            .listing-heading p {
                font-size: 10px;
            }

            .utility-page {
                padding-bottom: 75px;
            }

            .large-empty-state {
                min-height: 285px;
                padding: 28px 16px;
                border-radius: var(--radius-md);
            }

            .large-empty-state h1,
            .large-empty-state h2 {
                font-size: 19px;
            }

            .large-empty-state p {
                font-size: 10px;
            }

            .order-summary {
                position: static;
                padding: 18px;
            }

            .description-line {
                font-size: 10px;
                white-space: normal;
            }

            .account-notice {
                padding: 12px;
            }

            .button {
                min-height: 46px;
                padding-inline: 18px;
            }
        }

        @media (max-width: 420px) {
            .container {
                width: calc(100% - 26px);
            }

            .section-space {
                padding-block: 58px;
            }

            .section-heading h2,
            .section-heading-row h2 {
                font-size: 24px;
            }

            .button {
                gap: 8px;
                padding-inline: 14px;
                font-size: 11px;
            }
        }

        @media (max-width: 370px) {
            .container {
                width: calc(100% - 22px);
            }

            .listing-heading h2 {
                font-size: 23px;
            }
        }


        /* =========================================================
           ACCESSIBILITY — REDUCED MOTION
        ========================================================= */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            #page-main.page-motion-enter {
                animation: none !important;
            }

            .motion-ready .reveal-item,
            .motion-ready .reveal-item.is-revealed {
                opacity: 1 !important;
                filter: none !important;
                transform: none !important;
                transition: none !important;
            }

            body.page-leaving #page-main {
                opacity: 1;
                filter: none;
                transform: none;
                transition: none;
            }
        }
    </style>

    @yield('page-styles')

    @php
        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'شهباز',
            'alternateName' => 'SHAHBAZ',
            'url' => url('/'),
            'inLanguage' => 'fa-IR',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('storefront.search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp

    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
</head>

<body
    data-page="@yield('page-type', 'home')"
    data-root="{{ rtrim(url('/'), '/') }}/"
    data-guest-migration-url="{{ route('guest.migrate') }}"
    data-search-suggest-url="{{ route('storefront.search.suggest') }}"
>
    <a class="skip-link" href="#page-main">رفتن به محتوای اصلی</a>

    @include('partials.header')

    @if (session('success'))
        <div class="container" role="status">
            <div class="account-notice">
                <span><x-icon name="check" /></span>
                <div>
                    <strong>{{ session('success') }}</strong>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container" role="alert">
            <div class="account-notice">
                <span><x-icon name="shield" /></span>
                <div>
                    <strong>لطفاً موارد زیر را بررسی کن.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <main id="page-main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-navigation')

    <div id="site-overlays"></div>

    <script>
        /*
         * One-time migration of legacy browser data.
         * Old keys are removed only after the server confirms persistence.
         */
        (() => {
            'use strict';

            const endpoint = document.body.dataset.guestMigrationUrl;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!endpoint || !csrf) {
                return;
            }

            const parse = (key, fallback) => {
                try {
                    const value = JSON.parse(localStorage.getItem(key) ?? 'null');
                    return value === null ? fallback : value;
                } catch {
                    return fallback;
                }
            };

            const keys = {
                cart: ['shahbaz.cart.v2', 'shahbaz-cart-v1'],
                wishlist: ['shahbaz.wishlist.v2', 'shahbaz-wishlist-v1'],
                profile: ['shahbaz.profile.v1']
            };

            const firstExisting = (names, fallback) => {
                for (const key of names) {
                    const raw = localStorage.getItem(key);

                    if (raw !== null) {
                        return parse(key, fallback);
                    }
                }

                return fallback;
            };

            const cart = firstExisting(keys.cart, []);
            const wishlist = firstExisting(keys.wishlist, []);
            const profile = firstExisting(keys.profile, null);

            const hasData =
                (Array.isArray(cart) && cart.length) ||
                (Array.isArray(wishlist) && wishlist.length) ||
                (profile && typeof profile === 'object');

            if (!hasData) {
                return;
            }

            fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    cart: Array.isArray(cart) ? cart : [],
                    wishlist: Array.isArray(wishlist) ? wishlist : [],
                    profile: profile && typeof profile === 'object'
                        ? profile
                        : undefined
                })
            })
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`Migration failed (${response.status})`);
                }

                return response.json();
            })
            .then((result) => {
                if (result?.ok !== true) {
                    throw new Error('Migration was not confirmed by the server.');
                }

                Object.values(keys)
                    .flat()
                    .forEach((key) => localStorage.removeItem(key));

                window.dispatchEvent(new CustomEvent('shahbaz:legacy-migrated'));
            })
            .catch((error) => {
                console.warn(
                    'Shahbaz legacy data migration was not completed. Existing browser data was kept.',
                    error
                );
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>