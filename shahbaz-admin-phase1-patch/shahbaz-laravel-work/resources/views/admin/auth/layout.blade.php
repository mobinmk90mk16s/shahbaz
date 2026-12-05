<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ورود مدیریت') | شهباز</title>
    <style>
        :root{color-scheme:light;--olive:#66744b;--olive-dark:#465337;--cream:#f6f5ef;--ink:#30372b;--muted:#858879;--line:#e5e4da}
        *{box-sizing:border-box}body{margin:0;background:var(--cream);color:var(--ink);font-family:Tahoma,Arial,sans-serif;min-height:100vh;display:grid;place-items:center;padding:22px}
        .auth-card{width:min(100%,430px);background:#fff;border:1px solid var(--line);border-radius:20px;padding:30px;box-shadow:0 18px 50px rgba(48,55,43,.07)}
        .brand{display:flex;align-items:center;gap:12px;margin-bottom:24px}.brand-mark{width:42px;height:42px;border-radius:13px;background:var(--olive);color:#fff;display:grid;place-items:center;font-weight:bold;font-size:19px}.brand-title{font-size:18px;font-weight:700}.brand-subtitle{font-size:12px;color:var(--muted);margin-top:5px}
        h1{font-size:21px;margin:0 0 9px}p{line-height:1.9;color:var(--muted);font-size:13px;margin:0 0 22px}.field{display:grid;gap:8px;margin:18px 0}.field label{font-size:13px;font-weight:700}.field input{width:100%;height:48px;border:1px solid var(--line);border-radius:11px;padding:0 14px;font:inherit;direction:ltr;text-align:left;outline:none}.field input:focus{border-color:var(--olive);box-shadow:0 0 0 3px rgba(102,116,75,.12)}.btn{width:100%;border:0;border-radius:11px;min-height:48px;background:var(--olive);color:white;font:inherit;font-weight:700;cursor:pointer}.btn:hover{background:var(--olive-dark)}.notice,.error{padding:11px 13px;border-radius:10px;font-size:12px;line-height:1.8;margin:12px 0}.notice{background:#f1f3eb;color:var(--olive-dark)}.error{background:#fff0ee;color:#a33b32}.dev-code{direction:ltr;text-align:center;font-weight:700;letter-spacing:5px;font-size:20px;color:var(--olive-dark);padding:12px;border:1px dashed #c8cfb7;border-radius:10px;margin:10px 0 16px}.back-link{display:block;text-align:center;color:var(--olive);font-size:13px;text-decoration:none;margin-top:18px}
    </style>
</head>
<body>
    <main class="auth-card">
        <div class="brand"><div class="brand-mark">ش</div><div><div class="brand-title">شهباز</div><div class="brand-subtitle">ورود امن به پنل مدیریت</div></div></div>
        @if (session('status')) <div class="notice">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="error">{{ $errors->first() }}</div> @endif
        @yield('content')
    </main>
</body>
</html>
