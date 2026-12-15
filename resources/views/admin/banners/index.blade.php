@extends('admin.layouts.app')

@section('title', 'مدیریت اسلایدر سایت')
@section('breadcrumb', 'اسلایدر سایت')

@push('styles')
<style>
    .banner-admin {
        --ba-ink: #26342a;
        --ba-muted: #788379;
        --ba-green: #354638;
        --ba-green-dark: #29372b;
        --ba-line: #e4e9e2;
        --ba-soft: #f3f6f1;
        --ba-white: #fff;
        color: var(--ba-ink);
        direction: rtl;
    }

    .ba-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 22px;
    }

    .ba-header h1 {
        margin: 0;
        color: var(--ba-ink);
        font-size: clamp(23px, 2.4vw, 30px);
        font-weight: 800;
    }

    .ba-header p {
        margin: 7px 0 0;
        color: var(--ba-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .ba-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ba-count {
        padding: 9px 13px;
        border: 1px solid var(--ba-line);
        border-radius: 999px;
        background: var(--ba-white);
        color: var(--ba-green);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ba-button {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .18s ease, color .18s ease, transform .18s ease;
    }

    .ba-button:hover {
        transform: translateY(-1px);
    }

    .ba-button-primary {
        background: var(--ba-green);
        color: #fff;
    }

    .ba-button-primary:hover {
        background: var(--ba-green-dark);
        color: #fff;
    }

    .ba-button-secondary {
        border-color: var(--ba-line);
        background: #fff;
        color: var(--ba-green);
    }

    .ba-button-secondary:hover {
        background: var(--ba-soft);
    }

    .ba-button-danger {
        border-color: #f0d7d2;
        background: #fff5f3;
        color: #9c3d32;
    }

    .ba-button-danger:hover {
        background: #fde9e5;
    }

    .ba-alert {
        margin-bottom: 17px;
        padding: 13px 15px;
        border: 1px solid;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.8;
    }

    .ba-alert-success {
        border-color: #d7e8d4;
        background: #eff7ee;
        color: #355d3d;
    }

    .ba-alert-error {
        border-color: #f0d7d0;
        background: #fff3f0;
        color: #8c4a3f;
    }

    .ba-alert-error ul {
        margin: 0;
        padding-right: 20px;
    }

    .ba-list {
        display: grid;
        gap: 15px;
    }

    .ba-card {
        display: grid;
        grid-template-columns: minmax(210px, 310px) minmax(0, 1fr);
        overflow: hidden;
        border: 1px solid var(--ba-line);
        border-radius: 17px;
        background: var(--ba-white);
        box-shadow: 0 5px 20px rgba(32,43,34,.045);
    }

    .ba-preview {
        position: relative;
        min-height: 190px;
        overflow: hidden;
        background: #e8ece5;
    }

    .ba-preview img {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 190px;
        object-fit: cover;
    }

    .ba-status {
        position: absolute;
        top: 12px;
        right: 12px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 999px;
        background: rgba(255,255,255,.93);
        color: #526052;
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(7px);
    }

    .ba-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #9ba39a;
        content: "";
    }

    .ba-status-active {
        color: #32633b;
    }

    .ba-status-active::before {
        background: #4a9a58;
    }

    .ba-card-body {
        display: flex;
        min-width: 0;
        flex-direction: column;
        justify-content: space-between;
        gap: 18px;
        padding: 19px 21px;
    }

    .ba-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }

    .ba-order {
        flex: 0 0 auto;
        padding: 6px 9px;
        border-radius: 8px;
        background: var(--ba-soft);
        color: var(--ba-green);
        font-size: 11px;
        font-weight: 800;
    }

    .ba-eyebrow {
        margin: 0 0 4px;
        color: #71836c;
        font-size: 11px;
        font-weight: 700;
    }

    .ba-card h2 {
        margin: 0;
        color: var(--ba-ink);
        font-size: 18px;
        font-weight: 800;
    }

    .ba-description {
        display: -webkit-box;
        overflow: hidden;
        margin: 9px 0 0;
        color: var(--ba-muted);
        font-size: 12px;
        line-height: 1.9;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .ba-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 17px;
        color: var(--ba-muted);
        font-size: 11px;
    }

    .ba-meta strong {
        color: #465348;
        font-weight: 700;
    }

    .ba-card-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding-top: 13px;
        border-top: 1px solid #edf0eb;
    }

    .ba-card-actions form {
        margin: 0;
    }

    .ba-empty {
        padding: 52px 20px;
        border: 1px dashed #d6dfd3;
        border-radius: 17px;
        background: #fbfcfa;
        text-align: center;
    }

    .ba-empty-icon {
        display: grid;
        width: 58px;
        height: 58px;
        margin: 0 auto 13px;
        place-items: center;
        border-radius: 17px;
        background: var(--ba-soft);
        color: var(--ba-green);
        font-size: 25px;
    }

    .ba-empty h2 {
        margin: 0 0 6px;
        color: var(--ba-ink);
        font-size: 17px;
    }

    .ba-empty p {
        margin: 0 0 17px;
        color: var(--ba-muted);
        font-size: 12px;
    }

    .ba-pagination {
        margin-top: 20px;
    }

    body.dark .banner-admin {
        --ba-ink: #edf2ed;
        --ba-muted: #aab6ab;
        --ba-green: #bed0bf;
        --ba-green-dark: #d4e0d4;
        --ba-line: #39483c;
        --ba-soft: #26342a;
        --ba-white: #202c23;
    }

    body.dark .ba-card,
    body.dark .ba-count,
    body.dark .ba-button-secondary {
        background: var(--ba-white);
        color: var(--ba-ink);
    }

    body.dark .ba-card h2,
    body.dark .ba-meta strong {
        color: var(--ba-ink);
    }

    @media (max-width: 760px) {
        .ba-header {
            align-items: stretch;
            flex-direction: column;
        }

        .ba-header-actions {
            justify-content: space-between;
        }

        .ba-card {
            grid-template-columns: 1fr;
        }

        .ba-preview,
        .ba-preview img {
            min-height: 190px;
            max-height: 270px;
        }
    }

    @media (max-width: 480px) {
        .ba-card-body {
            padding: 16px;
        }

        .ba-card h2 {
            font-size: 16px;
        }

        .ba-card-actions {
            align-items: stretch;
        }

        .ba-card-actions .ba-button {
            flex: 1 1 auto;
        }

        .ba-count {
            font-size: 11px;
        }
    }
</style>
@endpush

@section('content')
<div class="banner-admin">

    <header class="ba-header">
        <div>
            <h1>اسلایدر صفحهٔ اصلی</h1>
            <p>تصویرها و پیام‌هایی را که در اسلایدر صفحهٔ اصلی نمایش داده می‌شوند مدیریت کن.</p>
        </div>

        <div class="ba-header-actions">
            <span class="ba-count">{{ $banners->total() }} اسلاید</span>

            <a href="{{ route('admin.banners.create') }}" class="ba-button ba-button-primary">
                <span aria-hidden="true">＋</span>
                افزودن اسلاید
            </a>
        </div>
    </header>

    @if (session('success'))
        <div class="ba-alert ba-alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="ba-alert ba-alert-error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ba-list">
        @forelse ($banners as $banner)
            <article class="ba-card">
                <div class="ba-preview">
                    <img
                        src="{{ asset('storage/'.$banner->image_path) }}"
                        alt="{{ $banner->image_alt ?: $banner->title }}"
                        loading="lazy"
                    >

                    <span class="ba-status {{ $banner->is_active ? 'ba-status-active' : '' }}">
                        {{ $banner->is_active ? 'فعال' : 'غیرفعال' }}
                    </span>
                </div>

                <div class="ba-card-body">
                    <div>
                        <div class="ba-card-top">
                            <div>
                                @if ($banner->eyebrow)
                                    <p class="ba-eyebrow">{{ $banner->eyebrow }}</p>
                                @endif
                                <h2>{{ $banner->title }}</h2>
                            </div>

                            <span class="ba-order">
                                ترتیب {{ $banner->sort_order }}
                            </span>
                        </div>

                        @if ($banner->description)
                            <p class="ba-description">{{ $banner->description }}</p>
                        @endif
                    </div>

                    <div>
                        <div class="ba-meta">
                            @if ($banner->button_text)
                                <span>متن دکمه: <strong>{{ $banner->button_text }}</strong></span>
                            @endif

                            @if ($banner->starts_at)
                                <span>شروع: <strong>{{ $banner->starts_at->format('Y/m/d H:i') }}</strong></span>
                            @endif

                            @if ($banner->ends_at)
                                <span>پایان: <strong>{{ $banner->ends_at->format('Y/m/d H:i') }}</strong></span>
                            @endif
                        </div>

                        <div class="ba-card-actions">
                            <a
                                href="{{ route('admin.banners.edit', $banner) }}"
                                class="ba-button ba-button-secondary"
                            >
                                ویرایش
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.banners.status', $banner) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="ba-button ba-button-secondary">
                                    {{ $banner->is_active ? 'غیرفعال‌کردن' : 'فعال‌کردن' }}
                                </button>
                            </form>

                            <form
                                method="POST"
                                action="{{ route('admin.banners.destroy', $banner) }}"
                                onsubmit="return confirm('این اسلاید حذف شود؟');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="ba-button ba-button-danger">
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="ba-empty">
                <div class="ba-empty-icon" aria-hidden="true">▣</div>
                <h2>هنوز اسلایدی ثبت نشده است</h2>
                <p>اولین اسلاید صفحهٔ اصلی را بساز تا بتوانی آن را اینجا مدیریت کنی.</p>

                <a href="{{ route('admin.banners.create') }}" class="ba-button ba-button-primary">
                    افزودن اولین اسلاید
                </a>
            </div>
        @endforelse
    </div>

    @if ($banners->hasPages())
        <div class="ba-pagination">
            {{ $banners->links() }}
        </div>
    @endif
</div>
@endsection