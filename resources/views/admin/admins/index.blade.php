@extends('admin.layouts.app')

@section('title', 'مدیریت ادمین‌ها')

@push('styles')
<style>
    .admin-management {
        --am-ink: #243229;
        --am-muted: #78847b;
        --am-green: #385542;
        --am-green-dark: #23392b;
        --am-sand: #c8b18a;
        --am-line: #e4e9e2;
        --am-soft: #f5f7f3;
        --am-white: #fff;
        color: var(--am-ink);
        direction: rtl;
    }

    .am-page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .am-page-head h1 {
        margin: 0;
        color: var(--am-ink);
        font-size: clamp(24px, 2vw, 30px);
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .am-page-head p {
        margin: 7px 0 0;
        color: var(--am-muted);
        font-size: 13px;
    }

    .am-page-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid var(--am-line);
        border-radius: 999px;
        background: var(--am-white);
        color: var(--am-green);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .am-page-count::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #77977c;
    }

    .am-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border: 1px solid;
        border-radius: 13px;
        font-size: 13px;
    }

    .am-alert ul {
        margin: 0;
        padding-right: 20px;
    }

    .am-alert-success {
        color: #355d3d;
        background: #eff7ee;
        border-color: #d7e8d4;
    }

    .am-alert-error {
        color: #8c4a3f;
        background: #fff3f0;
        border-color: #f0d7d0;
    }

    .am-card {
        overflow: hidden;
        border: 1px solid var(--am-line);
        border-radius: 19px;
        background: var(--am-white);
        box-shadow: 0 10px 28px rgba(34, 54, 39, .055);
    }

    .am-card + .am-card {
        margin-top: 22px;
    }

    .am-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 23px;
        border-bottom: 1px solid var(--am-line);
        background: linear-gradient(120deg, #fff, #fafbf9);
    }

    .am-card-head h2 {
        margin: 0;
        color: var(--am-ink);
        font-size: 17px;
        font-weight: 800;
    }

    .am-card-head p {
        margin: 4px 0 0;
        color: var(--am-muted);
        font-size: 12px;
    }

    .am-card-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid #e8e2d5;
        border-radius: 14px;
        background: #f5f1e8;
        color: var(--am-green);
        font-size: 20px;
    }

    .am-card-body {
        padding: 23px;
    }

    .am-form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px 18px;
    }

    .am-field {
        min-width: 0;
    }

    .am-field label {
        display: block;
        margin-bottom: 7px;
        color: #536157;
        font-size: 12px;
        font-weight: 700;
    }

    .am-field input,
    .am-field select {
        display: block;
        width: 100%;
        min-width: 0;
        height: 45px;
        padding: 0 13px;
        border: 1px solid #dfe6de;
        border-radius: 11px;
        outline: none;
        background: #fbfcfa;
        color: var(--am-ink);
        font: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .am-field input:focus,
    .am-field select:focus {
        border-color: #829b87;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(56, 85, 66, .09);
    }

    .am-field input::placeholder {
        color: #a4ada5;
    }

    .am-role-field {
        position: relative;
    }

    .am-role-note {
        display: none;
        margin-top: 7px;
        color: var(--am-muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .am-create-admin .am-role-note {
        display: block;
    }

    .am-create-admin[data-role="sales_assistant"] .am-role-note {
        color: #718574;
    }

    .am-permission-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-top: 20px;
        padding: 13px 15px;
        border: 1px solid #e7ebe4;
        border-radius: 13px;
        background: var(--am-soft);
    }

    .am-permission-summary {
        color: #68766b;
        font-size: 12px;
    }

    .am-permission-summary strong {
        color: var(--am-green);
    }

    .am-button {
        display: inline-flex;
        min-height: 41px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 11px;
        cursor: pointer;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: transform .18s, box-shadow .18s, background .18s;
    }

    .am-button:hover {
        transform: translateY(-1px);
    }

    .am-button-primary {
        background: linear-gradient(120deg, #496c52, #2c4935);
        color: #fff;
        box-shadow: 0 6px 15px rgba(45, 73, 53, .16);
    }

    .am-button-primary:hover {
        box-shadow: 0 9px 19px rgba(45, 73, 53, .22);
    }

    .am-button-secondary {
        border-color: #dce4da;
        background: #fff;
        color: var(--am-green);
    }

    .am-button-secondary:hover {
        background: #f3f7f2;
    }

    .am-button-danger {
        border-color: #efd8d3;
        background: #fff7f5;
        color: #a25447;
    }

    .am-button:disabled {
        cursor: not-allowed;
        opacity: .48;
        transform: none;
    }

    .am-form-actions {
        display: flex;
        justify-content: flex-start;
        margin-top: 18px;
    }

    .am-admin-list {
        display: grid;
        gap: 14px;
    }

    .am-admin-card {
        padding: 18px;
        border: 1px solid var(--am-line);
        border-radius: 16px;
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
    }

    .am-admin-card:hover {
        border-color: #d2ded0;
        box-shadow: 0 8px 22px rgba(34, 54, 39, .05);
    }

    .am-admin-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .am-avatar {
        display: grid;
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        place-items: center;
        border: 1px solid #e6dece;
        border-radius: 15px;
        background: linear-gradient(145deg, #f3efe5, #e8dfcd);
        color: var(--am-green);
        font-size: 18px;
        font-weight: 800;
    }

    .am-admin-identity {
        min-width: 0;
        flex: 1;
    }

    .am-admin-identity strong {
        display: block;
        overflow: hidden;
        color: var(--am-ink);
        font-size: 14px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .am-admin-identity small {
        display: block;
        margin-top: 3px;
        color: var(--am-muted);
        font-size: 11px;
    }

    .am-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #f1f4ef;
        color: #526b57;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .am-badge-status {
        background: #edf6ed;
        color: #47764e;
    }

    .am-badge-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #6ea574;
    }

    .am-badge-inactive {
        background: #f7efed;
        color: #9a5c51;
    }

    .am-badge-inactive::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #c17a6c;
    }

    .am-admin-form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .am-admin-card-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 15px;
        padding-top: 14px;
        border-top: 1px solid #edf0eb;
    }

    .am-admin-permissions {
        margin: 14px 0 0;
        padding: 11px 13px;
        border-radius: 11px;
        background: #f6f8f5;
        color: #67756a;
        font-size: 11px;
        line-height: 1.9;
    }

    .am-admin-permissions strong {
        color: var(--am-green);
    }

    .am-empty {
        padding: 36px 20px;
        border: 1px dashed #d9e1d7;
        border-radius: 15px;
        color: var(--am-muted);
        text-align: center;
        font-size: 13px;
    }

    .am-pagination {
        margin-top: 18px;
    }

    .am-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(18, 30, 22, .58);
        backdrop-filter: blur(5px);
    }

    .am-modal-backdrop.is-open {
        display: flex;
    }

    .am-modal {
        width: min(620px, 100%);
        max-height: min(760px, 90vh);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.7);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 28px 90px rgba(9, 20, 12, .28);
        animation: am-modal-in .18s ease-out;
    }

    @keyframes am-modal-in {
        from { opacity: 0; transform: translateY(9px) scale(.99); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .am-modal-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 21px 23px;
        border-bottom: 1px solid var(--am-line);
        background: linear-gradient(120deg, #fff, #f7f9f6);
    }

    .am-modal-head h2 {
        margin: 0;
        color: var(--am-ink);
        font-size: 18px;
        font-weight: 800;
    }

    .am-modal-head p {
        margin: 5px 0 0;
        color: var(--am-muted);
        font-size: 12px;
    }

    .am-modal-close {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border: 1px solid var(--am-line);
        border-radius: 10px;
        background: #fff;
        color: #617064;
        cursor: pointer;
        font-size: 19px;
    }

    .am-modal-body {
        max-height: calc(90vh - 175px);
        overflow: auto;
        padding: 18px 23px;
    }

    .am-permission-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .am-permission-option {
        display: flex;
        min-height: 48px;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #e5eae3;
        border-radius: 12px;
        background: #fbfcfa;
        color: #4a594d;
        cursor: pointer;
        font-size: 12px;
        transition: border-color .18s, background .18s;
    }

    .am-permission-option:hover {
        border-color: #b7c8b8;
        background: #f4f8f3;
    }

    .am-permission-option input {
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        accent-color: var(--am-green);
    }

    .am-modal-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 23px 20px;
        border-top: 1px solid var(--am-line);
        background: #fff;
    }

    .am-modal-count {
        color: var(--am-muted);
        font-size: 12px;
    }

    .am-modal-count strong {
        color: var(--am-green);
    }

    body.dark .admin-management {
        --am-ink: #edf2ed;
        --am-muted: #aab6ab;
        --am-green: #bed0bf;
        --am-line: #39483c;
        --am-soft: #26342a;
        --am-white: #202c23;
    }

    body.dark .am-card-head,
    body.dark .am-modal-head {
        background: #243127;
    }

    body.dark .am-field label,
    body.dark .am-admin-identity strong {
        color: #dfe8df;
    }

    body.dark .am-field input,
    body.dark .am-field select,
    body.dark .am-modal,
    body.dark .am-modal-foot,
    body.dark .am-modal-close {
        background: #1d2921;
        color: #edf2ed;
        border-color: #39483c;
    }

    body.dark .am-admin-card,
    body.dark .am-permission-option {
        background: #202c23;
        border-color: #39483c;
        color: #d5dfd5;
    }

    body.dark .am-admin-permissions {
        background: #26342a;
        color: #b9c5ba;
    }

    body.dark .am-page-count,
    body.dark .am-button-secondary {
        background: #202c23;
        border-color: #39483c;
        color: #d5dfd5;
    }

    @media (max-width: 980px) {
        .am-form-grid,
        .am-admin-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .am-page-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .am-card-head,
        .am-card-body {
            padding: 17px;
        }

        .am-form-grid,
        .am-admin-form-grid,
        .am-permission-list {
            grid-template-columns: 1fr;
        }

        .am-permission-row,
        .am-admin-card-actions,
        .am-modal-foot {
            align-items: stretch;
            flex-direction: column;
        }

        .am-permission-row .am-button,
        .am-form-actions .am-button,
        .am-admin-card-actions .am-button {
            width: 100%;
        }

        .am-admin-top {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .am-admin-identity {
            flex-basis: calc(100% - 75px);
        }

        .am-card-head h2 {
            font-size: 15px;
        }

        .am-modal-head,
        .am-modal-body,
        .am-modal-foot {
            padding-right: 17px;
            padding-left: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-management">
    <header class="am-page-head">
        <div>
            <h1>مدیریت ادمین‌ها</h1>
            <p>حساب‌های مدیریتی فروشگاه و دسترسی‌های آن‌ها را از اینجا کنترل کن.</p>
        </div>

        <div class="am-page-count">
            {{ $admins->total() }} حساب مدیریتی
        </div>
    </header>

    @if (session('success'))
        <div class="am-alert am-alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="am-alert am-alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="am-card am-create-admin" id="createAdminCard"
             data-role="{{ old('role', '') }}">
        <div class="am-card-head">
            <div>
                <h2>افزودن مدیر جدید</h2>
                <p>نقش و اطلاعات ورود مدیر جدید را مشخص کن.</p>
            </div>
            <div class="am-card-icon" aria-hidden="true">＋</div>
        </div>

        <div class="am-card-body">
            <form id="createAdminForm" method="POST" action="{{ route('admin.admins.store') }}">
                @csrf

                <div class="am-form-grid">
                    <div class="am-field">
                        <label for="newAdminName">نام و نام خانوادگی</label>
                        <input id="newAdminName" name="name" value="{{ old('name') }}"
                               placeholder="مثلاً علی رضایی" required maxlength="255">
                    </div>

                    <div class="am-field am-role-field">
                        <label for="newAdminRole">نقش</label>
                        <select id="newAdminRole" name="role" required>
                            <option value="">انتخاب نقش</option>
                            <option value="admin" @selected(old('role') === 'admin')>ادمین</option>
                            <option value="sales_assistant"
                                @selected(old('role') === 'sales_assistant')>
                                دستیار فروش دوم
                            </option>
                        </select>
                        <div class="am-role-note" id="roleNote">
                            انتخاب ادمین، پنجرهٔ تعیین دسترسی‌ها را باز می‌کند.
                        </div>
                    </div>

                    <div class="am-field">
                        <label for="newAdminMobile">شماره موبایل</label>
                        <input id="newAdminMobile" name="mobile" value="{{ old('mobile') }}"
                               placeholder="09xxxxxxxxx" required inputmode="tel" autocomplete="tel">
                    </div>

                    <div class="am-field">
                        <label for="newAdminEmail">ایمیل <span>(اختیاری)</span></label>
                        <input id="newAdminEmail" name="email" type="email"
                               value="{{ old('email') }}" placeholder="name@example.com">
                    </div>

                    <div class="am-field">
                        <label for="newAdminPassword">رمز عبور اولیه</label>
                        <input id="newAdminPassword" name="password" type="password"
                               placeholder="حداقل ۱۲ نویسه" required minlength="12"
                               autocomplete="new-password">
                    </div>

                    <div class="am-field">
                        <label for="newAdminPasswordConfirmation">تکرار رمز عبور</label>
                        <input id="newAdminPasswordConfirmation"
                               name="password_confirmation" type="password"
                               placeholder="رمز عبور را دوباره وارد کن" required minlength="12"
                               autocomplete="new-password">
                    </div>
                </div>

                <div class="am-permission-row">
                    <div class="am-permission-summary">
                        دسترسی‌های اختصاصی:
                        <strong><span id="permissionCount">۰</span> مورد</strong>
                    </div>

                    <button type="button" class="am-button am-button-secondary"
                            id="openPermissionModal">
                        انتخاب دسترسی‌ها
                    </button>
                </div>

                <div class="am-form-actions">
                    <button type="submit" class="am-button am-button-primary">
                        ایجاد حساب مدیر
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="am-card">
        <div class="am-card-head">
            <div>
                <h2>مدیرهای فعلی</h2>
                <p>اطلاعات تماس، نقش و وضعیت حساب‌ها.</p>
            </div>
            <div class="am-card-icon" aria-hidden="true">♙</div>
        </div>

        <div class="am-card-body">
            <div class="am-admin-list">
                @forelse ($admins as $admin)
                    <article class="am-admin-card">
                        <div class="am-admin-top">
                            <div class="am-avatar">
                                {{ mb_substr($admin->name, 0, 1, 'UTF-8') }}
                            </div>

                            <div class="am-admin-identity">
                                <strong>{{ $admin->name }}</strong>
                                <small>{{ $admin->mobile }}{{ $admin->email ? ' · '.$admin->email : '' }}</small>
                            </div>

                            <span class="am-badge">{{ $admin->role_label }}</span>

                            <span class="am-badge {{ $admin->is_active ? 'am-badge-status' : 'am-badge-inactive' }}">
                                {{ $admin->is_active ? 'فعال' : 'غیرفعال' }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('admin.admins.update', $admin) }}">
                            @csrf
                            @method('PATCH')

                            <div class="am-admin-form-grid">
                                <div class="am-field">
                                    <label for="adminName{{ $admin->id }}">نام</label>
                                    <input id="adminName{{ $admin->id }}" name="name"
                                           value="{{ $admin->name }}" required>
                                </div>

                                <div class="am-field">
                                    <label for="adminMobile{{ $admin->id }}">موبایل</label>
                                    <input id="adminMobile{{ $admin->id }}" name="mobile"
                                           value="{{ $admin->mobile }}" required inputmode="tel">
                                </div>

                                <div class="am-field">
                                    <label for="adminEmail{{ $admin->id }}">ایمیل</label>
                                    <input id="adminEmail{{ $admin->id }}" name="email" type="email"
                                           value="{{ $admin->email }}">
                                </div>
                            </div>

                            <div class="am-admin-card-actions">
                                <span class="am-badge">{{ $admin->role_label }}</span>
                                <button type="submit" class="am-button am-button-secondary">
                                    ذخیره اطلاعات
                                </button>
                            </div>
                        </form>

                        @if ($admin->isCustomAdmin())
    <div class="am-admin-permissions">
        <strong>دسترسی‌های این ادمین:</strong>
        {{ $admin->permissions->pluck('name')->join('، ') ?: 'دسترسی‌ای انتخاب نشده است.' }}

        <div style="margin-top:10px">
            <a
                href="{{ route('admin.admins.permissions.edit', $admin) }}"
                class="am-button am-button-secondary"
            >
                ویرایش دسترسی‌ها
            </a>
        </div>
    </div>
@endif
                        <form method="POST" action="{{ route('admin.admins.status', $admin) }}"
                              style="margin-top:12px">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_active"
                                   value="{{ $admin->is_active ? 0 : 1 }}">

                            <button type="submit"
                                    class="am-button {{ $admin->is_active ? 'am-button-danger' : 'am-button-secondary' }}"
                                    @disabled($admin->id === $currentAdminId && $admin->is_active)>
                                {{ $admin->is_active ? 'غیرفعال‌کردن حساب' : 'فعال‌کردن حساب' }}
                            </button>

                            @if ($admin->id === $currentAdminId && $admin->is_active)
                                <small style="margin-right:8px; color:#8a948b">
                                    حساب مدیر کل فعلی از اینجا غیرفعال نمی‌شود.
                                </small>
                            @endif
                        </form>
                    </article>
                @empty
                    <div class="am-empty">هنوز حساب مدیریتی دیگری ثبت نشده است.</div>
                @endforelse
            </div>

            <div class="am-pagination">
                {{ $admins->links() }}
            </div>
        </div>
    </section>

    <div class="am-modal-backdrop" id="permissionModal"
         role="dialog" aria-modal="true" aria-labelledby="permissionModalTitle">
        <section class="am-modal">
            <header class="am-modal-head">
                <div>
                    <h2 id="permissionModalTitle">دسترسی‌های ادمین</h2>
                    <p>فقط بخش‌هایی را انتخاب کن که این ادمین باید ببیند یا مدیریت کند.</p>
                </div>
                <button type="button" class="am-modal-close" id="closePermissionModal"
                        aria-label="بستن پنجره">×</button>
            </header>

            <div class="am-modal-body">
                <div class="am-permission-list">
                    @foreach ($permissions as $permission)
                        <label class="am-permission-option">
                            <input type="checkbox"
                                   form="createAdminForm"
                                   name="permissions[]"
                                   value="{{ $permission->slug }}"
                                   @checked(in_array($permission->slug, old('permissions', []), true))>
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <footer class="am-modal-foot">
                <span class="am-modal-count">
                    دسترسی انتخاب‌شده:
                    <strong id="modalPermissionCount">۰</strong>
                </span>
                <button type="button" class="am-button am-button-primary"
                        id="confirmPermissionModal">
                    تأیید انتخاب‌ها
                </button>
            </footer>
        </section>
    </div>
</div>

<script>
    (() => {
        const roleSelect = document.getElementById('newAdminRole');
        const createCard = document.getElementById('createAdminCard');
        const modal = document.getElementById('permissionModal');
        const openButton = document.getElementById('openPermissionModal');
        const closeButton = document.getElementById('closePermissionModal');
        const confirmButton = document.getElementById('confirmPermissionModal');
        const permissionCount = document.getElementById('permissionCount');
        const modalPermissionCount = document.getElementById('modalPermissionCount');

        if (!roleSelect || !modal) {
            return;
        }

        const selectedPermissions = () => [
            ...modal.querySelectorAll('input[type="checkbox"]:checked')
        ];

        const updateCount = () => {
            const count = selectedPermissions().length;
            permissionCount.textContent = count.toLocaleString('fa-IR');
            modalPermissionCount.textContent = count.toLocaleString('fa-IR');
        };

        const closeModal = () => {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        };

        const openModal = () => {
            if (roleSelect.value !== 'admin') {
                return;
            }

            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            updateCount();
        };

        const updateRoleState = (showModal = false) => {
            createCard.dataset.role = roleSelect.value;

            if (roleSelect.value === 'admin') {
                if (showModal) {
                    openModal();
                }
                return;
            }

            modal.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
                checkbox.checked = false;
            });

            updateCount();
            closeModal();
        };

        roleSelect.addEventListener('change', () => updateRoleState(true));
        openButton?.addEventListener('click', openModal);
        closeButton?.addEventListener('click', closeModal);
        confirmButton?.addEventListener('click', closeModal);
        modal.addEventListener('change', updateCount);

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        updateRoleState(roleSelect.value === 'admin');
        updateCount();
    })();
</script>
@endsection