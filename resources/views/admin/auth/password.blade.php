<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رمز عبور مدیر | شاهباز</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f3f4f6;
            color: #1f2937;
            font-family: Tahoma, Arial, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 420px;
            padding: 32px;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 35px rgb(15 23 42 / 8%);
        }
        h1 { margin: 0 0 8px; font-size: 22px; }
        p { margin-bottom: 24px; color: #6b7280; font-size: 14px; line-height: 1.8; }
        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: bold; }
        input {
            width: 100%;
            height: 48px;
            padding: 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
        }
        button {
            width: 100%;
            height: 48px;
            margin-top: 16px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }
        .error { margin-bottom: 16px; padding: 12px; border-radius: 8px; background: #fef2f2; color: #b91c1c; font-size: 13px; line-height: 1.8; }
    </style>
</head>
<body>
    <main class="card">
        <h1>رمز عبور مدیر</h1>
        <p>کد موبایل تأیید شد. حالا رمز عبور حساب مدیریتی‌ات را وارد کن.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.password.submit') }}">
            @csrf

            <label for="password">رمز عبور</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                autofocus
            >

            <button type="submit">ورود به پنل</button>
        </form>
    </main>
</body>
</html>
