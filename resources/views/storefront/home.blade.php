@extends('layouts.storefront')
@section('title', 'شهباز | فروشگاه اینترنتی پوشاک')
@section('description', 'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.')
@section('page-type', 'home')

@section('page-styles')
<style>
/* SHAHBAZ inline styles: home page — premium refinement v2. */

/* ============================================================
   0) TOKENS
   ============================================================ */
:root {
  --home-radius-lg: 26px;
  --home-radius-md: 18px;
  --home-radius-sm: 12px;
  --home-shadow-soft: 0 14px 40px -18px rgb(36 36 36 / 22%);
  --home-shadow-hover: 0 22px 54px -22px rgb(36 36 36 / 30%);
  --home-ease: cubic-bezier(.22, .68, 0, 1);
}

/* ============================================================
   1) HERO SLIDER
   ============================================================ */
.hero-section.hero-slider {
  position: relative;
  width: min(calc(100% - 48px), 1760px);
  margin: 22px auto 0;
  overflow: hidden;
  border-radius: var(--home-radius-lg);
  background: #E9E0D5;
  box-shadow: var(--home-shadow-soft);
  isolation: isolate;
}
.hero-slider-stage {
  position: relative;
  width: 100%;
  aspect-ratio: 2.12 / 1;
  min-height: 440px;
  max-height: 660px;
}
.hero-slide {
  position: absolute;
  inset: 0;
  overflow: hidden;
  visibility: hidden;
  opacity: 0;
  transform: scale(1.03);
  pointer-events: none;
  transition: opacity 820ms ease, transform 1200ms var(--home-ease), visibility 820ms;
}
.hero-slide.is-active {
  z-index: 1;
  visibility: visible;
  opacity: 1;
  transform: scale(1);
  pointer-events: auto;
}
.hero-slide > img.hero-image {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center 46%;
}
.hero-slide-shade {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(270deg, rgb(246 240 231 / 55%) 0%, rgb(246 240 231 / 22%) 38%, transparent 70%),
    linear-gradient(0deg, rgb(36 36 36 / 12%), transparent 40%);
}

/* Copy */
.hero-slide-copy {
  position: absolute;
  top: 50%;
  right: clamp(28px, 7.5vw, 112px);
  width: min(44%, 560px);
  color: #354638;
  text-align: right;
  transform: translateY(-52%);
}
.hero-slide-eyebrow {
  display: inline-block;
  margin-bottom: 14px;
  padding: 5px 12px;
  border: 1px solid rgb(98 102 76 / 32%);
  border-radius: 999px;
  background: rgb(250 250 247 / 55%);
  color: #62664C;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: .18em;
  backdrop-filter: blur(4px);
}
.hero-slide-copy h2 {
  margin: 0 0 14px;
  color: #2F4033;
  font-size: clamp(32px, 4.2vw, 58px);
  font-weight: 700;
  letter-spacing: -.055em;
  line-height: 1.5;
  text-shadow: 0 1px 0 rgb(255 255 255 / 25%);
}
.hero-slide-copy h2 em { color: #77704F; font-style: normal; font-weight: 400; }
.hero-slide-copy p {
  max-width: 430px;
  margin: 0 0 26px auto;
  color: #5E6255;
  font-size: 13px;
  line-height: 2.1;
}
.hero-slide-cta {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  min-height: 50px;
  padding: 0 26px;
  border: 1px solid #354638;
  border-radius: 999px;
  background: #354638;
  color: #fff;
  font-size: 12px;
  font-weight: 600;
  box-shadow: 0 12px 26px -14px rgb(53 70 56 / 65%);
  transition: background 240ms ease, transform 240ms var(--home-ease), box-shadow 240ms ease;
}
.hero-slide-cta:hover {
  background: #485C49;
  transform: translateY(-2px);
  box-shadow: 0 16px 32px -14px rgb(53 70 56 / 75%);
}
.hero-slide-cta .icon { width: 17px; height: 17px; }

.hero-slide-index {
  position: absolute;
  bottom: 28px;
  left: 32px;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: rgb(53 70 56 / 78%);
  font-size: 10px;
  font-weight: 700;
  letter-spacing: .1em;
}
.hero-slide-index i { width: 30px; height: 1px; background: rgb(53 70 56 / 45%); }

/* Controls */
.hero-slider-controls {
  position: absolute;
  z-index: 5;
  right: 24px;
  bottom: 22px;
  left: 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  pointer-events: none;
}
.hero-slider-arrow {
  display: grid;
  width: 42px; height: 42px;
  place-items: center;
  border: 1px solid rgb(53 70 56 / 16%);
  border-radius: 50%;
  background: rgb(250 250 247 / 90%);
  color: #354638;
  cursor: pointer;
  pointer-events: auto;
  backdrop-filter: blur(6px);
  transition: background 200ms ease, transform 200ms var(--home-ease), border-color 200ms ease;
}
.hero-slider-arrow:hover {
  background: #fff;
  border-color: rgb(53 70 56 / 32%);
  transform: scale(1.08);
}
.hero-slider-arrow .icon { width: 17px; height: 17px; }
.hero-slider-arrow:not(.hero-slider-next) .icon { transform: rotate(180deg); }

.hero-slider-dots {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  pointer-events: auto;
}
.hero-slider-dots button {
  width: 8px; height: 8px;
  padding: 0;
  border: 1px solid #62664C;
  border-radius: 50px;
  background: transparent;
  cursor: pointer;
  transition: width 240ms var(--home-ease), background 240ms ease;
}
.hero-slider-dots button.is-active { width: 28px; background: #62664C; }

.hero-note {
  position: absolute;
  right: 7%;
  bottom: 30px;
  z-index: 4;
  display: flex;
  align-items: center;
  gap: 12px;
  color: rgb(53 70 56 / 70%);
  font-size: 10px;
  letter-spacing: .08em;
}
.hero-note span:first-child { color: #62664C; font-weight: 600; }
.hero-note i { width: 48px; height: 1px; background: rgb(53 70 56 / 42%); }

/* ============================================================
   2) CATEGORIES
   ============================================================ */
.categories-section.container {
  width: min(calc(100% - clamp(32px, 7vw, 132px)), 1760px);
  padding-top: 108px;
}
.category-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  grid-auto-rows: clamp(300px, 20vw, 380px);
  gap: clamp(12px, 1.25vw, 22px);
}
.category-card {
  position: relative;
  display: block;
  min-width: 0;
  overflow: hidden;
  border: 1px solid rgb(98 102 76 / 10%);
  border-radius: var(--home-radius-lg);
  background: #F2EDE5;
  color: #292923;
  isolation: isolate;
  box-shadow: 0 12px 32px rgb(36 36 36 / 7%);
  transition: border-color 300ms ease, box-shadow 300ms ease, transform 300ms var(--home-ease);
}
.category-card img {
  position: absolute;
  z-index: 0;
  inset: 12px 12px 54px;
  width: calc(100% - 24px);
  height: calc(100% - 66px);
  object-fit: contain;
  object-position: center;
  transition: transform 700ms var(--home-ease);
}
.category-card:hover {
  border-color: rgb(98 102 76 / 28%);
  box-shadow: var(--home-shadow-hover);
  transform: translateY(-4px);
}
.category-card:hover img { transform: scale(1.045); }
.category-overlay {
  position: absolute;
  z-index: 1;
  inset: auto 0 0;
  height: 100px;
  background: linear-gradient(0deg, #F2EDE5 8%, rgb(242 237 229 / 92%) 48%, rgb(242 237 229 / 0%) 100%);
  pointer-events: none;
}
.category-content {
  position: absolute;
  z-index: 2;
  right: 20px;
  bottom: 18px;
  left: 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.category-content strong {
  min-width: 0;
  color: #34372C;
  font-size: clamp(16px, 1.35vw, 21px);
  font-weight: 700;
  letter-spacing: -.035em;
  line-height: 1.5;
}
.category-content b {
  display: inline-grid;
  flex: 0 0 36px;
  width: 36px; height: 36px;
  place-items: center;
  border: 1px solid rgb(98 102 76 / 22%);
  border-radius: 50%;
  background: rgb(255 255 255 / 62%);
  color: #62664C;
  transition: background 240ms ease, transform 240ms var(--home-ease), border-color 240ms ease, color 240ms ease;
}
.category-content b .icon { width: 17px; height: 17px; }
.category-card:hover .category-content b {
  transform: translateX(-4px);
  border-color: #62664C;
  background: #62664C;
  color: #fff;
}
.category-card:focus-visible {
  outline: 3px solid var(--terracotta, #B7A58A);
  outline-offset: 4px;
}

/* ============================================================
   3) BRAND STORY
   ============================================================ */
.brand-story-section { padding-block: 100px; }
.brand-story-inner {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  align-items: center;
  gap: 72px;
}
.brand-story-image {
  position: relative;
  overflow: hidden;
  border-radius: var(--home-radius-lg);
  box-shadow: var(--home-shadow-soft);
}
.brand-story-image img {
  display: block;
  width: 100%;
  height: 480px;
  object-fit: cover;
  transition: transform 900ms var(--home-ease);
}
.brand-story-image:hover img { transform: scale(1.04); }
.brand-story-copy h2 {
  margin: 14px 0 18px;
  color: var(--espresso);
  font-size: clamp(28px, 3vw, 42px);
  font-weight: 700;
  letter-spacing: -.05em;
  line-height: 1.5;
}
.brand-story-copy > p {
  max-width: 460px;
  margin: 0 0 26px;
  color: var(--muted);
  font-size: 13px;
  line-height: 2.2;
}
.brand-story-copy .button {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  min-height: 50px;
  padding: 0 26px;
  border-radius: 999px;
  font-size: 12px;
}

/* ============================================================
   4) LAST DROPS
   ============================================================ */
.last-drops-section {
  width: min(calc(100% - 80px), 1700px);
  margin: 0 auto 92px;
  padding-top: 20px;
}
.last-drops-layout {
  display: grid;
  grid-template-columns: 390px minmax(0, 1fr);
  direction: rtl;
  gap: 0;
  align-items: stretch;
  overflow: hidden;
  border-radius: var(--home-radius-lg);
  background: #293D32 !important;
  box-shadow: var(--home-shadow-soft);
}
.last-drops-intro {
  display: flex;
  min-height: 470px;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 42px 34px;
  overflow: hidden;
  border: 0;
  background: #293D32 !important;
  color: #E8D9BD;
  text-align: center;
}
.last-drops-kicker {
  margin-bottom: 22px;
  color: #D1C2A8;
  font-size: 9px;
  font-weight: 700;
  letter-spacing: .22em;
}
.last-drops-intro h2 {
  margin: 0 0 18px;
  color: #E8D9BD;
  font-size: clamp(30px, 3vw, 42px);
  font-weight: 800;
  letter-spacing: -.045em;
  line-height: 1.4;
}
.last-drops-intro p {
  max-width: 290px;
  margin: 0;
  color: rgb(250 250 247 / 86%);
  font-size: 13px;
  line-height: 2.2;
}
.last-drops-all {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-height: 50px;
  margin-top: 28px;
  padding: 10px 24px !important;
  border: 1px solid #B7A58A;
  border-radius: 999px;
  background: transparent;
  color: #E8D9BD;
  font-size: 12px;
  font-weight: 700;
  transition: color 240ms ease, background 240ms ease, transform 240ms var(--home-ease);
}
.last-drops-all:hover {
  background: #B7A58A;
  color: #242424;
  transform: translateY(-2px);
}
.last-drops-all .icon { width: 16px; height: 16px; }

.last-drops-rail-shell {
  display: flex;
  min-width: 0;
  flex-direction: column;
  justify-content: center;
  gap: 14px;
  padding: 22px 16px;
}
.last-drops-rail-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  padding-inline: 8px;
}
.last-drops-count { color: #747A71; font-size: 11px; font-weight: 600; }
.last-drops-slider-controls { display: flex; align-items: center; gap: 8px; }
.last-drops-slider-controls button {
  display: grid;
  width: 38px; height: 38px;
  place-items: center;
  border: 1px solid #D9DAD2;
  border-radius: 50%;
  background: #FAFAF7;
  color: #354638;
  cursor: pointer;
  transition: background 220ms ease, color 220ms ease, border-color 220ms ease, transform 220ms var(--home-ease);
}
.last-drops-slider-controls button:hover {
  transform: translateY(-2px);
  border-color: #354638;
  background: #354638;
  color: #FAFAF7;
}
.last-drops-slider-controls button .icon { width: 16px; height: 16px; }
.last-drops-slider-controls button:first-child .icon { transform: rotate(180deg); }

.last-drops-viewport {
  width: 100%;
  min-width: 0;
  overflow-x: auto;
  overflow-y: hidden;
  padding: 0 0 10px;
  overscroll-behavior-inline: contain;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  scrollbar-width: thin;
  scrollbar-color: #B7A58A rgb(232 232 225 / 40%);
  -webkit-overflow-scrolling: touch;
}
.last-drops-viewport::-webkit-scrollbar { height: 6px; }
.last-drops-viewport::-webkit-scrollbar-track { border-radius: 99px; background: rgb(232 232 225 / 55%); }
.last-drops-viewport::-webkit-scrollbar-thumb { border-radius: 99px; background: #B7A58A; }

.last-drops-track {
  display: grid;
  grid-auto-flow: column;
  grid-auto-columns: calc((100% - 42px) / 4);
  gap: 14px;
  align-items: stretch;
  direction: rtl;
}
.last-drops-product {
  display: flex;
  min-width: 0;
  min-height: 430px;
  flex-direction: column;
  padding: 12px;
  overflow: hidden;
  border: 1px solid rgb(183 165 138 / 22%);
  border-radius: 14px;
  background: #fff;
  scroll-snap-align: start;
  transition: box-shadow 260ms ease, transform 260ms var(--home-ease);
}
.last-drops-product:hover {
  box-shadow: 0 16px 34px -18px rgb(36 36 36 / 28%);
  transform: translateY(-3px);
}
.last-drops-product .product-image-wrap {
  flex: 0 0 auto;
  width: 100%;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  border-radius: 11px;
  background: #F2EDE5;
}
.last-drops-product .product-image-wrap > .product-image-link img {
  object-position: center;
  transition: transform 700ms var(--home-ease);
}
.last-drops-product:hover .product-image-wrap > .product-image-link img { transform: scale(1.05); }
.last-drops-product .product-info {
  display: flex;
  flex: 1 1 auto;
  flex-direction: column;
  padding: 12px 3px 0;
}
.last-drops-product .product-category { color: #747A71; font-size: 9px; }
.last-drops-product .product-info h3 {
  min-height: 46px;
  margin: 3px 0 8px;
  color: #242424;
  font-size: 13px;
  font-weight: 700;
  line-height: 1.85;
}
.last-drops-product .product-price-row { min-height: 26px; margin-top: 6px; }
.last-drops-product .product-price-row strong { color: #4F554D; font-size: 12px; }
.last-drops-product .add-to-cart-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  width: 100%;
  min-height: 44px;
  margin-top: auto;
  padding: 10px 12px;
  border: 0;
  border-radius: 11px;
  background: #354638;
  color: #FAFAF7;
  font-size: 11px;
  transition: background 220ms ease, color 220ms ease;
}
.last-drops-product .add-to-cart-button:hover { background: #29372C; color: #FAFAF7; }
.last-drops-product .add-to-cart-button .icon { width: 17px; height: 17px; }

.last-drops-scroll-hint {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #747A71;
  font-size: 9px;
}
.last-drops-scroll-hint i { width: 44px; height: 1px; background: #B7A58A; }

/* ============================================================
   5) WHY SHAHBAZ BANNER
   ============================================================ */
.why-shahbaz-banner {
  width: min(calc(100% - 80px), 1700px);
  margin: 0 auto 92px;
}
.why-shahbaz-inner {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 28px 46px;
  overflow: hidden;
  border: 1px solid rgb(183 165 138 / 25%);
  border-radius: var(--home-radius-lg);
  background: linear-gradient(135deg, #28322a 0%, #3c7048 60%, #29372C 100%);
  box-shadow: var(--home-shadow-soft);
  direction: ltr;
  isolation: isolate;
}
.why-shahbaz-inner::before {
  content: "";
  position: absolute;
  z-index: -1;
  top: -60%;
  right: -8%;
  width: 280px; height: 280px;
  border-radius: 50%;
  background: radial-gradient(circle, rgb(183 165 138 / 20%), transparent 65%);
  pointer-events: none;
}
.why-item {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 1;
  gap: 16px;
  direction: rtl;
  transition: transform 260ms var(--home-ease);
}
.why-icon {
  display: grid;
  flex-shrink: 0;
  place-items: center;
  color: #B7A58A;
  transition: color 260ms ease;
}
.why-icon svg {
  width: 34px; height: 34px;
  fill: none;
  stroke: currentColor;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
  transition: transform 260ms var(--home-ease);
}
.why-text {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.why-text h3 {
  margin: 0 0 6px;
  color: #FAFAF7;
  font-size: 16px;
  font-weight: 800;
  letter-spacing: -.01em;
  transition: color 260ms ease;
}
.why-text p {
  margin: 0;
  color: #D1C2A8;
  font-size: 12px;
  line-height: 1.7;
}
.why-divider {
  flex-shrink: 0;
  width: 1px;
  height: 50px;
  background: rgb(183 165 138 / 32%);
}
.why-item:hover .why-icon { color: #FAFAF7; }
.why-item:hover .why-icon svg { transform: scale(1.1); }
.why-item:hover .why-text h3 { color: #B7A58A; }

/* ============================================================
   6) ABOUT STORE BANNER
   ============================================================ */
.about-store-banner {
  width: min(calc(100% - 64px), 1450px);
  margin: 32px auto;
}
.about-store-wrapper {
  display: grid !important;
  grid-template-columns: 1fr 1fr !important;
  direction: ltr !important;
  align-items: stretch;
  min-height: 390px;
  overflow: hidden;
  border: 1px solid rgb(183 165 138 / 28%);
  border-radius: 28px;
  background: linear-gradient(110deg, #F2F2ED, #FAFAF7);
  box-shadow: var(--home-shadow-soft);
}
.about-store-image {
  position: relative;
  grid-column: 1;
  grid-row: 1;
  min-width: 0;
  min-height: 390px;
  overflow: hidden;
  border-radius: 0 210px 0 26px;
  background: #354638;
}
.about-store-image::after {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  background: linear-gradient(0deg, rgb(36 36 36 / 14%), transparent 45%);
}
.about-store-image img {
  display: block;
  width: 100%;
  height: 100%;
  min-height: 390px;
  object-fit: cover;
  object-position: center;
  transition: transform 700ms var(--home-ease);
}
.about-store-image:hover img { transform: scale(1.04); }
.about-store-content {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  grid-column: 2;
  grid-row: 1;
  min-width: 0;
  padding: 38px clamp(24px, 4vw, 62px);
  direction: rtl;
  text-align: center;
  isolation: isolate;
}
.about-store-content::after {
  content: "";
  position: absolute;
  z-index: -1;
  top: -58px;
  right: -54px;
  width: 150px; height: 150px;
  border: 1px solid rgb(183 165 138 / 18%);
  border-radius: 50%;
  pointer-events: none;
}
.about-title {
  margin: 0 0 10px;
  color: var(--espresso);
  font-size: clamp(27px, 2.5vw, 38px);
  font-weight: 800;
  line-height: 1.6;
  letter-spacing: -.045em;
}
.about-subtitle {
  margin: 0 0 17px;
  color: var(--olive);
  font-size: clamp(17px, 1.55vw, 23px);
  font-weight: 700;
  line-height: 1.8;
}
.about-desc {
  width: 100%;
  max-width: 590px;
  margin: 0;
  color: var(--text);
  font-size: clamp(13px, 1.05vw, 16px);
  line-height: 2.25;
}
.about-features {
  display: flex;
  align-items: stretch;
  justify-content: center;
  width: 100%;
  max-width: 570px;
  margin-top: 30px;
}
.feature-item {
  display: flex;
  flex: 1 1 0;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-width: 0;
  padding: 0 12px;
  color: #354638 !important;
  font-size: 13px;
  font-weight: 700;
  line-height: 1.8;
  transition: color 240ms ease, transform 240ms var(--home-ease);
}
.feature-item svg {
  display: block;
  width: 34px; height: 34px;
  fill: none;
  stroke: #354638 !important;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
  transition: color 240ms ease, transform 240ms var(--home-ease), stroke 240ms ease;
}
.feature-item:hover { color: var(--olive); transform: translateY(-3px); }
.feature-item:hover svg {
  color: #B7A58A !important;
  stroke: #B7A58A !important;
  transform: scale(1.06);
}
.feature-divider {
  align-self: stretch;
  flex: 0 0 1px;
  width: 1px;
  min-height: 58px;
  background: rgb(183 165 138 / 48%);
}

/* ============================================================
   7) TRUST SECTION — the "انتخابی ساده و مطمئن" block
   ============================================================ */
.trust-section {
  padding-block: 40px 100px;
}
.trust-section .section-heading {
  margin-bottom: 34px;
  text-align: center;
}
.trust-section .section-heading h2 {
  font-size: clamp(24px, 2.6vw, 34px);
  font-weight: 800;
  letter-spacing: -.035em;
  color: var(--espresso);
}

/* The actual cards. Note: HTML uses .about-feature (not .feature-item).
   We style both to keep backward compatibility. */
.trust-section .about-features {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 22px;
  max-width: 1180px;
  margin: 0 auto;
  padding: 0;
}
.trust-section .about-feature {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 10px;
  min-width: 0;
  padding: 28px 26px 30px;
  overflow: hidden;
  border: 1px solid #ECECE5;
  border-radius: var(--home-radius-md);
  background: #fff;
  box-shadow: 0 4px 18px -12px rgb(36 36 36 / 14%);
  text-align: right;
  transition: border-color 280ms ease, box-shadow 280ms ease,
              transform 280ms var(--home-ease);
}
.trust-section .about-feature::before {
  content: "";
  position: absolute;
  top: 0;
  right: 0;
  left: 0;
  height: 3px;
  background: linear-gradient(90deg, #354638, #B7A58A);
  opacity: 0;
  transition: opacity 280ms ease;
}
.trust-section .about-feature:hover {
  border-color: rgb(183 165 138 / 60%);
  box-shadow: var(--home-shadow-hover);
  transform: translateY(-4px);
}
.trust-section .about-feature:hover::before { opacity: 1; }

.trust-section .about-feature strong {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin: 0;
  padding-right: 46px;
  min-height: 38px;
  color: var(--espresso);
  font-size: 15px;
  font-weight: 800;
  letter-spacing: -.01em;
}
.trust-section .about-feature strong::before {
  content: "";
  position: absolute;
  right: 0;
  top: 50%;
  width: 34px;
  height: 34px;
  transform: translateY(-50%);
  border-radius: 50%;
  background:
    radial-gradient(circle at 30% 30%, #E8D9BD, #B7A58A 70%);
  box-shadow: inset 0 0 0 4px #fff, 0 4px 12px -4px rgb(183 165 138 / 60%);
}
.trust-section .about-feature p {
  margin: 0;
  color: var(--muted);
  font-size: 12px;
  line-height: 2;
}

/* Per-card icon glyphs (using nth-child, since HTML has no icon) */
.trust-section .about-feature:nth-child(1) strong::after {
  content: "✓";
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  color: #354638;
  font-size: 16px;
  font-weight: 900;
  z-index: 1;
}
.trust-section .about-feature:nth-child(2) strong::after {
  content: "◎";
  position: absolute;
  right: 9px;
  top: 50%;
  transform: translateY(-50%);
  color: #354638;
  font-size: 16px;
  font-weight: 900;
  z-index: 1;
}
.trust-section .about-feature:nth-child(3) strong::after {
  content: "★";
  position: absolute;
  right: 9px;
  top: 50%;
  transform: translateY(-50%);
  color: #354638;
  font-size: 14px;
  font-weight: 900;
  z-index: 1;
}

/* ============================================================
   8) RESPONSIVE
   ============================================================ */
@media (max-width: 1120px) {
  .category-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-auto-rows: clamp(250px, 30vw, 340px);
  }
  .last-drops-section { width: min(calc(100% - 48px), 1600px); }
  .last-drops-layout { grid-template-columns: 330px minmax(0, 1fr); }
  .last-drops-track { grid-auto-columns: calc((100% - 28px) / 3); }
  .why-shahbaz-inner { padding: 24px 30px; }
  .why-text h3 { font-size: 14px; }
  .why-text p { font-size: 11px; }
  .why-icon svg { width: 28px; height: 28px; }
  .why-item { gap: 12px; }
}

@media (max-width: 900px) {
  .hero-slider-stage { min-height: 400px; aspect-ratio: 1.9 / 1; }
  .hero-slide-copy { right: 5%; width: 48%; }
  .hero-slide-copy h2 { font-size: clamp(28px, 4.5vw, 44px); }

  .brand-story-inner { gap: 44px; }
  .brand-story-image img { height: 420px; }

  .last-drops-section {
    width: min(calc(100% - 48px), 820px);
    margin-bottom: 70px;
    padding-top: 40px;
  }
  .last-drops-layout { grid-template-columns: 1fr; }
  .last-drops-intro { min-height: 240px; padding: 30px 24px; }
  .last-drops-intro p,
  .last-drops-intro small { display: none !important; }
  .last-drops-rail-shell { padding: 18px 12px; }
  .last-drops-track { grid-auto-columns: 210px; gap: 12px; }
  .last-drops-product { min-height: 400px; }

  .about-store-banner { width: min(calc(100% - 40px), 900px); }
  .about-store-wrapper { min-height: 340px; }
  .about-store-image,
  .about-store-image img { min-height: 340px; }
  .about-store-image { border-radius: 0 150px 0 22px; }
  .about-store-content { padding: 28px 22px; }
  .about-title { font-size: 27px; }
  .about-subtitle { font-size: 17px; }
  .about-desc { font-size: 12px; }
  .about-features { margin-top: 22px; }
  .feature-item { gap: 7px; padding-inline: 8px; font-size: 11px; }
  .feature-item svg { width: 29px; height: 29px; }

  .why-shahbaz-inner {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    padding: 26px;
  }
  .why-divider { display: none; }
  .why-item { flex-direction: column; gap: 8px; }

  /* trust — stack to one column on tablet */
  .trust-section .about-features {
    grid-template-columns: 1fr;
    gap: 16px;
    max-width: 640px;
  }
  .trust-section .about-feature { padding: 24px 22px; }
}

@media (max-width: 680px) {
  .hero-section.hero-slider {
    width: calc(100% - 20px);
    margin-top: 12px;
    border-radius: 15px;
  }
  .hero-slider-stage { min-height: 500px; aspect-ratio: 0.82 / 1; }
  .hero-slide > img.hero-image { object-position: 39% center; }
  .hero-slide-shade {
    background: linear-gradient(0deg, rgb(30 38 30 / 86%) 0%, rgb(30 38 30 / 50%) 38%, transparent 76%);
  }
  .hero-slide-copy {
    top: auto;
    right: 20px;
    bottom: 82px;
    left: 20px;
    width: auto;
    color: white;
    transform: none;
  }
  .hero-slide-eyebrow {
    margin-bottom: 8px;
    padding: 4px 10px;
    border-color: rgb(226 215 198 / 45%);
    background: rgb(30 38 30 / 35%);
    color: #E2D7C6;
    font-size: 8px;
  }
  .hero-slide-copy h2 {
    margin-bottom: 6px;
    color: white;
    font-size: clamp(28px, 8vw, 38px);
    line-height: 1.5;
  }
  .hero-slide-copy h2 em { color: #E6D9C5; }
  .hero-slide-copy p {
    max-width: 290px;
    margin: 0 0 14px auto;
    color: rgb(255 255 255 / 85%);
    font-size: 10px;
  }
  .hero-slide-cta {
    min-height: 42px;
    padding-inline: 16px;
    border-color: #EDE4D7;
    background: #EDE4D7;
    color: #354638;
    font-size: 10px;
  }
  .hero-slide-index {
    bottom: 24px; left: 20px;
    color: rgb(255 255 255 / 82%);
    font-size: 8px;
  }
  .hero-slide-index i { background: rgb(255 255 255 / 58%); }
  .hero-slider-controls { right: 12px; bottom: 16px; left: 12px; }
  .hero-slider-arrow {
    width: 34px; height: 34px;
    border-color: rgb(255 255 255 / 24%);
    background: rgb(250 250 247 / 90%);
  }
  .hero-slider-dots { gap: 6px; }
  .hero-slider-dots button { width: 7px; height: 7px; border-color: white; }
  .hero-slider-dots button.is-active { width: 20px; background: white; }
  .hero-note { display: none; }

  .categories-section.container { padding-top: 64px; }
  .category-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-auto-rows: clamp(190px, 48vw, 270px);
    gap: 10px;
  }
  .category-card { border-radius: 17px; }
  .category-content { right: 12px; bottom: 12px; left: 9px; gap: 7px; }
  .category-content strong { font-size: clamp(13px, 3.5vw, 17px); }
  .category-content b { flex-basis: 30px; width: 30px; height: 30px; }
  .category-content b .icon { width: 14px; height: 14px; }

  .brand-story-section { padding-block: 56px; }
  .brand-story-inner { grid-template-columns: 1fr; gap: 28px; }
  .brand-story-image { width: 86%; margin-inline: auto; }
  .brand-story-image img { height: 340px; }
  .brand-story-copy { padding: 0; }
  .brand-story-copy h2 { margin: 10px 0; font-size: 28px; }
  .brand-story-copy > p { font-size: 11px; line-height: 2.2; }

  .last-drops-section {
    width: calc(100% - 20px);
    margin-bottom: 56px;
    padding-top: 32px;
  }
  .last-drops-layout {
    grid-template-columns: 130px minmax(0, 1fr) !important;
    border-radius: 17px;
  }
  .last-drops-intro { min-height: 0; padding: 18px 10px; }
  .last-drops-intro h2 { font-size: 18px; margin-bottom: 10px; }
  .last-drops-kicker { margin-bottom: 10px; font-size: 8px; }
  .last-drops-all {
    align-self: center;
    width: 100% !important;
    padding: 8px 4px !important;
    margin-top: 12px;
    font-size: 9px;
    white-space: normal;
    text-align: center;
  }
  .last-drops-rail-shell { width: 100%; min-width: 0; padding: 14px 9px; }
  .last-drops-viewport { width: 100%; touch-action: pan-x; scroll-snap-type: x mandatory; }
  .last-drops-track { grid-auto-columns: 175px; gap: 10px; }
  .last-drops-product { min-height: 380px; padding: 9px; }
  .last-drops-product .product-info h3 { font-size: 12px; }
  .last-drops-product .add-to-cart-button { min-height: 40px; font-size: 10px; }

  .why-shahbaz-banner { width: calc(100% - 32px); margin-bottom: 60px; }
  .why-shahbaz-inner { grid-template-columns: 1fr; padding: 22px; gap: 20px; border-radius: 17px; }
  .why-text h3 { font-size: 13px; }
  .why-text p { font-size: 11px; }
  .why-icon svg { width: 26px; height: 26px; }

  .about-store-banner { width: calc(100% - 28px); margin-block: 22px; }
  .about-store-wrapper {
    grid-template-columns: minmax(0, 1fr) !important;
    min-height: 0;
    border-radius: 20px;
  }
  .about-store-content { grid-column: 1; grid-row: 1; padding: 30px 20px 26px; }
  .about-store-image { grid-column: 1; grid-row: 2; min-height: 230px; border-radius: 105px 0 0 0; }
  .about-store-image img { min-height: 230px; max-height: 280px; }
  .about-title { margin-bottom: 7px; font-size: 25px; }
  .about-subtitle { margin-bottom: 12px; font-size: 16px; }
  .about-desc { font-size: 12px; line-height: 2.15; }
  .about-features { margin-top: 22px; }
  .feature-item { gap: 7px; padding-inline: 6px; font-size: 10px; }
  .feature-item svg { width: 27px; height: 27px; }
  .feature-divider { min-height: 48px; }

  /* trust on mobile */
  .trust-section { padding-block: 20px 70px; }
  .trust-section .section-heading { margin-bottom: 24px; }
  .trust-section .about-features { gap: 12px; }
  .trust-section .about-feature {
    padding: 20px 18px;
    border-radius: 14px;
  }
  .trust-section .about-feature strong {
    font-size: 14px;
    padding-right: 42px;
    min-height: 34px;
  }
  .trust-section .about-feature strong::before {
    width: 30px;
    height: 30px;
  }
  .trust-section .about-feature p { font-size: 11px; line-height: 1.95; }
}

@media (max-width: 380px) {
  .category-grid { grid-auto-rows: 178px; gap: 8px; }
  .category-content { right: 9px; bottom: 10px; left: 7px; gap: 5px; }
  .category-content strong { font-size: 12px; }
  .category-content b { flex-basis: 26px; width: 26px; height: 26px; }
  .category-content b .icon { width: 12px; height: 12px; }

  .about-store-content { padding-inline: 13px; }
  .about-title { font-size: 22px; }
  .about-subtitle { font-size: 14px; }
  .feature-item { font-size: 9px; padding-inline: 4px; }

  .trust-section .about-feature { padding: 18px 16px; }
  .trust-section .about-feature strong { font-size: 13px; }
}

/* ============================================================
   9) MOTION
   ============================================================ */
@keyframes shahbaz-home-arrive {
  from { opacity: 0; transform: translateY(16px) scale(.994); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
body[data-page="home"] .hero-content > * {
  animation: shahbaz-home-arrive .7s var(--home-ease) both;
}
body[data-page="home"] .hero-content > :nth-child(1) { animation-delay: 90ms; }
body[data-page="home"] .hero-content > :nth-child(2) { animation-delay: 150ms; }
body[data-page="home"] .hero-content > :nth-child(3) { animation-delay: 220ms; }
body[data-page="home"] .hero-content > :nth-child(4) { animation-delay: 290ms; }

@media (prefers-reduced-motion: reduce) {
  .hero-slide,
  .hero-slider-arrow,
  .hero-slide-cta,
  .hero-slider-dots button,
  .hero-image,
  body[data-page="home"] .hero-content > *,
  .trust-section .about-feature {
    animation: none !important;
    transition: none !important;
  }
}
</style>
@endsection

@section('content')
@push('head')
    @if ($categories->isNotEmpty())
        <link rel="preload" as="image" href="{{ asset($categories->first()->card_image_path ?: $categories->first()->image_path) }}" fetchpriority="high">
    @endif
@endpush
<h1 class="visually-hidden">فروشگاه اینترنتی پوشاک شهباز</h1>
<section class="hero-section hero-slider" data-hero-slider role="region" aria-roledescription="اسلایدر" aria-label="معرفی کالکشن‌های شهباز">
    <div class="hero-slider-stage">
        @foreach ($categories as $index => $category)
            <article class="hero-slide {{ $index === 0 ? 'is-active' : '' }}" data-hero-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                <img class="hero-image" src="{{ asset($category->card_image_path ?: $category->image_path) }}" alt="{{ $category->name }}" width="1672" height="941" decoding="async" @if($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                <div class="hero-slide-shade"></div>
                <div class="hero-content hero-slide-copy">
                    <span class="hero-slide-eyebrow">کالکشن شهباز · {{ str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h2>{{ $category->name }}</h2>
                    <p>{{ $category->description }}</p>
                    <a class="button button-light hero-slide-cta" href="{{ route('storefront.categories.'.$category->slug) }}">مشاهده کالکشن <x-icon name="arrow" /></a>
                </div>
            </article>
        @endforeach
    </div>
    <div class="hero-slider-controls"><button class="icon-button hero-slider-arrow hero-slider-prev" type="button" data-hero-prev aria-label="اسلاید قبلی"><x-icon name="arrow" /></button><div class="hero-slider-dots">@foreach($categories as $index => $category)<button type="button" data-hero-dot="{{ $index }}" class="{{ $index === 0 ? 'is-active' : '' }}" aria-label="نمایش اسلاید {{ $index + 1 }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"></button>@endforeach</div><button class="icon-button hero-slider-arrow hero-slider-next" type="button" data-hero-next aria-label="اسلاید بعدی"><x-icon name="arrow" /></button></div>
    <div class="hero-note"><span>انتخابی برای سبک تو</span><i></i><span>SHAHBAZ</span></div>
</section>

<section class="categories-section container section-space">
    <div class="section-heading"><span class="section-kicker">دسته‌بندی‌ها</span><h2>برای هر سلیقه، یک انتخاب</h2><p>از پوشاک روزمره تا جزئیات تکمیل‌کننده استایل</p></div>
    <div class="category-grid">
        @foreach ($categories as $category)
            <a class="category-card category-{{ $category->slug }}" href="{{ route('storefront.categories.'.$category->slug) }}">
                <img src="{{ asset($category->tile_image_path ?: $category->image_path) }}" alt="{{ $category->name }}" width="800" height="1000" loading="lazy" decoding="async">
                <span class="category-overlay" aria-hidden="true"></span>
                <span class="category-content"><strong>{{ $category->name }}</strong><b><x-icon name="arrow" /></b></span>
            </a>
        @endforeach
    </div>
</section>

<section class="listing-section container section-space">
    <div class="section-heading section-heading-row"><div><span class="section-kicker">پیشنهاد شهباز</span><h2>انتخاب‌های محبوب</h2><p>چند پیشنهاد برای شروع یک استایل تازه</p></div><a class="text-link" href="{{ route('storefront.search') }}">مشاهده همه محصولات <x-icon name="arrow" /></a></div>
    <div class="product-grid">
        @forelse ($featuredProducts as $product)
            @include('partials.product-card', ['product' => $product, 'savedProductIds' => $savedProductIds ?? []])
        @empty
            <p class="empty-state">هنوز محصولی برای نمایش ثبت نشده است.</p>
        @endforelse
    </div>
</section>

<section class="brand-story-section" id="about">
    <div class="brand-story-inner container">
        <div class="brand-story-image"><img src="{{ asset('assets/images/editorial/collection-editorial.webp') }}" alt="مجموعه پوشاک شهباز" loading="lazy"></div>
        <div class="brand-story-copy"><span class="section-kicker">داستان شهباز</span><h2>سادگی، کیفیت و انتخاب آگاهانه</h2><p>در شهباز تلاش می‌کنیم انتخاب پوشاک را ساده‌تر کنیم؛ محصولاتی با فرم کاربردی و طراحی متعادل برای روزهای واقعی زندگی.</p><a class="button button-dark" href="{{ route('storefront.search') }}">شروع گشت‌وگذار <x-icon name="arrow" /></a></div>
    </div>
</section>

@if ($limitedProducts->isNotEmpty())
<section class="last-drops-section">
    <div class="last-drops-layout">
        <div class="last-drops-intro"><span class="last-drops-kicker">COLLECTED FOR YOU</span><h2>تک‌مانده‌ها</h2><p>تعدادی از انتخاب‌های محدود فروشگاه؛ برای دیدن جزئیات هر محصول وارد صفحه آن شو.</p><a class="last-drops-all" href="{{ route('storefront.search', ['remaining' => 1]) }}">مشاهده همه <x-icon name="arrow" /></a><small>موجودی در این مرحله صرفاً اطلاعات کاتالوگ نمونه است.</small></div>
        <div class="last-drops-rail-shell"><div class="product-grid">
            @foreach ($limitedProducts as $product)
                @include('partials.product-card', ['product' => $product, 'savedProductIds' => $savedProductIds ?? [], 'modifier' => 'last-drops-product', 'tagOverride' => 'کالکشن محدود'])
            @endforeach
        </div></div>
    </div>
</section>
@endif

<section class="trust-section container section-space"><div class="section-heading"><span class="section-kicker">تجربه خرید</span><h2>انتخابی ساده و مطمئن</h2></div><div class="about-features"><div class="about-feature"><strong>انتخاب شفاف</strong><p>جزئیات هر محصول پیش از افزودن به سبد قابل مشاهده است.</p></div><div class="about-feature"><strong>حساب کاربری</strong><p>اطلاعات حساب و فهرست انتخاب‌ها در فضای امن ذخیره می‌شوند.</p></div><div class="about-feature"><strong>پشتیبانی</strong><p>برای راهنمایی درباره محصولات با ما در تماس باش.</p></div></div></section>
@endsection


@push('scripts')
    <script>
/* SHAHBAZ inline script: home carousel. */
(() => {
  'use strict';
  const root = document.querySelector('[data-hero-slider]');
  if (!root) return;
  const slides = [...root.querySelectorAll('[data-hero-slide]')];
  const dots = [...root.querySelectorAll('[data-hero-dot]')];
  const previous = root.querySelector('[data-hero-prev]');
  const next = root.querySelector('[data-hero-next]');
  if (slides.length < 2 || dots.length !== slides.length) return;

  const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
  let current = 0;
  let timer = null;
  let pointerInside = false;
  let focusInside = false;
  let touchStartX = null;

  function show(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      const active = i === current;
      slide.classList.toggle('is-active', active);
      slide.setAttribute('aria-hidden', String(!active));
      slide.inert = !active;
    });
    dots.forEach((dot, i) => {
      const active = i === current;
      dot.classList.toggle('is-active', active);
      dot.setAttribute('aria-pressed', String(active));
    });
  }
  function stop() { if (timer) window.clearInterval(timer); timer = null; }
  function start() {
    stop();
    if (reduceMotion || document.hidden || pointerInside || focusInside) return;
    timer = window.setInterval(() => show(current + 1), 6200);
  }
  function pause() { stop(); }

  previous?.addEventListener('click', () => { show(current - 1); start(); });
  next?.addEventListener('click', () => { show(current + 1); start(); });
  dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.heroDot)); start(); }));
  root.addEventListener('mouseenter', () => { pointerInside = true; pause(); });
  root.addEventListener('mouseleave', () => { pointerInside = false; start(); });
  root.addEventListener('focusin', () => { focusInside = true; pause(); });
  root.addEventListener('focusout', (event) => {
    if (!root.contains(event.relatedTarget)) { focusInside = false; start(); }
  });
  root.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') { show(current + 1); start(); }
    if (event.key === 'ArrowRight') { show(current - 1); start(); }
  });
  root.addEventListener('touchstart', (event) => { touchStartX = event.changedTouches[0]?.clientX ?? null; pause(); }, { passive:true });
  root.addEventListener('touchend', (event) => {
    const endX = event.changedTouches[0]?.clientX;
    if (touchStartX !== null && endX !== undefined) {
      const delta = endX - touchStartX;
      if (Math.abs(delta) > 42) show(delta < 0 ? current + 1 : current - 1);
    }
    touchStartX = null; start();
  }, { passive:true });
  document.addEventListener('visibilitychange', () => document.hidden ? pause() : start());
  show(0);
  start();
})();
    </script>
@endpush
