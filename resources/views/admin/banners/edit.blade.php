@extends('admin.layouts.app')

@section('title', 'ویرایش اسلایدر')
@section('breadcrumb', 'ویرایش اسلایدر')

@section('content')
<div class="banner-admin-page">
    <div class="banner-admin-heading">
        <div>
            <span>مدیریت صفحهٔ اصلی</span>
            <h1>ویرایش اسلایدر</h1>
            <p>اطلاعات اسلاید «{{ $banner->title }}» را تغییر بده.</p>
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