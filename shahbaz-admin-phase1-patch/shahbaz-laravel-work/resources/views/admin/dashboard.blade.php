<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>داشبورد مدیریت | شهباز</title>
    <style>
        :root{--olive:#66744b;--olive-dark:#465337;--cream:#f6f5ef;--ink:#30372b;--muted:#858879;--line:#e5e4da;--white:#fff}
        *{box-sizing:border-box}body{margin:0;background:var(--cream);color:var(--ink);font-family:Tahoma,Arial,sans-serif}.topbar{height:72px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 max(22px,calc((100% - 1180px)/2));gap:16px}.brand{display:flex;align-items:center;gap:12px;font-weight:700}.brand-mark{width:38px;height:38px;background:var(--olive);color:#fff;border-radius:12px;display:grid;place-items:center}.user-meta{display:flex;align-items:center;gap:14px;font-size:13px}.role{color:var(--olive);background:#f1f3eb;padding:7px 10px;border-radius:20px}.logout{background:#fff;border:1px solid var(--line);border-radius:9px;padding:9px 14px;color:var(--ink);font:inherit;cursor:pointer}.container{max-width:1180px;margin:32px auto;padding:0 22px}.heading{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:24px}.heading h1{font-size:24px;margin:0 0 8px}.heading p{margin:0;color:var(--muted);font-size:13px}.metrics{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:26px}.metric{background:var(--white);border:1px solid var(--line);border-radius:15px;padding:19px}.metric-label{font-size:12px;color:var(--muted)}.metric-value{font-size:25px;font-weight:700;margin-top:13px;color:var(--olive-dark);direction:ltr;text-align:right}.metric-help{font-size:11px;color:var(--muted);margin-top:7px}.panel{background:#fff;border:1px solid var(--line);border-radius:15px;padding:18px;margin-bottom:20px}.panel h2{font-size:16px;margin:0 0 16px}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th,td{text-align:right;padding:12px 10px;border-bottom:1px solid #efeee8;font-size:12px}th{color:var(--muted);font-weight:600}tr:last-child td{border-bottom:0}.status{display:inline-block;padding:5px 8px;border-radius:15px;background:#f1f3eb;color:var(--olive-dark)}.empty{padding:24px 8px;text-align:center;color:var(--muted);font-size:13px}.activities{display:grid;gap:12px}.activity{display:flex;justify-content:space-between;gap:15px;border-bottom:1px solid #efeee8;padding-bottom:10px;font-size:12px}.activity:last-child{border:0;padding:0}.muted{color:var(--muted)}
        @media(max-width:760px){.topbar{height:auto;min-height:68px;padding:14px 18px;align-items:flex-start}.user-meta{flex-wrap:wrap;justify-content:flex-end}.container{margin:22px auto;padding:0 14px}.heading h1{font-size:20px}.metrics{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.metric{padding:14px}.metric-value{font-size:21px}.heading{align-items:flex-start;gap:10px;flex-direction:column}}
        @media(max-width:420px){.metrics{grid-template-columns:1fr 1fr}.metric-value{font-size:18px}.role{font-size:11px}.user-meta{font-size:11px}}
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand"><span class="brand-mark">ش</span><span>مدیریت فروشگاه شهباز</span></div>
    <div class="user-meta">
        <strong>{{ auth()->user()->name }}</strong>
        <span class="role">
            @if (auth()->user()->isSuperAdmin()) مدیر اصلی
            @elseif (auth()->user()->hasRole('store_manager')) مدیر فروشگاه
            @else مسئول سفارش‌ها
            @endif
        </span>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="logout" type="submit">خروج</button></form>
    </div>
</header>
<main class="container">
    <div class="heading">
        <div><h1>داشبورد</h1><p>خلاصه وضعیت فروشگاه براساس اطلاعات ثبت‌شده در دیتابیس</p></div>
        <span class="muted" style="font-size:12px">{{ now()->format('Y/m/d') }}</span>
    </div>

    <section class="metrics">
        <article class="metric"><div class="metric-label">مجموع سفارش‌ها</div><div class="metric-value">{{ number_format($metrics['orders_total']) }}</div></article>
        <article class="metric"><div class="metric-label">سفارش‌های جدید</div><div class="metric-value">{{ number_format($metrics['orders_new']) }}</div></article>
        <article class="metric"><div class="metric-label">سفارش‌های امروز</div><div class="metric-value">{{ number_format($metrics['orders_today']) }}</div></article>
        @unless ($isOrderStaffOnly)
            <article class="metric"><div class="metric-label">فروش پرداخت‌شده امروز</div><div class="metric-value">{{ number_format($metrics['sales_today']) }}</div><div class="metric-help">تومان، براساس سفارش‌های پرداخت‌شده</div></article>
            <article class="metric"><div class="metric-label">فروش پرداخت‌شده ماه جاری</div><div class="metric-value">{{ number_format($metrics['sales_month']) }}</div><div class="metric-help">تومان، براساس سفارش‌های پرداخت‌شده</div></article>
            <article class="metric"><div class="metric-label">محصولات فعال</div><div class="metric-value">{{ number_format($metrics['products_active']) }}</div></article>
            <article class="metric"><div class="metric-label">محصولات ناموجود</div><div class="metric-value">{{ number_format($metrics['products_out_of_stock']) }}</div></article>
            <article class="metric"><div class="metric-label">محصولات با موجودی کم</div><div class="metric-value">{{ number_format($metrics['products_low_stock']) }}</div></article>
        @endunless
    </section>

    <section class="panel">
        <h2>آخرین سفارش‌ها</h2>
        @if ($latestOrders->isEmpty())
            <div class="empty">هنوز سفارشی در سیستم ثبت نشده است.</div>
        @else
            <div class="table-wrap"><table>
                <thead><tr><th>شماره سفارش</th><th>مشتری</th><th>شماره موبایل</th><th>وضعیت</th><th>پرداخت</th><th>مبلغ (تومان)</th><th>تاریخ ثبت</th></tr></thead>
                <tbody>
                @foreach ($latestOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td><td>{{ $order->customer_name }}</td><td dir="ltr">{{ $order->customer_mobile }}</td>
                        <td><span class="status">{{ $order->status }}</span></td><td>{{ $order->payment_status }}</td>
                        <td>{{ number_format((int) $order->grand_total) }}</td><td>{{ $order->created_at?->format('Y/m/d H:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
    </section>

    @if (auth()->user()->isSuperAdmin())
        <section class="panel">
            <h2>فعالیت‌های اخیر مدیران</h2>
            @if ($activities->isEmpty())
                <div class="empty">هنوز فعالیت مدیریتی ثبت نشده است.</div>
            @else
                <div class="activities">
                    @foreach ($activities as $activity)
                        <div class="activity"><span>{{ $activity->user?->name ?? 'عضو حذف‌شده' }} — {{ $activity->action }}</span><span class="muted">{{ $activity->created_at?->format('Y/m/d H:i') }}</span></div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</main>
</body>
</html>
