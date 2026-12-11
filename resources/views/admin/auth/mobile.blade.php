<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود مدیران | شاهباز</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        h1 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .description {
            margin: 0 0 24px;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.8;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            height: 48px;
            padding: 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
            direction: ltr;
            text-align: right;
        }

        input:focus {
            border-color: #2563eb;
            outline: 3px solid rgb(37 99 235 / 12%);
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

        button:hover {
            background: #1d4ed8;
        }

        .message {
            margin-bottom: 16px;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.8;
        }

        .error {
            background: #fef2f2;
            color: #b91c1c;
        }

        .success {
            background: #ecfdf5;
            color: #047857;
        }

        .field-error {
            margin-top: 8px;
            color: #b91c1c;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>ورود به پنل مدیریت</h1>
        <p class="description">
            شماره موبایل حساب مدیریتی‌ات را وارد کن تا کد تأیید برایت صادر شود.
        </p>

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

        <form method="POST" action="{{ route('admin.login.otp.request') }}">
            @csrf

            <label for="mobile">شماره موبایل</label>
            <input
                id="mobile"
                name="mobile"
                type="tel"
                value="{{ old('mobile') }}"
                placeholder="09123456789"
                autocomplete="tel"
                required
                autofocus
            >

            @error('mobile')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <button type="submit">دریافت کد تأیید</button>
        </form>
    </main>
</body>
</html>