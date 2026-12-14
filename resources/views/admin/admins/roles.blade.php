@extends('admin.layouts.app')

@section('title', 'نقش‌ها و دسترسی‌ها')

@section('content')
    <h1>نقش‌ها و دسترسی‌ها</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @foreach ($roles as $role)
        <section class="card" style="padding: 20px; margin-bottom: 20px;">
            <h2>{{ $role->name }}</h2>
            <p>{{ $role->description }}</p>

            @if ($role->slug === \App\Models\Admin::ROLE_SUPER_ADMIN)
                <p>مدیر کل به‌صورت سیستمی دسترسی کامل دارد و Permissionهای این نقش قابل حذف نیستند.</p>
            @else
                <form method="POST"
                      action="{{ route('admin.roles.permissions', $role) }}">
                    @csrf
                    @method('PATCH')

                    @foreach ($permissions as $permission)
                        <label style="display:block; margin:8px 0;">
                            <input type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->slug }}"
                                   @checked($role->permissions->contains('slug', $permission->slug))>
                            {{ $permission->name }}
                            <small>({{ $permission->slug }})</small>
                        </label>
                    @endforeach

                    <button type="submit">ذخیره دسترسی‌ها</button>
                </form>
            @endif
        </section>
    @endforeach
@endsection