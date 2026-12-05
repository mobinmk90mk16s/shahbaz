@once
<style>
:root {
    --forest: #304535;
    --olive: #526341;
    --terracotta: #61744A;
    --espresso: #263329;
    --ivory: #FBFAF6;
    --paper: #FCFBF7;
    --white: #FFFFFF;
    --text: #465045;
    --muted: #788174;
    --line: #E3E7DD;
    --surface: #F5F6F0;
    --surface-strong: #ECEFE7;
    --warm-beige: #D7D2BD;
    --muted-gold: #B8B691;
    --sand: #D6D2BB;
    --divider: rgb(214 210 187 / 35%);
    --footer-text: #F0F1E9;
    --footer-muted: #C6CCBC;
    --slot-border: rgb(214 210 187 / 42%);
}

body {
    background: var(--paper);
    color: var(--text);
}

.button-dark {
    border-color: var(--forest) !important;
    background: var(--forest) !important;
    color: #fff !important;
}

.button-dark:hover {
    border-color: var(--olive) !important;
    background: var(--olive) !important;
}

.button-light {
    border-color: #DCE2D6 !important;
    background: #F1F3EC !important;
    color: var(--forest) !important;
}

.section-kicker {
    color: var(--olive) !important;
}

.text-link {
    color: var(--olive) !important;
}

.large-empty-state .empty-state-icon {
    background: #EDF1E8 !important;
    color: var(--olive) !important;
}

.detail-wishlist .button:hover,
.detail-wishlist.is-saved .button {
    border-color: #CBD5C3 !important;
    background: #F0F3EC !important;
    color: var(--olive) !important;
}

/* Announcement bar */

.announcement-bar {
    display: flex;
    min-height: 31px;
    align-items: center;
    justify-content: center;
    gap: 13px;
    padding: 5px 16px;
    background: var(--forest);
    color: #F3F4EC;
    font-size: 9px;
    letter-spacing: .01em;
}

.announcement-bar i {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--sand);
}

/* Header */

.site-header {
    position: sticky;
    z-index: 80;
    top: 0;
    border-bottom: 1px solid rgb(227 231 221 / 90%);
    background: rgb(252 251 247 / 94%);
    -webkit-backdrop-filter: blur(18px);
    backdrop-filter: blur(18px);
}

.header-inner {
    display: flex;
    width: min(calc(100% - 48px), 1480px);
    min-height: 78px;
    align-items: center;
    gap: clamp(18px, 2.4vw, 36px);
    margin-inline: auto;
}

.brand {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    gap: 9px;
    color: var(--espresso);
    text-decoration: none;
}

.brand-mark {
    display: grid;
    width: 39px;
    height: 39px;
    flex: 0 0 auto;
    place-items: center;
    color: var(--olive);
}

.brand-mark svg {
    display: block;
    width: 100%;
    height: 100%;
}

.brand-copy {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    line-height: 1.15;
}

.brand-copy strong {
    color: var(--espresso);
    font-size: 23px;
    font-weight: 900;
    letter-spacing: -.06em;
}

.brand-copy small {
    margin-top: 5px;
    color: #82897D;
    font-size: 8px;
    font-weight: 500;
}

/* Desktop navigation */

.main-nav {
    display: flex;
    flex: 1 1 auto;
    min-width: 0;
    align-items: center;
    justify-content: center;
    gap: clamp(14px, 2.1vw, 30px);
    white-space: nowrap;
}

.nav-link {
    position: relative;
    display: inline-flex;
    min-height: 42px;
    align-items: center;
    color: #70796E;
    font-size: 11px;
    font-weight: 650;
    text-decoration: none;
    transition: color .2s ease;
}

.nav-link::after {
    position: absolute;
    right: 0;
    bottom: 3px;
    left: 0;
    height: 2px;
    border-radius: 2px;
    background: var(--olive);
    content: "";
    transform: scaleX(0);
    transform-origin: right;
    transition: transform .22s ease;
}

.nav-link:hover,
.nav-link.is-active {
    color: var(--forest);
}

.nav-link:hover::after,
.nav-link.is-active::after {
    transform: scaleX(1);
}

/* Header tools */

.header-tools {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    gap: clamp(10px, 1.3vw, 18px);
}

.search-form {
    position: relative;
    display: flex;
    width: clamp(175px, 17vw, 230px);
    height: 42px;
    align-items: center;
    border: 1px solid #E1E5DC;
    border-radius: 999px;
    background: #fff;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.search-form:focus-within {
    border-color: #A8B49A;
    box-shadow: 0 0 0 3px rgb(82 99 65 / 9%);
}

.search-form input {
    width: 100%;
    min-width: 0;
    height: 100%;
    padding: 0 15px 1px 42px;
    border: 0;
    outline: 0;
    border-radius: inherit;
    background: transparent;
    color: var(--espresso);
    font: inherit;
    font-size: 10px;
}

.search-form input::placeholder {
    color: #969D91;
}

.search-form button {
    position: absolute;
    top: 3px;
    left: 3px;
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border: 0;
    border-radius: 50%;
    background: #EDF1E8;
    color: var(--forest);
    cursor: pointer;
}

.search-form button .icon {
    width: 16px;
    height: 16px;
}

.header-action {
    display: inline-flex;
    min-width: 43px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    color: #6E786C;
    font-size: 8px;
    font-weight: 650;
    text-decoration: none;
    white-space: nowrap;
    transition: color .2s ease, transform .2s ease;
}

.header-action:hover {
    color: var(--olive);
    transform: translateY(-1px);
}

.header-action > .icon,
.action-icon-wrap > .icon {
    width: 19px;
    height: 19px;
}

.action-icon-wrap {
    position: relative;
    display: inline-grid;
    place-items: center;
}

.tiny-count,
.cart-count {
    position: absolute;
    top: -6px;
    left: -9px;
    display: grid;
    min-width: 15px;
    height: 15px;
    padding: 0 3px;
    place-items: center;
    border: 2px solid var(--ivory);
    border-radius: 99px;
    background: var(--olive);
    color: #fff;
    font-size: 7px;
    font-weight: 800;
    line-height: 1;
}

.icon-button {
    display: grid;
    width: 40px;
    height: 40px;
    flex: 0 0 auto;
    place-items: center;
    border: 1px solid #E1E5DC;
    border-radius: 50%;
    background: #fff;
    color: var(--forest);
    cursor: pointer;
    transition: color .2s ease, border-color .2s ease,
                background .2s ease, transform .2s ease;
}

.icon-button:hover {
    border-color: #C3CCB9;
    background: #F0F3EC;
    color: var(--olive);
}

.icon-button .icon {
    width: 19px;
    height: 19px;
}

.site-header .mobile-menu-trigger,
.site-header .mobile-search-trigger,
.site-header .mobile-cart-trigger {
    display: none;
}

/* Mobile category drawer */

.mobile-menu-overlay {
    position: fixed;
    z-index: 130;
    inset: 0;
    background: rgb(24 37 27 / 37%);
    opacity: 0;
    -webkit-backdrop-filter: blur(5px);
    backdrop-filter: blur(5px);
    transition: opacity .25s ease;
}

.mobile-menu-overlay[hidden] {
    display: none !important;
}

.mobile-menu-overlay.is-visible {
    opacity: 1;
}

.mobile-menu {
    position: fixed;
    z-index: 140;
    top: 0;
    bottom: 0;
    left: 0;
    display: flex;
    width: min(66.666vw, 390px);
    min-width: 235px;
    flex-direction: column;
    padding: 20px 19px calc(18px + env(safe-area-inset-bottom));
    overflow-y: auto;
    border-right: 1px solid rgb(255 255 255 / 55%);
    border-radius: 0 23px 23px 0;
    background: var(--ivory);
    box-shadow: 18px 0 55px rgb(21 34 24 / 18%);
    direction: rtl;
    transform: translateX(-105%);
    transition: transform .32s cubic-bezier(.22,.68,0,1);
    overscroll-behavior: contain;
}

.mobile-menu.is-open {
    transform: translateX(0);
}

.mobile-menu-head {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--line);
}

.mobile-menu-head .brand-copy strong {
    font-size: 22px;
}

.mobile-menu-head .brand-copy small {
    font-size: 8px;
}

.mobile-menu-head .icon-button {
    width: 36px;
    height: 36px;
}

.mobile-menu-intro {
    margin: 20px 0 10px;
}

.mobile-menu-intro small {
    display: block;
    margin-bottom: 4px;
    color: var(--olive);
    font-size: 9px;
    font-weight: 800;
}

.mobile-menu-intro h2 {
    margin: 0;
    color: var(--espresso);
    font-size: 19px;
    font-weight: 850;
}

.mobile-menu-label {
    display: block;
    margin: 14px 0 9px;
    color: #899184;
    font-size: 9px;
    font-weight: 750;
}

.mobile-nav-links {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
}

.mobile-nav-links a {
    display: flex;
    min-width: 0;
    min-height: 86px;
    flex-direction: column;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    padding: 12px;
    border: 1px solid #E4E8DE;
    border-radius: 15px;
    background: #fff;
    color: var(--espresso);
    text-decoration: none;
    transition: border-color .2s ease, background .2s ease,
                transform .2s ease;
}

.mobile-nav-links a:hover,
.mobile-nav-links a.is-active {
    transform: translateY(-1px);
    border-color: #B8C5AD;
    background: #F0F3EC;
}

.mobile-nav-link-top {
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: space-between;
    color: var(--olive);
}

.mobile-nav-link-top .icon:first-child {
    width: 20px;
    height: 20px;
}

.mobile-nav-link-top .icon:last-child {
    width: 13px;
    height: 13px;
    opacity: .7;
}

.mobile-nav-links strong {
    font-size: 10px;
    font-weight: 800;
}

.mobile-menu-secondary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-top: 23px;
}

.mobile-menu-secondary a {
    display: flex;
    min-height: 43px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 7px;
    border: 1px solid #E4E8DE;
    border-radius: 12px;
    background: #F5F6F0;
    color: #52604A;
    font-size: 9px;
    font-weight: 750;
    text-decoration: none;
}

.mobile-menu-secondary .icon {
    width: 15px;
    height: 15px;
}

.mobile-menu-note {
    margin: auto 0 0;
    padding-top: 25px;
    color: #899184;
    font-size: 9px;
    line-height: 1.9;
    text-align: center;
}

body.mobile-menu-open {
    overflow: hidden;
}

body.mobile-menu-open #site-shell,
body.mobile-menu-open #page-main,
body.mobile-menu-open #site-footer-mount {
    filter: blur(3px);
    pointer-events: none;
}

/* Live search overlay */

body.search-open {
    overflow: hidden;
}

body.search-open #site-shell,
body.search-open #page-main,
body.search-open #site-footer-mount {
    filter: blur(8px);
    transform: translateZ(0);
    pointer-events: none;
    user-select: none;
    transition: filter .2s ease;
}

.search-glass {
    position: fixed;
    z-index: 1000;
    inset: 0;
    display: grid;
    align-items: start;
    justify-items: center;
    overflow-y: auto;
    padding: clamp(54px, 9vh, 100px) 18px 40px;
    background: rgb(38 51 41 / 24%);
    -webkit-backdrop-filter: blur(13px) saturate(115%);
    backdrop-filter: blur(13px) saturate(115%);
    animation: search-glass-in .2s ease both;
}

.search-glass[hidden] {
    display: none !important;
}

.search-glass.is-closing {
    opacity: 0;
    animation: none;
    transition: opacity .18s ease;
}

.search-glass-panel {
    width: min(740px, 100%);
    overflow: hidden;
    border: 1px solid rgb(255 255 255 / 80%);
    border-radius: 24px;
    background: #FCFBF7;
    box-shadow: 0 30px 90px rgb(24 37 27 / 22%);
    animation: search-panel-in .32s cubic-bezier(.2,.7,.2,1) both;
}

.search-glass-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 23px 25px 16px;
}

.search-glass-head small {
    display: block;
    margin-bottom: 4px;
    color: var(--olive);
    font-size: 9px;
    font-weight: 800;
}

.search-glass-head h2 {
    margin: 0;
    color: var(--espresso);
    font-size: 21px;
    font-weight: 850;
}

.search-glass-head .icon-button {
    width: 35px;
    height: 35px;
}

.search-glass-form {
    display: flex;
    min-height: 58px;
    align-items: center;
    gap: 11px;
    margin: 0 25px;
    padding: 6px 7px 6px 15px;
    border: 1px solid #DDE3D7;
    border-radius: 14px;
    background: #fff;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.search-glass-form:focus-within {
    border-color: #9BA98D;
    box-shadow: 0 0 0 4px rgb(82 99 65 / 9%);
}

.search-glass-form .search-glass-icon {
    display: grid;
    width: 36px;
    height: 36px;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 10px;
    background: #EDF1E8;
    color: var(--olive);
}

.search-glass-form .search-glass-icon .icon {
    width: 18px;
    height: 18px;
}

.search-glass-form input {
    flex: 1 1 auto;
    width: 0;
    min-width: 0;
    height: 42px;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--espresso);
    font: inherit;
    font-size: 11px;
}

.search-glass-form input::placeholder {
    color: #9AA194;
}

.search-glass-form button {
    display: inline-flex;
    min-height: 42px;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 14px;
    border: 0;
    border-radius: 10px;
    background: var(--forest);
    color: #fff;
    font: inherit;
    font-size: 9px;
    font-weight: 800;
    cursor: pointer;
    transition: background .2s ease;
}

.search-glass-form button:hover {
    background: var(--olive);
}

.search-glass-form button .icon {
    width: 14px;
    height: 14px;
}

.search-live-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 19px 26px 9px;
    color: #92998C;
    font-size: 9px;
}

.search-live-meta strong {
    color: var(--espresso);
    font-weight: 800;
}

.search-live-results {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    padding: 0 25px 20px;
}

.search-live-item {
    display: grid;
    min-width: 0;
    grid-template-columns: 58px minmax(0, 1fr) 16px;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border: 1px solid #E9ECE4;
    border-radius: 13px;
    background: #fff;
    text-decoration: none;
    transition: transform .2s ease, border-color .2s ease,
                box-shadow .2s ease;
}

.search-live-item:hover {
    transform: translateY(-2px);
    border-color: #C6D0BD;
    box-shadow: 0 8px 20px rgb(38 51 41 / 6%);
}

.search-live-thumb {
    display: block;
    width: 58px;
    height: 66px;
    overflow: hidden;
    border-radius: 8px;
    background: #EEF0E8;
}

.search-live-thumb img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.search-live-info {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 3px;
}

.search-live-info small {
    overflow: hidden;
    color: #8C9487;
    font-size: 8px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.search-live-info strong {
    overflow: hidden;
    color: var(--espresso);
    font-size: 10px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.search-live-info > span {
    color: var(--olive);
    font-size: 9px;
    font-weight: 750;
}

.search-live-arrow {
    color: #84917C;
    font-size: 16px;
}

.search-live-empty {
    grid-column: 1 / -1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 24px 12px;
    color: var(--muted);
    text-align: center;
}

.search-live-empty > span {
    display: grid;
    width: 43px;
    height: 43px;
    margin-bottom: 10px;
    place-items: center;
    border-radius: 14px;
    background: #EDF1E8;
    color: var(--olive);
}

.search-live-empty > span .icon {
    width: 21px;
    height: 21px;
}

.search-live-empty strong {
    color: var(--espresso);
    font-size: 11px;
}

.search-live-empty p {
    margin: 4px 0 0;
    font-size: 9px;
}

.search-glass-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 25px 15px;
    border-top: 1px solid #E9ECE4;
    color: #8C9487;
    font-size: 8px;
}

.search-glass-foot kbd {
    padding: 2px 7px;
    border: 1px solid #DFE4DA;
    border-radius: 5px;
    background: #F4F5EF;
    color: #697361;
    font-family: inherit;
}

@keyframes search-glass-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes search-panel-in {
    from { opacity: 0; transform: translateY(14px) scale(.99); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes shahbaz-header-arrive {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}

.site-header,
.announcement-bar {
    animation: shahbaz-header-arrive .42s cubic-bezier(.22,.68,0,1) both;
}

.announcement-bar { animation-delay: 0ms; }
.site-header { animation-delay: 25ms; }

@media (max-width: 1120px) {
    .header-inner { gap: 17px; }
    .main-nav { gap: 14px; }
    .header-tools { gap: 9px; }
    .header-action { min-width: 37px; }
}

@media (max-width: 900px) {
    .header-inner {
        width: min(calc(100% - 30px), 1480px);
        gap: 12px;
    }

    .main-nav { gap: 10px; }
    .nav-link { font-size: 9px; }
    .search-form { width: 145px; }
    .header-action { min-width: 31px; font-size: 7px; }

    .header-action > .icon,
    .action-icon-wrap > .icon {
        width: 17px;
        height: 17px;
    }

    .brand-mark { width: 34px; height: 34px; }
    .brand-copy strong { font-size: 21px; }
}

@media (max-width: 760px) {
    .product-mobile-buybar {
        bottom: calc(76px + env(safe-area-inset-bottom)) !important;
    }
}

@media (max-width: 680px) {
    .announcement-bar {
        min-height: 27px;
        gap: 8px;
        font-size: 8px;
    }

    .header-inner {
        display: grid;
        grid-template-columns: 38px minmax(0, 1fr) 38px 38px;
        min-height: 64px;
        gap: 8px;
    }

    .site-header .header-inner > .mobile-menu-trigger,
    .site-header .header-inner > .mobile-search-trigger,
    .site-header .header-inner > .mobile-cart-trigger {
        display: grid;
        width: 37px;
        height: 37px;
        place-items: center;
    }

    .site-header .mobile-menu-trigger { grid-column: 1; }
    .site-header .brand { grid-column: 2; justify-self: center; }
    .site-header .mobile-search-trigger { grid-column: 3; }

    .site-header .mobile-cart-trigger {
        position: relative;
        grid-column: 4;
    }

    .site-header .mobile-cart-trigger .cart-count {
        top: -3px;
        left: -5px;
    }

    .site-header .main-nav,
    .site-header .header-tools {
        display: none;
    }

    .brand-mark { width: 32px; height: 32px; }
    .brand-copy strong { font-size: 20px; }

    .brand-copy small {
        margin-top: 3px;
        font-size: 7px;
    }

    .mobile-menu {
        width: min(66.666vw, 390px);
        min-width: 220px;
        padding: 17px 14px calc(17px + env(safe-area-inset-bottom));
        border-radius: 0 19px 19px 0;
    }

    .mobile-menu-intro { margin-top: 16px; }
    .mobile-nav-links { gap: 7px; }

    .mobile-nav-links a {
        min-height: 78px;
        padding: 10px;
    }

    .mobile-menu-secondary { margin-top: 17px; }

    .search-glass {
        align-items: start;
        padding: 0 0 calc(10px + env(safe-area-inset-bottom));
        background: rgb(38 51 41 / 30%);
    }

    .search-glass-panel {
        width: 100%;
        margin-top: 0;
        border: 0;
        border-radius: 0 0 22px 22px;
    }

    .search-glass-head {
        padding: 17px 16px 13px;
    }

    .search-glass-head h2 { font-size: 18px; }

    .search-glass-form {
        min-height: 54px;
        margin-inline: 14px;
        padding: 5px;
        gap: 7px;
    }

    .search-glass-form .search-glass-icon {
        width: 34px;
        height: 34px;
    }

    .search-glass-form input {
        height: 42px;
        font-size: 10px;
    }

    .search-glass-form button {
        min-height: 40px;
        padding-inline: 10px;
        font-size: 8px;
    }

    .search-live-meta {
        padding: 16px 16px 9px;
        font-size: 8px;
    }

    .search-live-results {
        grid-template-columns: 1fr;
        gap: 7px;
        padding: 0 13px 15px;
    }

    .search-live-item {
        grid-template-columns: 50px minmax(0, 1fr) 15px;
        gap: 9px;
        padding: 7px;
    }

    .search-live-thumb {
        width: 50px;
        height: 57px;
    }

    .search-live-info strong { font-size: 9px; }

    .search-glass-foot {
        padding: 10px 15px 13px;
        font-size: 7px;
    }

    body.search-open .site-header,
    body.search-open .announcement-bar {
        filter: blur(7px);
        pointer-events: none;
    }
}

@media (max-width: 360px) {
    .header-inner {
        grid-template-columns: 35px minmax(0, 1fr) 35px 35px;
        gap: 5px;
    }

    .site-header .header-inner > .mobile-menu-trigger,
    .site-header .header-inner > .mobile-search-trigger,
    .site-header .header-inner > .mobile-cart-trigger {
        width: 34px;
        height: 34px;
    }

    .brand-copy strong { font-size: 18px; }
    .mobile-menu { min-width: 210px; }
    .mobile-nav-links a { min-height: 72px; }
}

@media (prefers-reduced-motion: reduce) {
    .site-header,
    .announcement-bar,
    .mobile-menu,
    .mobile-menu-overlay,
    .search-glass,
    .search-glass-panel {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endonce

<div class="announcement-bar">
    <span>انتخاب‌های خوش‌سلیقه، برای هر روز</span>
    <i aria-hidden="true"></i>
    <span>به دنیای شهباز خوش آمدی</span>
</div>

<header class="site-header" id="top">
    <div class="header-inner container">

        <button class="icon-button mobile-menu-trigger"
                type="button"
                data-mobile-menu-open
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="باز کردن دسته‌بندی‌ها">
            <x-icon name="menu" />
        </button>

        <a class="brand"
           href="{{ route('storefront.home') }}"
           aria-label="صفحه اصلی شهباز">

            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 44 44" fill="none">
                    <path d="M7 29.5C13.3 28.7 18.7 24.6 23.1 17.2C25.1 13.8 28.4 10.9 33.4 9.2C32.8 14.5 30.5 19.1 26.5 22.9C22.1 27.1 15.9 29.5 7 29.5Z"
                          stroke="currentColor"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path d="M10.2 34.2C17.4 33.8 24.6 31.3 30.2 26.6C33.2 24.1 35.4 21 37 17.4M7 29.5l3.2 4.7"
                          stroke="currentColor"
                          stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <span class="brand-copy">
                <strong>شهباز</strong>
                <small>انتخابی برای سبک تو</small>
            </span>
        </a>

        <nav class="main-nav" aria-label="منوی اصلی">
            <a class="nav-link @if(request()->routeIs('storefront.home')) is-active @endif"
               href="{{ route('storefront.home') }}">خانه</a>

            <a class="nav-link @if(request()->routeIs('storefront.categories.men')) is-active @endif"
               href="{{ route('storefront.categories.men') }}">مردانه</a>

            <a class="nav-link @if(request()->routeIs('storefront.categories.women')) is-active @endif"
               href="{{ route('storefront.categories.women') }}">زنانه</a>

            <a class="nav-link @if(request()->routeIs('storefront.categories.kids')) is-active @endif"
               href="{{ route('storefront.categories.kids') }}">بچگانه</a>

            <a class="nav-link @if(request()->routeIs('storefront.categories.bags-shoes')) is-active @endif"
               href="{{ route('storefront.categories.bags-shoes') }}">کیف و کفش</a>
        </nav>

        <div class="header-tools">
            <form id="search-form"
                  class="search-form"
                  action="{{ route('storefront.search') }}"
                  method="GET"
                  role="search">

                <label class="visually-hidden" for="site-search">جست‌وجوی محصولات</label>

                <input id="site-search"
                       name="q"
                       type="search"
                       value="{{ request('q') }}"
                       placeholder="جست‌وجو در شهباز..."
                       autocomplete="off">

                <button type="submit" aria-label="جست‌وجو">
                    <x-icon name="search" />
                </button>
            </form>

            <a class="header-action"
               href="{{ route('wishlist.index') }}"
               aria-label="علاقه‌مندی‌ها">

                <span class="action-icon-wrap">
                    <x-icon name="heart" />
                    <b class="tiny-count">{{ $wishlistCount ?? 0 }}</b>
                </span>
                <span>علاقه‌مندی‌ها</span>
            </a>

            <a class="header-action"
               href="{{ route('account.index') }}"
               aria-label="حساب کاربری">
                <x-icon name="user" />
                <span>حساب کاربری</span>
            </a>

            <a class="header-action"
               href="{{ route('cart.index') }}"
               aria-label="سبد خرید">

                <span class="action-icon-wrap">
                    <x-icon name="shopping-bag" />
                    <b class="cart-count">{{ $cartCount ?? 0 }}</b>
                </span>
                <span>سبد خرید</span>
            </a>
        </div>

        <button class="icon-button mobile-search-trigger"
                type="button"
                data-mobile-search-open
                aria-haspopup="dialog"
                aria-label="جست‌وجوی محصولات">
            <x-icon name="search" />
        </button>

        <a class="icon-button mobile-cart-trigger"
           href="{{ route('cart.index') }}"
           aria-label="سبد خرید">
            <x-icon name="shopping-bag" />
            <b class="cart-count">{{ $cartCount ?? 0 }}</b>
        </a>
    </div>
</header>

<div class="mobile-menu-overlay"
     data-mobile-menu-close
     hidden
     aria-hidden="true">
</div>

<aside class="mobile-menu"
      id="mobile-menu"
      data-mobile-menu
      aria-hidden="true"
      inert
      aria-label="منوی دسته‌بندی‌ها">

    <div class="mobile-menu-head">
        <a class="brand" href="{{ route('storefront.home') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 44 44" fill="none">
                    <path d="M7 29.5C13.3 28.7 18.7 24.6 23.1 17.2C25.1 13.8 28.4 10.9 33.4 9.2C32.8 14.5 30.5 19.1 26.5 22.9C22.1 27.1 15.9 29.5 7 29.5Z"
                          stroke="currentColor"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path d="M10.2 34.2C17.4 33.8 24.6 31.3 30.2 26.6C33.2 24.1 35.4 21 37 17.4M7 29.5l3.2 4.7"
                          stroke="currentColor"
                          stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <span class="brand-copy">
                <strong>شهباز</strong>
                <small>انتخابی برای سبک تو</small>
            </span>
        </a>

        <button class="icon-button"
                data-mobile-menu-close
                type="button"
                aria-label="بستن منو">
            <x-icon name="x" />
        </button>
    </div>

    <div class="mobile-menu-intro">
        <small>مجموعه‌های شهباز</small>
        <h2>دسته موردنظرت را انتخاب کن</h2>
    </div>

    <span class="mobile-menu-label">دسته‌بندی محصولات</span>

    <nav class="mobile-nav-links" aria-label="دسته‌بندی محصولات">

        <a class="@if(request()->routeIs('storefront.categories.men')) is-active @endif"
           href="{{ route('storefront.categories.men') }}">
            <span class="mobile-nav-link-top">
                <x-icon name="shirt" />
                <x-icon name="arrow-up-left" />
            </span>
            <strong>مردانه</strong>
        </a>

        <a class="@if(request()->routeIs('storefront.categories.women')) is-active @endif"
           href="{{ route('storefront.categories.women') }}">
            <span class="mobile-nav-link-top">
                <x-icon name="shirt" />
                <x-icon name="arrow-up-left" />
            </span>
            <strong>زنانه</strong>
        </a>

        <a class="@if(request()->routeIs('storefront.categories.kids')) is-active @endif"
           href="{{ route('storefront.categories.kids') }}">
            <span class="mobile-nav-link-top">
                <x-icon name="baby" />
                <x-icon name="arrow-up-left" />
            </span>
            <strong>بچگانه</strong>
        </a>

        <a class="@if(request()->routeIs('storefront.categories.bags-shoes')) is-active @endif"
           href="{{ route('storefront.categories.bags-shoes') }}">
            <span class="mobile-nav-link-top">
                <x-icon name="shopping-bag" />
                <x-icon name="arrow-up-left" />
            </span>
            <strong>کیف و کفش</strong>
        </a>
    </nav>

    <div class="mobile-menu-secondary">
        <a href="{{ route('account.index') }}">
            <x-icon name="user" />
            حساب کاربری
        </a>

        <a href="{{ route('wishlist.index') }}">
            <x-icon name="heart" />
            علاقه‌مندی‌ها
        </a>

        <a href="{{ route('storefront.home') }}">
            <x-icon name="home" />
            صفحه اصلی
        </a>

        <a href="{{ route('cart.index') }}">
            <x-icon name="shopping-bag" />
            سبد خرید
        </a>
    </div>

    <p class="mobile-menu-note">سادگی، کیفیت و انتخاب آگاهانه</p>
</aside>

@once
@push('scripts')
<script>
(() => {
    'use strict';

    const menu = document.querySelector('[data-mobile-menu]');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const openButtons = [...document.querySelectorAll('[data-mobile-menu-open]')];
    const closeButtons = [...document.querySelectorAll('[data-mobile-menu-close]')];

    if (!menu || !overlay || !openButtons.length) return;

    let isOpen = false;
    let returnFocus = null;

    const getFocusable = () => [
        ...menu.querySelectorAll(
            'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )
    ].filter((element) =>
        !element.hidden &&
        element.getAttribute('aria-hidden') !== 'true'
    );

    const setMenu = (active, trigger = null) => {
        isOpen = Boolean(active);

        if (isOpen) {
            returnFocus = trigger || document.activeElement;
        }

        menu.classList.toggle('is-open', isOpen);
        overlay.classList.toggle('is-visible', isOpen);

        overlay.hidden = !isOpen;
        overlay.setAttribute('aria-hidden', String(!isOpen));

        menu.setAttribute('aria-hidden', String(!isOpen));
        menu.inert = !isOpen;

        openButtons.forEach((button) => {
            button.setAttribute('aria-expanded', String(isOpen));
        });

        document.body.classList.toggle('mobile-menu-open', isOpen);

        if (isOpen) {
            window.requestAnimationFrame(() => {
                getFocusable()[0]?.focus({ preventScroll: true });
            });
        } else if (returnFocus?.isConnected) {
            returnFocus.focus({ preventScroll: true });
            returnFocus = null;
        }
    };

    openButtons.forEach((button) => {
        button.addEventListener('click', () => setMenu(true, button));
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', (event) => {
            if (button === overlay && event.target !== overlay) return;
            setMenu(false);
        });
    });

    menu.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', () => setMenu(false));
    });

    document.addEventListener('keydown', (event) => {
        if (!isOpen) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            setMenu(false);
            return;
        }

        if (event.key !== 'Tab') return;

        const focusable = getFocusable();

        if (!focusable.length) {
            event.preventDefault();
            menu.focus();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (
            !event.shiftKey &&
            document.activeElement === last
        ) {
            event.preventDefault();
            first.focus();
        }
    });
})();
</script>

<script>
/* Live catalog search: mobile and desktop share the same results panel. */
(() => {
    'use strict';

    const headerForm = document.querySelector('#search-form');
    const headerInput = document.querySelector('#site-search');

    const mobileSearchButtons = [
        ...document.querySelectorAll('[data-mobile-search-open]')
    ];

    const endpoint = document.body.dataset.searchSuggestUrl;

    if (!headerForm || !headerInput || !endpoint) return;

    let mount = document.querySelector('#site-overlays');

    if (!mount) {
        mount = document.createElement('div');
        mount.id = 'site-overlays';
        document.body.append(mount);
    }

    const escapeHtml = (value = '') =>
        String(value).replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[char]);

    const money = new Intl.NumberFormat('fa-IR');

    const overlay = document.createElement('div');
    overlay.className = 'search-glass';
    overlay.hidden = true;

    overlay.innerHTML = `
        <section class="search-glass-panel"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="live-search-title">

            <div class="search-glass-head">
                <div>
                    <small>جست‌وجو در شهباز</small>
                    <h2 id="live-search-title">دنبال چی می‌گردی؟</h2>
                </div>

                <button class="icon-button"
                        type="button"
                        data-search-close
                        aria-label="بستن جست‌وجو">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <form class="search-glass-form"
                  method="GET"
                  action="${escapeHtml(headerForm.action)}"
                  role="search">

                <span class="search-glass-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"
                         width="19"
                         height="19"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 4.2 4.2"></path>
                    </svg>
                </span>

                <input name="q"
                       type="search"
                       autocomplete="off"
                       placeholder="نام محصول یا دسته‌بندی را بنویس..."
                       aria-label="جست‌وجو در محصولات">

                <button type="submit">
                    دیدن همه نتایج
                    <span aria-hidden="true">←</span>
                </button>
            </form>

            <div class="search-live-meta">
                <strong data-search-caption>پیشنهادهای شهباز</strong>
                <span>نتایج زنده محصولات</span>
            </div>

            <div class="search-live-results"
                 data-search-results
                 aria-live="polite"
                 aria-busy="false">
            </div>

            <div class="search-glass-foot">
                <span>برای دیدن فهرست کامل، «دیدن همه نتایج» را بزن.</span>
                <kbd>ESC</kbd>
            </div>
        </section>`;

    mount.append(overlay);

    const overlayInput = overlay.querySelector('input[name="q"]');
    const overlayForm = overlay.querySelector('form');
    const results = overlay.querySelector('[data-search-results]');
    const caption = overlay.querySelector('[data-search-caption]');

    let active = false;
    let debounceTimer = null;
    let controller = null;
    let requestSequence = 0;
    let returnFocus = null;
    let preventReopen = false;

    const renderResults = (items) => {
        if (!items.length) {
            results.innerHTML = `
                <div class="search-live-empty">
                    <span>
                        <svg viewBox="0 0 24 24"
                             width="20"
                             height="20"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round">
                            <circle cx="10.8" cy="10.8" r="6.8"></circle>
                            <path d="m16 16 4.2 4.2"></path>
                        </svg>
                    </span>
                    <strong>محصولی با این عبارت پیدا نشد.</strong>
                    <p>عبارت دیگری را امتحان کن.</p>
                </div>`;
            return;
        }

        results.innerHTML = items.slice(0, 6).map((item) => `
            <a class="search-live-item" href="${escapeHtml(item.url)}">
                <span class="search-live-thumb">
                    <img src="${escapeHtml(item.image)}"
                         alt=""
                         loading="lazy">
                </span>

                <span class="search-live-info">
                    <small>${escapeHtml(item.category)}</small>
                    <strong>${escapeHtml(item.name)}</strong>
                    <span>${money.format(Number(item.price) || 0)} تومان</span>
                </span>

                <span class="search-live-arrow" aria-hidden="true">←</span>
            </a>
        `).join('');
    };

    const fetchResults = async (raw) => {
        const query = raw.trim();
        const sequence = ++requestSequence;

        controller?.abort();
        controller = new AbortController();

        const url = new URL(endpoint, window.location.origin);

        if (query) {
            url.searchParams.set('q', query);
        }

        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error(`Search request failed (${response.status})`);
            }

            const payload = await response.json();

            if (sequence !== requestSequence) return;

            const items = Array.isArray(payload.items)
                ? payload.items
                : [];

            caption.textContent = query
                ? `${money.format(payload.total || items.length)} نتیجه برای «${query}»`
                : 'پیشنهادهای شهباز';

            renderResults(items);
        } catch (error) {
            if (
                sequence !== requestSequence ||
                error?.name === 'AbortError'
            ) {
                return;
            }

            caption.textContent = 'جست‌وجو موقتاً در دسترس نیست';

            results.innerHTML = `
                <div class="search-live-empty">
                    <strong>دریافت پیشنهادها ممکن نشد.</strong>
                    <p>عبارتت را در صفحه نتایج جست‌وجو کن.</p>
                </div>`;
        } finally {
            if (sequence === requestSequence) {
                results.setAttribute('aria-busy', 'false');
            }
        }
    };

    const scheduleSearch = (value) => {
        window.clearTimeout(debounceTimer);

        debounceTimer = window.setTimeout(() => {
            fetchResults(value);
        }, 220);
    };

    const open = (value = '', opener = null) => {
        if (active) return;

        active = true;
        returnFocus = opener || document.activeElement;

        overlay.hidden = false;
        overlay.classList.remove('is-closing');

        document.body.classList.add('search-open', 'lock-scroll');

        overlayInput.value = value || headerInput.value || '';

        fetchResults(overlayInput.value);

        window.requestAnimationFrame(() => {
            overlayInput.focus({ preventScroll: true });
        });
    };

    const close = (restoreFocus = false) => {
        if (!active) return;

        active = false;

        controller?.abort();
        window.clearTimeout(debounceTimer);

        overlay.classList.add('is-closing');

        document.body.classList.remove('search-open', 'lock-scroll');

        window.setTimeout(() => {
            if (!active) {
                overlay.hidden = true;
                overlay.classList.remove('is-closing');
            }
        }, 180);

        if (restoreFocus && returnFocus?.isConnected) {
            if (returnFocus === headerInput) {
                preventReopen = true;

                headerInput.focus({ preventScroll: true });

                window.requestAnimationFrame(() => {
                    preventReopen = false;
                });
            } else {
                returnFocus.focus({ preventScroll: true });
            }
        }

        returnFocus = null;
    };

    const goToResults = () => {
        const url = new URL(headerForm.action, window.location.origin);
        const query = overlayInput.value.trim();

        if (query) {
            url.searchParams.set('q', query);
        }

        window.location.assign(url.toString());
    };

    const goToResultsFromHeader = () => {
        const url = new URL(headerForm.action, window.location.origin);
        const query = headerInput.value.trim();

        if (query) {
            url.searchParams.set('q', query);
        }

        window.location.assign(url.toString());
    };

    headerInput.addEventListener('focus', () => {
        if (!preventReopen) {
            open(headerInput.value, headerInput);
        }
    });

    headerInput.addEventListener('click', () => {
        open(headerInput.value, headerInput);
    });

    mobileSearchButtons.forEach((button) => {
        button.addEventListener('click', () => {
            open(headerInput.value, button);
        });
    });

    overlayInput.addEventListener('input', () => {
        headerInput.value = overlayInput.value;
        scheduleSearch(overlayInput.value);
    });

    overlay.addEventListener('click', (event) => {
        if (
            event.target === overlay ||
            event.target.closest('[data-search-close]')
        ) {
            close(true);
        }
    });

    overlayForm.addEventListener('submit', (event) => {
        event.preventDefault();
        goToResults();
    });

    headerForm.addEventListener('submit', (event) => {
        event.preventDefault();
        goToResultsFromHeader();
    });

    document.addEventListener('keydown', (event) => {
        if (!active) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            close(true);
            return;
        }

        if (event.key !== 'Tab') return;

        const focusable = [
            ...overlay.querySelectorAll(
                'button:not([disabled]), input:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])'
            )
        ].filter((element) => !element.hidden);

        if (!focusable.length) return;

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (
            event.shiftKey &&
            document.activeElement === first
        ) {
            event.preventDefault();
            last.focus();
        } else if (
            !event.shiftKey &&
            document.activeElement === last
        ) {
            event.preventDefault();
            first.focus();
        }
    }, true);
})();
</script>
@endpush
@endonce