@extends('admin.layouts.app')

@section('title', 'مشتریان')

@section('content')
@php
    $faNumber = fn ($number) => strtr(
        (string) $number,
        ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']
    );
@endphp

<div class="customers-page" dir="rtl">
    <div class="customers-header">
        <div>
            <div class="customers-breadcrumb">پنل مدیریت <span>/</span> مشتریان</div>
            <h1>مشتریان</h1>
            <p>مشاهده و مدیریت حساب‌های مشتریان فروشگاه</p>
        </div>
        <div class="customers-header-icon">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>

    @if(session('success'))
        <div class="customers-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="customers-alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="customers-stats">
        <div class="customers-stat">
            <span>کل مشتریان</span>
            <strong>{{ $faNumber($metrics['total']) }}</strong>
        </div>
        <div class="customers-stat">
            <span>حساب‌های فعال</span>
            <strong>{{ $faNumber($metrics['active']) }}</strong>
        </div>
        <div class="customers-stat">
            <span>حساب‌های غیرفعال</span>
            <strong>{{ $faNumber($metrics['inactive']) }}</strong>
        </div>
        <div class="customers-stat">
            <span>ثبت‌نام در ۳۰ روز اخیر</span>
            <strong>{{ $faNumber($metrics['recent']) }}</strong>
        </div>
    </div>

    <section class="customers-card">
        <div class="customers-card-heading">
            <div>
                <h2>فهرست مشتریان</h2>
                <p>جست‌وجو بر اساس نام، موبایل یا ایمیل</p>
            </div>
            <span>{{ $faNumber($customers->total()) }} نتیجه</span>
        </div>

        <form method="GET" action="{{ route('admin.customers.index') }}" class="customers-filters">
            <input
                type="search"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="نام، شماره موبایل یا ایمیل"
                aria-label="جست‌وجوی مشتری"
            >

            <select name="status" aria-label="فیلتر وضعیت">
                <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>همه وضعیت‌ها</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>فعال</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>غیرفعال</option>
            </select>

            <select name="sort" aria-label="مرتب‌سازی">
                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>جدیدترین</option>
                <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>قدیمی‌ترین</option>
                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>نام</option>
            </select>

            <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
                جست‌وجو
            </button>

            <a href="{{ route('admin.customers.index') }}">پاک‌کردن فیلترها</a>
        </form>

        <div class="customers-table-wrap">
            <table class="customers-table">
                <thead>
                    <tr>
                        <th>مشتری</th>
                        <th>موبایل</th>
                        <th>نشانی‌ها</th>
                        <th>سفارش‌ها</th>
                        <th>تاریخ عضویت</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <strong>{{ $customer->name }}</strong>
                                <small>{{ $customer->email ?: 'ایمیل ثبت نشده' }}</small>
                            </td>
                            <td dir="ltr">{{ $customer->mobile ?: '—' }}</td>
                            <td>{{ $faNumber($customer->addresses_count) }}</td>
                            <td>{{ $faNumber($customer->orders_count) }}</td>
                            <td>{{ $customer->created_at?->format('Y/m/d') ?? '—' }}</td>
                            <td>
                                <span class="customer-status {{ $customer->is_active ? 'active' : 'inactive' }}">
                                    {{ $customer->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </td>
                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('admin.customers.status', $customer) }}"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="hidden"
                                        name="is_active"
                                        value="{{ $customer->is_active ? 0 : 1 }}"
                                    >
                                    <button
                                        type="submit"
                                        class="customer-action {{ $customer->is_active ? 'deactivate' : 'activate' }}"
                                    >
                                        {{ $customer->is_active ? 'غیرفعال‌کردن' : 'فعال‌کردن' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="customers-empty">
                                مشتری‌ای با این مشخصات پیدا نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="customers-pagination">
            {{ $customers->links() }}
        </div>
    </section>
</div>

@push('styles')
<style>
.customers-page {
    --customers-olive: #747b50;
    --customers-border: #e9e7de;
    --customers-muted: #929487;
    color: #33372c;
    width: 100%;
    padding-bottom: 35px;
}
.customers-page * { box-sizing: border-box; }
.customers-header {
    display:flex; align-items:center; justify-content:space-between;
    gap:20px; margin-bottom:22px;
}
.customers-breadcrumb { color:var(--customers-muted); font-size:12px; margin-bottom:9px; }
.customers-breadcrumb span { margin:0 7px; }
.customers-header h1 { margin:0 0 7px; font-size:25px; font-weight:800; }
.customers-header p { margin:0; color:var(--customers-muted); font-size:13px; }
.customers-header-icon {
    width:56px; height:56px; border-radius:16px; display:flex;
    align-items:center; justify-content:center; background:#eaece0;
    color:var(--customers-olive); font-size:22px;
}
.customers-alert {
    padding:13px 16px; border-radius:10px; margin-bottom:16px; font-size:12px;
}
.customers-alert.success { background:#edf4e9; color:#58744b; }
.customers-alert.error { background:#fbefec; color:#b55f52; }
.customers-stats {
    display:grid; grid-template-columns:repeat(4,minmax(0,1fr));
    gap:13px; margin-bottom:20px;
}
.customers-stat,.customers-card {
    background:#fff; border:1px solid var(--customers-border); border-radius:14px;
}
.customers-stat { padding:17px; }
.customers-stat span { display:block; color:#777a6d; font-size:12px; margin-bottom:13px; }
.customers-stat strong { font-size:25px; font-weight:800; }
.customers-card { overflow:hidden; }
.customers-card-heading {
    display:flex; justify-content:space-between; align-items:center;
    gap:15px; padding:20px 22px 15px;
}
.customers-card-heading h2 { margin:0 0 6px; font-size:17px; }
.customers-card-heading p { margin:0; color:var(--customers-muted); font-size:12px; }
.customers-card-heading > span {
    background:#f0f1e9; color:var(--customers-olive); border-radius:8px;
    padding:8px 11px; font-size:12px; white-space:nowrap;
}
.customers-filters {
    display:flex; align-items:center; gap:9px; flex-wrap:wrap;
    padding:0 22px 18px;
}
.customers-filters input,.customers-filters select {
    height:41px; border:1px solid var(--customers-border); border-radius:9px;
    background:#fff; padding:0 11px; font:inherit; font-size:12px;
}
.customers-filters input { flex:1; min-width:210px; }
.customers-filters select { min-width:130px; }
.customers-filters button,.customers-filters a {
    height:41px; display:inline-flex; align-items:center; justify-content:center;
    gap:7px; border-radius:9px; padding:0 13px; font:inherit; font-size:12px;
    text-decoration:none; cursor:pointer;
}
.customers-filters button {
    border:0; background:var(--customers-olive); color:#fff;
}
.customers-filters a { border:1px solid var(--customers-border); color:#777a6d; }
.customers-table-wrap { width:100%; overflow-x:auto; }
.customers-table { width:100%; min-width:850px; border-collapse:collapse; text-align:right; }
.customers-table thead { background:#f8f8f5; }
.customers-table th {
    padding:13px 15px; color:#858779; font-size:11px; white-space:nowrap;
    border-top:1px solid var(--customers-border); border-bottom:1px solid var(--customers-border);
}
.customers-table td {
    padding:13px 15px; font-size:12px; border-bottom:1px solid #f0efe9;
}
.customers-table tbody tr:last-child td { border-bottom:0; }
.customers-table td:first-child strong,.customers-table td:first-child small { display:block; }
.customers-table td:first-child small { color:var(--customers-muted); margin-top:5px; font-size:10px; }
.customer-status {
    display:inline-flex; padding:6px 9px; border-radius:20px;
    font-size:10px; font-weight:700;
}
.customer-status.active { color:#688052; background:#edf3e8; }
.customer-status.inactive { color:#c46658; background:#fbece9; }
.customer-action {
    border:0; border-radius:8px; padding:8px 10px; font:inherit;
    font-size:11px; cursor:pointer;
}
.customer-action.activate { color:#58744b; background:#edf4e9; }
.customer-action.deactivate { color:#b55f52; background:#fbefec; }
.customers-empty { text-align:center; color:var(--customers-muted); padding:40px !important; }
.customers-pagination { padding:16px 20px; border-top:1px solid var(--customers-border); }
@media (max-width:900px) {
    .customers-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media (max-width:600px) {
    .customers-header h1 { font-size:21px; }
    .customers-stats { gap:8px; }
    .customers-stat { padding:13px; }
    .customers-stat span { font-size:10px; }
    .customers-stat strong { font-size:21px; }
    .customers-card-heading,.customers-filters { padding-left:13px; padding-right:13px; }
    .customers-filters input { flex-basis:100%; }
    .customers-filters select,.customers-filters button,.customers-filters a { flex:1; min-width:0; }
}
</style>
@endpush
@endsection
