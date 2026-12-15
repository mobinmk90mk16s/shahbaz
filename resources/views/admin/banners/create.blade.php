@extends('admin.layouts.app')

@section('title', 'افزودن اسلایدر')
@section('breadcrumb', 'افزودن اسلایدر')

@section('content')
<div class="banner-admin-page">
    <div class="banner-admin-heading">
        <div>
            <span>مدیریت صفحهٔ اصلی</span>
            <h1>افزودن اسلاید جدید</h1>
            <p>تصویر و محتوایی را که در اسلایدر صفحهٔ اصلی نمایش داده می‌شود وارد کن.</p>
        </div>

        <a href="{{ route('admin.banners.index') }}" class="banner-back-link">
            بازگشت به اسلایدرها
        </a>
    </div>

    @if ($errors->any())
        <div class="banner-form-errors" role="alert">
            <strong>لطفاً خطاهای زیر را برطرف کن:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('admin.banners.partials.form', ['banner' => $banner])
</div>
@endsection