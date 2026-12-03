@extends('layouts.storefront')
@section('title', $category->name.' | شهباز')
@section('description', $category->description)
@section('page-type', 'category')

@section('page-styles')
<style>
/* SHAHBAZ inline styles: category page — rebuilt structure. */

/* ============================================================
   0) TOKENS
   ============================================================ */
:root {
  --cat-radius-lg: 24px;
  --cat-radius-md: 16px;
  --cat-radius-sm: 10px;
  --cat-shadow-soft: 0 14px 40px -18px rgb(36 36 36 / 22%);
  --cat-shadow-hover: 0 22px 54px -22px rgb(36 36 36 / 30%);
  --cat-ease: cubic-bezier(.22, .68, 0, 1);
}

/* ============================================================
   1) HERO — full-bleed image, controlled aspect ratio
   ============================================================ */
.category-hero {
  position: relative;
  width: 100%;
  aspect-ratio: 16 / 7;
  max-height: 620px;
  min-height: 380px;
  overflow: hidden;
  background: #E9E0D5;
  isolation: isolate;
}
.category-hero > img {
  position: absolute;
  inset: 0;
  z-index: -2;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center 42%;
}
/* Soft two-layer overlay for legibility without hiding the image */
.category-hero-overlay {
  position: absolute;
  inset: 0;
  z-index: -1;
  background:
    linear-gradient(270deg, rgb(36 36 36 / 82%) 0%, rgb(36 36 36 / 34%) 55%, rgb(36 36 36 / 6%) 100%),
    linear-gradient(0deg, rgb(36 36 36 / 28%) 0%, transparent 40%);
}

/* Copy sits inside a container, but the hero itself is full-bleed */
.category-hero-copy {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  height: 100%;
  max-width: 1760px;
  margin-inline: auto;
  padding: clamp(28px, 5vw, 64px) clamp(20px, 6vw, 96px);
  color: #fff;
  text-align: right;
}

/* Breadcrumb */
.category-hero-copy .breadcrumb {
  display: inline-flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 14px;
  color: rgb(255 255 255 / 70%);
  font-size: 11px;
  letter-spacing: .04em;
}
.category-hero-copy .breadcrumb a {
  color: rgb(255 255 255 / 92%);
  text-decoration: none;
  transition: color .2s ease;
}
.category-hero-copy .breadcrumb a:hover { color: #D1C2A8; }
.category-hero-copy .breadcrumb span:last-child { color: #D1C2A8; }

.category-hero-copy .section-kicker {
  display: inline-block;
  align-self: flex-start;
  margin-bottom: 10px;
  padding: 6px 14px;
  border: 1px solid rgb(209 194 168 / 55%);
  border-radius: 999px;
  background: rgb(255 255 255 / 8%);
  color: #D1C2A8;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: .18em;
  backdrop-filter: blur(6px);
}

.category-hero-copy h1 {
  margin: 0 0 12px;
  color: #fff;
  font-size: clamp(34px, 5vw, 62px);
  font-weight: 700;
  letter-spacing: -.055em;
  line-height: 1.25;
  text-shadow: 0 2px 14px rgb(0 0 0 / 28%);
}

.category-hero-copy p {
  max-width: 540px;
  margin: 0;
  color: rgb(255 255 255 / 88%);
  font-size: 13px;
  line-height: 2;
  font-weight: 300;
  text-shadow: 0 1px 6px rgb(0 0 0 / 22%);
}

/* Highlights */
.category-highlights {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 22px;
}
.category-highlights span {
  padding: 7px 14px;
  border: 1px solid rgb(183 165 138 / 50%);
  border-radius: 999px;
  background: rgb(255 255 255 / 10%);
  color: #F3F3EF;
  font-size: 10px;
  font-weight: 500;
  backdrop-filter: blur(6px);
}
/* ============================================================
   2) SECTION HEADING + SORT
   ============================================================ */
.listing-section.container {
  width: min(calc(100% - clamp(16px, 2.5vw, 40px)), 1680px) !important;
  max-width: none !important;
  margin-inline: auto !important;
  padding-inline: 0 !important;
  padding-top: 64px;
}
.listing-section .section-heading {
  margin-bottom: 22px;
  padding-inline: clamp(2px, 0.4vw, 6px);
}

.listing-sort {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #858585;
  font-size: 11px;
}
.listing-sort label { color: var(--muted); font-weight: 500; }
.listing-sort select {
  min-width: 160px;
  height: 44px;
  padding: 0 14px;
  border: 1px solid var(--line);
  border-radius: var(--cat-radius-sm);
  outline: none;
  background: var(--white);
  color: var(--espresso);
  font-size: 12px;
  cursor: pointer;
  transition: border-color .2s ease, box-shadow .2s ease;
}
.listing-sort select:hover { border-color: rgb(183 165 138 / 65%); }
.listing-sort select:focus {
  border-color: var(--terracotta);
  box-shadow: 0 0 0 3px rgb(183 165 138 / 22%);
}

/* ============================================================
   3) LAYOUT — near-edge, 4-column grid
   ============================================================ */
.listing-content-layout {
  display: grid;
  grid-template-columns: 260px minmax(0, 1fr);
  align-items: start;
  gap: clamp(14px, 1.6vw, 24px);
  direction: rtl;
  width: 100%;
}

/* ============================================================
   4) FILTER SIDEBAR
   ============================================================ */
.category-filter-sidebar {
  position: sticky;
  top: 105px;
  align-self: start;
  overflow: hidden;
  margin: 0;
  border: 1px solid #E6E6DF;
  border-radius: var(--cat-radius-md);
  background: #fff;
  box-shadow: 0 8px 26px -18px rgb(36 36 36 / 18%);
}
.filter-panel-inner { padding: 22px 20px 18px; }

.filter-panel-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding-bottom: 16px;
}
.filter-panel-heading .eyebrow {
  color: var(--olive);
  font-size: 9px;
  font-weight: 700;
  letter-spacing: .16em;
}
.filter-panel-heading h3 {
  margin: 4px 0 0;
  color: var(--espresso);
  font-size: 18px;
  font-weight: 700;
  letter-spacing: -.02em;
}
.filter-panel-heading p {
  margin: 4px 0 0;
  color: #92948B;
  font-size: 10px;
  line-height: 1.7;
}
.filter-count-badge {
  display: grid;
  min-width: 28px;
  height: 28px;
  padding-inline: 6px;
  place-items: center;
  border-radius: 50%;
  background: #F0F1EB;
  color: var(--olive);
  font-size: 11px;
  font-weight: 700;
}
.filter-count-badge[hidden] { display: none; }

.filter-group { padding: 17px 0; border-top: 1px solid #EFEFEA; }
.filter-group h4 {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 0 0 12px;
  color: #474A43;
  font-size: 11px;
  font-weight: 700;
}
.filter-group h4 small { color: #A0A198; font-size: 9px; font-weight: 400; }

.filter-price-fields {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 12px minmax(0, 1fr);
  align-items: end;
  gap: 6px;
}
.filter-price-fields label {
  display: flex;
  flex-direction: column;
  gap: 5px;
  color: #8D8F86;
  font-size: 9px;
}
.filter-price-fields input {
  width: 100%;
  min-width: 0;
  height: 42px;
  padding: 0 10px;
  border: 1px solid #E5E6DF;
  border-radius: 9px;
  outline: 0;
  background: #FAFAF7;
  color: var(--espresso);
  font: inherit;
  font-size: 11px;
  transition: border-color .2s ease, box-shadow .2s ease;
}
.filter-price-fields input:hover { border-color: rgb(183 165 138 / 55%); }
.filter-price-fields input:focus {
  border-color: var(--olive);
  box-shadow: 0 0 0 3px rgb(53 70 56 / 8%);
}
.filter-price-fields > i {
  padding-bottom: 11px;
  color: #B3B4AA;
  font-style: normal;
  text-align: center;
}
.filter-range-note { margin-top: 8px; color: #A1A298; font-size: 9px; }

.filter-choice-list { display: flex; flex-wrap: wrap; gap: 8px; }
.filter-choice {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 34px;
  padding: 6px 10px;
  border: 1px solid #E7E7E0;
  border-radius: 8px;
  background: #fff;
  color: #696C64;
  font-size: 9px;
  cursor: pointer;
  transition: border-color .18s ease, background .18s ease, color .18s ease;
}
.filter-choice:hover { border-color: #A8B09F; }
.filter-choice.is-selected,
.filter-choice:has(input:checked) {
  border-color: var(--olive);
  background: #F2F4EF;
  color: var(--olive);
}
.filter-color-dot {
  width: 14px;
  height: 14px;
  border: 1px solid rgb(36 36 36 / 14%);
  border-radius: 50%;
  background: var(--filter-swatch, #B7A58A);
  flex-shrink: 0;
}
.filter-size-choice { min-width: 42px; justify-content: center; }
.filter-sale-group { padding-bottom: 18px; }

.filter-size-choice input,
.filter-choice input,
.filter-choice input[type="checkbox"] {
  position: absolute;
  width: 1px;
  height: 1px;
  opacity: 0;
  pointer-events: none;
}
.filter-size-choice span,
.filter-choice span {
  display: inline-flex;
  min-width: 38px;
  min-height: 34px;
  align-items: center;
  justify-content: center;
  padding: 0 12px;
  border-radius: 8px;
  color: inherit;
  font-size: 10px;
  font-weight: 500;
  transition: background .2s ease, color .2s ease;
}
.filter-size-choice input:checked + span,
.filter-choice input:checked + span {
  background: var(--espresso);
  color: #fff;
}
.filter-size-choice input:focus-visible + span,
.filter-choice input:focus-visible + span {
  outline: 2px solid var(--muted-gold);
  outline-offset: 2px;
}

.filter-switch-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  cursor: pointer;
}
.filter-switch-row > span { display: flex; flex-direction: column; gap: 3px; }
.filter-switch-row strong { color: #4C4E47; font-size: 10px; font-weight: 700; }
.filter-switch-row small { color: #9A9C93; font-size: 9px; }
.filter-switch-row input { position: absolute; width: 1px; height: 1px; opacity: 0; }
.filter-switch-row > i {
  position: relative;
  flex: 0 0 38px;
  width: 38px;
  height: 22px;
  border-radius: 20px;
  background: #E5E6DF;
  transition: background .24s ease;
}
.filter-switch-row > i::after {
  position: absolute;
  top: 3px;
  right: 3px;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: #fff;
  box-shadow: 0 1px 3px rgb(0 0 0 / 16%);
  content: "";
  transition: transform .24s var(--cat-ease);
}
.filter-switch-row input:checked + i { background: var(--olive); }
.filter-switch-row input:checked + i::after { transform: translateX(-16px); }
.filter-switch-row input:focus-visible + i {
  outline: 3px solid rgb(183 165 138 / 65%);
  outline-offset: 3px;
}

.filter-panel-actions { display: grid; gap: 10px; }
.filter-apply-button {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  min-height: 47px;
  padding: 0 16px;
  border: 1px solid #E2E3DC;
  border-radius: 10px;
  background: #E9EAE5;
  color: #777A71;
  font-size: 11px;
  font-weight: 600;
  cursor: pointer;
  transition: background .2s ease, color .2s ease, border-color .2s ease, transform .2s var(--cat-ease);
}
.filter-apply-button > span {
  display: inline-grid;
  min-width: 28px;
  height: 24px;
  padding-inline: 6px;
  place-items: center;
  border-radius: 12px;
  background: rgb(0 0 0 / 6%);
  font-size: 10px;
  font-weight: 700;
}
.filter-apply-button:hover { transform: translateY(-1px); }
.filter-apply-button.is-ready {
  border-color: var(--olive);
  background: var(--olive);
  color: #fff;
}
.filter-apply-button.is-ready > span { background: rgb(255 255 255 / 18%); }

.filter-reset-button {
  display: block;
  padding: 10px;
  border: 1px solid var(--line);
  border-radius: 10px;
  background: transparent;
  color: var(--muted);
  font-size: 10px;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  transition: color .2s ease, border-color .2s ease, background .2s ease;
}
.filter-reset-button:hover {
  color: var(--espresso);
  border-color: rgb(183 165 138 / 55%);
  background: #FAFAF7;
}
.filter-sidebar-close { display: none; }

/* ============================================================
   5) RESULTS — 4 columns
   ============================================================ */
.listing-results {
  min-width: 0;
  margin: 0;
}
.listing-results .listing-grid {
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 26px 16px;
  width: 100%;
}
.listing-results .product-card[hidden] { display: none !important; }

.filter-empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
  padding: 32px 18px;
  border: 1px dashed #DADCD2;
  border-radius: var(--cat-radius-md);
  color: #888A82;
  text-align: center;
}
.filter-empty-state > span {
  display: grid;
  width: 54px;
  height: 54px;
  margin-bottom: 14px;
  place-items: center;
  border: 1px solid #E7E8E0;
  border-radius: 50%;
  color: var(--olive);
  font-size: 27px;
}
.filter-empty-state h3 { margin: 0; color: var(--espresso); font-size: 15px; font-weight: 700; }
.filter-empty-state p { margin: 6px 0 16px; font-size: 10px; }
.filter-empty-state button {
  padding: 9px 16px;
  border: 1px solid var(--olive);
  border-radius: 8px;
  background: transparent;
  color: var(--olive);
  font-size: 10px;
  cursor: pointer;
  transition: background .2s ease, color .2s ease;
}
.filter-empty-state button:hover { background: var(--olive); color: #fff; }

/* ============================================================
   6) MOBILE TRIGGER + BACKDROP
   ============================================================ */
.mobile-filter-trigger { display: none; }

.filter-backdrop {
  position: fixed;
  z-index: 119;
  inset: 0;
  background: rgb(25 29 25 / 48%);
  backdrop-filter: blur(2px);
  animation: cat-fade-in .22s ease both;
}
.filter-backdrop[hidden] { display: none; }
@keyframes cat-fade-in {
  from { opacity: 0; }
  to   { opacity: 1; }
}

/* ============================================================
   7) RESPONSIVE — step-down columns + edge-tight on mobile
   ============================================================ */
@media (max-width: 1200px) {
  .listing-content-layout {
    grid-template-columns: 240px minmax(0, 1fr);
  }
  .listing-results .listing-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px 14px;
  }
}

@media (max-width: 900px) {
  .listing-content-layout {
    grid-template-columns: 220px minmax(0, 1fr);
    gap: 16px;
  }
  .listing-results .listing-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 12px;
  }
  .filter-panel-inner { padding-inline: 14px; }
}

@media (max-width: 680px) {
  .listing-section.container {
    width: calc(100% - 16px) !important;
  }
  .listing-content-layout {
    display: block;
    gap: 0;
  }
  .listing-results .listing-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 10px;
  }
}

/* ============================================================
   7) ANIMATIONS
   ============================================================ */
@keyframes shahbaz-category-arrive {
  from { opacity: 0; transform: translateY(12px); }
  to   { opacity: 1; transform: translateY(0); }
}
body[data-page="category"] #page-main.page-motion-enter {
  animation: shahbaz-category-arrive .55s var(--cat-ease) both;
}
.category-hero > img {
  animation: shahbaz-image-settle 1.2s var(--cat-ease) both;
}
body[data-page="category"] .category-hero-copy > * {
  animation: shahbaz-product-arrive .58s var(--cat-ease) both;
}
body[data-page="category"] .category-hero-copy > :nth-child(1) { animation-delay: 80ms; }
body[data-page="category"] .category-hero-copy > :nth-child(2) { animation-delay: 140ms; }
body[data-page="category"] .category-hero-copy > :nth-child(3) { animation-delay: 200ms; }
body[data-page="category"] .category-hero-copy > :nth-child(4) { animation-delay: 260ms; }

/* ============================================================
   8) RESPONSIVE — hero aspect shifts gracefully
   ============================================================ */
@media (max-width: 1100px) {
  .listing-content-layout {
    grid-template-columns: 250px minmax(0, 1fr);
    gap: 22px;
  }
  .listing-results .listing-grid { gap: 22px 14px; }
}

@media (max-width: 900px) {
  .listing-content-layout {
    grid-template-columns: 230px minmax(0, 1fr);
    gap: 18px;
  }
  .filter-panel-inner { padding-inline: 14px; }
  .listing-results .listing-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .category-hero { aspect-ratio: 16 / 9; }
}

@media (max-width: 680px) {
  /* Mobile: hero becomes portrait-ish so the full subject stays visible */
  .category-hero {
    aspect-ratio: 4 / 5;
    max-height: 620px;
    min-height: 480px;
  }
  .category-hero > img { object-position: center 38%; }
  .category-hero-overlay {
    background:
      linear-gradient(0deg, rgb(36 36 36 / 88%) 0%, rgb(36 36 36 / 34%) 55%, rgb(36 36 36 / 6%) 100%);
  }
  .category-hero-copy {
    justify-content: flex-end;
    padding: 32px 20px 30px;
  }
  .category-hero-copy .breadcrumb { font-size: 10px; margin-bottom: 10px; }
  .category-hero-copy .section-kicker { font-size: 9px; padding: 5px 12px; }
  .category-hero-copy h1 { font-size: 32px; margin-bottom: 8px; }
  .category-hero-copy p { font-size: 11px; line-height: 2; }
  .category-highlights { gap: 6px; margin-top: 16px; }
  .category-highlights span { padding: 5px 10px; font-size: 8px; }

  .listing-section.container { padding-top: 48px; }
  .listing-sort { width: 100%; justify-content: space-between; }
  .listing-sort select { flex: 1; max-width: 220px; height: 42px; }

  .listing-content-layout { display: block; }
  .category-filter-sidebar { display: none; }
  .listing-results .listing-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px 12px;
  }

  .mobile-filter-trigger {
    position: fixed;
    z-index: 125;
    left: 15px;
    right: auto;
    bottom: calc(77px + env(safe-area-inset-bottom));
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 46px;
    padding: 0 14px 0 12px;
    border: 1px solid rgb(255 255 255 / 22%);
    border-radius: 999px;
    background: var(--olive);
    color: #fff;
    box-shadow: 0 10px 26px -8px rgb(36 36 36 / 35%);
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: transform .2s var(--cat-ease), box-shadow .2s ease;
  }
  .mobile-filter-trigger:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px -8px rgb(36 36 36 / 42%);
  }
  .mobile-filter-trigger-icon {
    display: grid;
    width: 18px;
    height: 18px;
    place-items: center;
  }
  .mobile-filter-trigger-icon svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.5;
    stroke-linecap: round;
  }
  .mobile-filter-trigger b {
    display: grid;
    min-width: 22px;
    height: 22px;
    padding-inline: 4px;
    place-items: center;
    border-radius: 50%;
    background: rgb(255 255 255 / 20%);
    font-size: 9px;
  }
  .mobile-filter-trigger b[hidden] { display: none; }

  .category-filter-sidebar.is-mobile-open {
    position: fixed;
    z-index: 121;
    top: 5vh;
    right: 5vw;
    bottom: 5vh;
    left: 5vw;
    display: block;
    overflow-y: auto;
    border-radius: var(--cat-radius-md);
    background: #fff;
    box-shadow: 0 25px 80px rgb(0 0 0 / 25%);
    animation: cat-modal-in .26s var(--cat-ease) both;
  }
  .filter-sidebar-close {
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border: 1px solid var(--line);
    border-radius: 50%;
    background: #fff;
    font-size: 20px;
    cursor: pointer;
    transition: background .2s ease, border-color .2s ease;
  }
  .filter-sidebar-close:hover {
    background: #FAFAF7;
    border-color: rgb(183 165 138 / 55%);
  }
  .filter-panel-inner { padding: 18px 16px 16px; }
  .filter-choice { min-height: 38px; padding-inline: 11px; }
  .filter-size-choice span,
  .filter-choice span { min-height: 38px; font-size: 11px; }
}

@keyframes cat-modal-in {
  from { opacity: 0; transform: translateY(15px); }
  to   { opacity: 1; transform: translateY(0); }
}

@media (max-width: 380px) {
  .category-hero { min-height: 440px; }
  .category-hero-copy h1 { font-size: 28px; }
  .listing-results .listing-grid { gap: 20px 10px; }
}

/* ============================================================
   9) MOTION PREFERENCES
   ============================================================ */
@media (prefers-reduced-motion: reduce) {
  body[data-page="category"] .category-hero-copy > *,
  body[data-page="category"] #page-main.page-motion-enter,
  .category-hero > img,
  .filter-backdrop,
  .category-filter-sidebar.is-mobile-open,
  .mobile-filter-trigger {
    animation: none !important;
    transition: none !important;
  }
}
</style>
@endsection

@section('content')
<section class="category-hero category-{{ $category->slug }}">
    <img src="{{ asset($category->image_path) }}" alt="{{ $category->name }}" width="1122" height="1402" fetchpriority="high" decoding="async">
    <div class="category-hero-overlay" aria-hidden="true"></div>
    <div class="category-hero-copy">
        <nav class="breadcrumb" aria-label="مسیر صفحه">
            <a href="{{ route('storefront.home') }}">خانه</a>
            <span>/</span>
            <span>{{ $category->name }}</span>
        </nav>
        <span class="section-kicker">انتخابی برای سبک تو</span>
        <h1>{{ $category->name }}</h1>
        <p>{{ $category->description }}</p>
        @if(!empty($category->features))
            <div class="category-highlights">
                @foreach($category->features as $feature)
                    <span>{{ $feature }}</span>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="listing-section container section-space">
    <div class="section-heading section-heading-row">
        <div>
            <span class="section-kicker">کالکشن شهباز</span>
            <h2>محصولات {{ $category->name }}</h2>
            <p>{{ $products->total() }} محصول</p>
        </div>
        <form method="GET" class="listing-sort">
            <label for="product-sort">مرتب‌سازی</label>
            <select id="product-sort" name="sort" data-submit-on-change>
                <option value="featured" @selected($sort === 'featured')>پیشنهادی</option>
                <option value="price-asc" @selected($sort === 'price-asc')>ارزان‌ترین</option>
                <option value="price-desc" @selected($sort === 'price-desc')>گران‌ترین</option>
                <option value="discount" @selected($sort === 'discount')>بیشترین تخفیف</option>
            </select>
            @foreach($filters['sizes'] as $size)<input type="hidden" name="sizes[]" value="{{ $size }}">@endforeach
            @foreach($filters['colors'] as $color)<input type="hidden" name="colors[]" value="{{ $color }}">@endforeach
            @if($filters['min_price'] !== null)<input type="hidden" name="min_price" value="{{ $filters['min_price'] }}">@endif
            @if($filters['max_price'] !== null)<input type="hidden" name="max_price" value="{{ $filters['max_price'] }}">@endif
            @if($filters['sale'])<input type="hidden" name="sale" value="1">@endif
        </form>
    </div>

    <div class="listing-content-layout">
        <aside class="category-filter-sidebar" id="category-filter-sidebar" aria-label="فیلتر محصولات">
            <div class="filter-panel-inner">
                <div class="filter-panel-heading">
                    <div>
                        <span class="eyebrow">انتخاب دقیق‌تر</span>
                        <h3>فیلترهای محصولات</h3>
                        <p>نتایج را مطابق سلیقه‌ات محدود کن.</p>
                    </div>
                    <button class="icon-button filter-sidebar-close" type="button" data-filter-close aria-label="بستن فیلترها">×</button>
                    <span class="filter-count-badge" @if($selectedFilterCount === 0) hidden @endif>{{ $selectedFilterCount }}</span>
                </div>
                <form method="GET" action="{{ route('storefront.categories.'.$category->slug) }}" id="category-filter-form">
                    <input type="hidden" name="sort" value="{{ $sort }}">
                    <section class="filter-group">
                        <h4>محدوده قیمت <small>تومان</small></h4>
                        <div class="filter-price-fields">
                            <label><span>از</span><input type="number" name="min_price" min="0" inputmode="numeric" placeholder="حداقل" value="{{ $filters['min_price'] }}"></label>
                            <i>—</i>
                            <label><span>تا</span><input type="number" name="max_price" min="0" inputmode="numeric" placeholder="حداکثر" value="{{ $filters['max_price'] }}"></label>
                        </div>
                        <div class="filter-range-note">از {{ number_format($minCatalogPrice) }} تا {{ number_format($maxCatalogPrice) }}</div>
                    </section>
                    @if($availableColors->isNotEmpty())
                    <section class="filter-group">
                        <h4>رنگ محصول</h4>
                        <div class="filter-choice-list">
                            @foreach($availableColors as $color)
                                <label class="filter-choice">
                                    <input type="checkbox" name="colors[]" value="{{ $color }}" @checked(in_array($color,$filters['colors'],true))>
                                    <i class="filter-color-dot" aria-hidden="true"></i>
                                    <span>{{ $color }}</span>
                                </label>
                            @endforeach
                        </div>
                    </section>
                    @endif
                    @if($availableSizes->isNotEmpty())
                    <section class="filter-group">
                        <h4>سایز</h4>
                        <div class="filter-choice-list">
                            @foreach($availableSizes as $size)
                                <label class="filter-choice filter-size-choice">
                                    <input type="checkbox" name="sizes[]" value="{{ $size }}" @checked(in_array($size,$filters['sizes'],true))>
                                    <span>{{ $size }}</span>
                                </label>
                            @endforeach
                        </div>
                    </section>
                    @endif
                    <section class="filter-group filter-sale-group">
                        <label class="filter-switch-row">
                            <span><strong>فقط محصولات تخفیف‌دار</strong><small>نمایش قیمت‌های دارای تخفیف</small></span>
                            <input type="checkbox" name="sale" value="1" @checked($filters['sale'])>
                            <i aria-hidden="true"></i>
                        </label>
                    </section>
                    <div class="filter-panel-actions">
                        <button class="filter-apply-button" type="submit">اعمال فیلترها <span>{{ $products->total() }}</span></button>
                        <a class="filter-reset-button" href="{{ route('storefront.categories.'.$category->slug) }}">پاک کردن فیلترها</a>
                    </div>
                </form>
            </div>
        </aside>

        <div class="listing-results">
            <button type="button" class="mobile-filter-trigger" data-filter-open>
                <span class="mobile-filter-trigger-icon" aria-hidden="true">☷</span>
                <span>فیلتر محصولات</span>
                <b>{{ $selectedFilterCount }}</b>
            </button>
            @if ($products->count())
                <div class="product-grid listing-grid">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product, 'savedProductIds' => $savedProductIds ?? []])
                    @endforeach
                </div>
            @else
                <div class="empty-state large-empty-state">
                    <div class="empty-state-icon"><x-icon name="search" /></div>
                    <h2>با این فیلترها محصولی پیدا نشد</h2>
                    <p>یکی از فیلترها را تغییر بده یا همه را پاک کن.</p>
                    <a class="button button-light" href="{{ route('storefront.categories.'.$category->slug) }}">پاک کردن فیلترها</a>
                </div>
            @endif
            <div class="pagination-wrap">{{ $products->links('vendor.pagination.shahbaz') }}</div>
        </div>
    </div>
</section>
<div class="filter-backdrop" data-filter-backdrop hidden></div>
@endsection

@push('scripts')
    <script>
/* SHAHBAZ inline script: category filters. */
(() => {
  'use strict';
  const sidebar = document.querySelector('#category-filter-sidebar');
  const trigger = document.querySelector('[data-filter-open]');
  const backdrop = document.querySelector('[data-filter-backdrop]');
  const closeButton = document.querySelector('[data-filter-close]');
  if (!sidebar || !trigger || !backdrop) return;

  document.querySelectorAll('[data-submit-on-change]').forEach((control) => {
    control.addEventListener('change', () => control.form?.requestSubmit());
  });

  const setOpen = (open) => {
    sidebar.classList.toggle('is-mobile-open', open);
    backdrop.hidden = !open;
    document.body.classList.toggle('filter-modal-open', open);
    trigger.setAttribute('aria-expanded', String(open));
    if (open) closeButton?.focus(); else trigger.focus({ preventScroll: true });
  };
  trigger.addEventListener('click', () => setOpen(true));
  closeButton?.addEventListener('click', () => setOpen(false));
  backdrop.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && sidebar.classList.contains('is-mobile-open')) setOpen(false); });

  const colors = { 'عاجی':'#F0EBDD', 'سفید':'#FFFFFF', 'خاکی':'#B7A58A', 'اسپرسو':'#44362F', 'سبز زیتونی':'#66735A', 'سبز':'#82916F', 'مشکی':'#242424', 'بژ گرم':'#D4C0A5', 'قهوه‌ای':'#806247', 'قهوه ای':'#806247' };
  sidebar.querySelectorAll('.filter-color-dot').forEach((dot) => {
    const label = dot.closest('label');
    const value = label?.querySelector('input')?.value;
    if (value) dot.style.setProperty('--filter-swatch', colors[value] || '#B7A58A');
  });
})();
    </script>
@endpush
