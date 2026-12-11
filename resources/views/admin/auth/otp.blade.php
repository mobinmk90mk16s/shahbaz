<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأیید کد ورود | شاهباز</title>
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
        p { color: #6b7280; font-size: 14px; line-height: 1.8; }
        label { display: block; margin: 20px 0 8px; font-size: 14px; font-weight: bold; }
        input {
            width: 100%;
            height: 48px;
            padding: 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
        }
        input[name="code"] { direction: ltr; text-align: center; letter-spacing: 8px; }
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
        .message { margin: 16px 0; padding: 12px; border-radius: 8px; font-size: 13px; line-height: 1.8; }
        .error { background: #fef2f2; color: #b91c1c; }
        .success { background: #ecfdf5; color: #047857; }
        .test-code { padding: 12px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <main class="card">
        <h1>تأیید شماره موبایل</h1>
        <p>کد تأیید را برای شمارهٔ {{ $mobile }} وارد کن.</p>

        @if (session('status'))
            <div class="message success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="message error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (!empty($developmentOtpEnabled))
            <div class="test-code">
                کد آزمایشی ورود: {{ $developmentOtpCode ?? '123456' }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.otp.verify') }}">
            @csrf
            <input type="hidden" name="mobile" value="{{ $mobile }}">

            <label for="code">کد یک‌بارمصرف</label>
            <input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                pattern="[0-9]{6}"
                required
                autofocus
            >

            <button type="submit">تأیید کد</button>
        </form>

        <form method="POST" action="{{ route('admin.login.otp.request') }}">
            @csrf
            <input type="hidden" name="mobile" value="{{ $mobile }}">
            <button type="submit" style="background:#4b5563">ارسال دوبارهٔ کد</button>
        </form>
    </main>
</body>
</html>