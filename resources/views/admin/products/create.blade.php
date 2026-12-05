
@extends('admin.layouts.app')

@section('title', 'افزودن محصول جدید')
@section('breadcrumb', 'افزودن محصول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-product-form.css') }}">
@endpush

@section('content')

@php
    $product = null;
@endphp

<div class="product-editor-page">

    <div class="product-editor-heading">

        <div>
            <div class="eyebrow">SHAHBAZ / NEW PRODUCT</div>

            <h1>افزودن محصول جدید</h1>

            <p>
                اطلاعات محصول را وارد کن تا در فروشگاه شهباز ثبت شود.
            </p>
        </div>

        <a
            href="{{ route('admin.products.index') }}"
            class="product-editor-back"
        >
            <span>→</span>
            بازگشت به محصولات
        </a>

    </div>


    @if ($errors->any())
        <div class="product-form-global-error">
            <strong>لطفاً موارد زیر را بررسی کن:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="product-editor-intro">
        <div>
            <strong>فرم ثبت محصول</strong>
            <p>فیلدهای دارای ستاره الزامی هستند.</p>
        </div>

        <span class="product-editor-step">مرحله ۱ از ۱</span>
    </div>


    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        @include('admin.products.partials.form', [
            'product' => $product,
            'categories' => $categories,
        ])

    </form>

</div>

@endsection

