@extends('admin.layouts.app')

@section('title', 'ویرایش دسترسی‌های ادمین')
@section('breadcrumb', 'ویرایش دسترسی‌ها')

@push('styles')
<style>
    .admin-permissions-page {
        --ap-ink: #26342a;
        --ap-muted: #788379;
        --ap-green: #354638;
        --ap-line: #e4e9e2;
        --ap-soft: #f3f6f1;
        color: var(--ap-ink);
        direction: rtl;
    }

    .ap-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
    }

    .ap-header h1 {
        margin: 0;
        font-size: clamp(22px, 2.4vw, 29px);
        font-weight: 800;
    }

    .ap-header p {
        margin: 6px 0 0;
        color: var(--ap-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .ap-back {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        padding: 0 13px;
        border: 1px solid var(--ap-line);
        border-radius: 10px;
        background: #fff;
        color: var(--ap-green);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .ap-card {
        overflow: hidden;
        border: 1px solid var(--ap-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(32,43,34,.045);
    }

    .ap-card-head {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0eb;
        background: #fbfcfa;
    }

    .ap-card-head strong {
        display: block;
        font-size: 15px;
    }

    .ap-card-head span {
        display: block;
        margin-top: 5px;
        color: var(--ap-muted);
        font-size: 11px;
    }

    .ap-permission-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 20px 22px;
    }

    .ap-option {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-height: 58px;
        padding: 13px;
        border: 1px solid var(--ap-line);
        border-radius: 11px;
        background: #fff;
        cursor: pointer;
        transition: border-color .18s ease, background .18s ease;
    }

    .ap-option:hover {
        border-color: #b7c8b8;
        background: #f7faf6;
    }

    .ap-option input {
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        margin-top: 2px;
        accent-color: var(--ap-green);
    }

    .ap-option strong {
        display: block;
        color: var(--ap-ink);
        font-size: 12px;
    }

    .ap-option small {
        display: block;
        margin-top: 3px;
        color: var(--ap-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .ap-notice {
        margin: 16px 22px 0;
        padding: 11px 13px;
        border: 1px solid #eadfc9;
        border-radius: 10px;
        background: #fbf7ef;
        color: #75603d;
        font-size: 11px;
        line-height: 1.8;
    }

    .ap-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 22px;
        border-top: 1px solid #edf0eb;
        background: #fbfcfa;
    }

    .ap-save,
    .ap-cancel {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        padding: 0 16px;
        border: 1px solid transparent;
        border-radius: 10px;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .ap-save {
        background: var(--ap-green);
        color: #fff;
    }

    .ap-save:hover {
        background: #29372b;
    }

    .ap-cancel {
        border-color: var(--ap-line);
        background: #fff;
        color: var(--ap-muted);
    }

    .ap-error {
        margin: 14px 22px 0;
        color: #b42318;
        font-size: 11px;
    }

    body.dark .ap-card,
    body.dark .ap-option,
    body.dark .ap-back,
    body.dark .ap-cancel {
        border-color: #39483c;
        background: #202c23;
        color: #edf2ed;
    }

    body.dark .ap-card-head,
    body.dark .ap-actions {
        border-color: #39483c;
        background: #243127;
    }

    body.dark .ap-option strong {
        color: #edf2ed;
    }

    @media (max-width: 650px) {
        .ap-header {
            align-items: stretch;
            flex-direction: column;
        }

        .ap-permission-grid {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .ap-card-head,
        .ap-actions {
            padding-right: 16px;
            padding-left: 16px;
        }

        .ap-notice,
        .ap-error {
            margin-right: 16px;
            margin-left: 16px;
        }

        .ap-actions {
            flex-direction: column;
        }

        .ap-save,
        .ap-cancel {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-permissions-page">
    <header class="ap-header">
        <div>
            <h1>ویرایش دسترسی‌ها</h1>
            <p>مجوزهای ادمین «{{ $admin->name }}» را انتخاب کن.</p>
        </div>

        <a href="{{ route('admin.admins.index') }}" class="ap-back">
            بازگشت به مدیران
        </a>
    </header>

    <form
        class="ap-card"
        method="POST"
        action="{{ route('admin.admins.permissions.update', $admin) }}"
    >
        @csrf
        @method('PUT')

        <div class="ap-card-head">
            <strong>دسترسی‌های قابل واگذاری</strong>
            <span>مجوزهای انتخاب‌نشده از این ادمین گرفته می‌شوند.</span>
        </div>

        @if ($errors->any())
            <div class="ap-error" role="alert">
                لطفاً موارد انتخاب‌شده را بررسی کن.
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="ap-permission-grid">
            @foreach ($permissions as $permission)
                <label class="ap-option">
                    <input
                        type="checkbox"
                        name="permissions[]"
                        value="{{ $permission->slug }}"
                        @checked(in_array($permission->slug, old('permissions', $selectedPermissionSlugs), true))
                    >
                    <span>
                        <strong>{{ $permission->name }}</strong>
                        @if ($permission->description)
                            <small>{{ $permission->description }}</small>
                        @else
                            <small>{{ $permission->slug }}</small>
                        @endif
                    </span>
                </label>
            @endforeach
        </div>

        <div class="ap-notice">
            دسترسی «مدیریت ادمین‌ها و دسترسی‌ها» قابل واگذاری نیست و فقط برای مدیر کل باقی می‌ماند.
        </div>

        <div class="ap-actions">
            <a href="{{ route('admin.admins.index') }}" class="ap-cancel">انصراف</a>
            <button type="submit" class="ap-save">ذخیرهٔ دسترسی‌ها</button>
        </div>
    </form>
</div>
@endsection