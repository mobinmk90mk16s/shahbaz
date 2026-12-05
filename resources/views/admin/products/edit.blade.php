
@extends('admin.layouts.app')

@section('title', 'ویرایش محصول')
@section('breadcrumb', 'ویرایش محصول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-product-form.css') }}">
@endpush

@section('content')

<div class="product-editor-page">

    {{-- سربرگ صفحه --}}

    <div class="product-editor-heading">

        <div>
            <div class="eyebrow">SHAHBAZ / EDIT PRODUCT</div>

            <h1>ویرایش محصول</h1>

            <p>
                اطلاعات محصول «{{ $product->name }}» را مدیریت و بروزرسانی کن.
            </p>
        </div>

        <div class="product-editor-heading-actions">

            <a
                href="{{ route('admin.products.show', $product) }}"
                class="product-editor-back"
            >
                مشاهده محصول
            </a>

            <a
                href="{{ route('admin.products.index') }}"
                class="product-editor-back"
            >
                بازگشت به محصولات
            </a>

        </div>

    </div>


    {{-- خطاهای اعتبارسنجی --}}

    @if ($errors->any())

        <div class="product-form-global-error">

            <strong>لطفاً خطاهای زیر را بررسی کن:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- اطلاعات محصول --}}

    <div class="product-editor-intro">

        <div>
            <strong>اطلاعات فعلی محصول</strong>

            <p>
                تغییراتت را اعمال کن و در پایان ذخیره کن.
            </p>
        </div>

        <span class="product-editor-step">
            شناسه: {{ $product->id }}
        </span>

    </div>


    {{-- فرم ویرایش --}}

    <form
        action="{{ route('admin.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        @include('admin.products.partials.form', [
            'product' => $product,
            'categories' => $categories,
        ])

    </form>

</div>

@endsection
