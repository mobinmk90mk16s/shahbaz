<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', [
            'banners' => Banner::query()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.create', [
            'banner' => new Banner(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBanner($request, true);
        $storedPaths = [];

        try {
            $data['image_path'] = $this->storeImage(
                $request->file('image')
            );
            $storedPaths[] = $data['image_path'];

            $data['mobile_image_path'] = null;

            if ($request->hasFile('mobile_image')) {
                $data['mobile_image_path'] = $this->storeImage(
                    $request->file('mobile_image')
                );
                $storedPaths[] = $data['mobile_image_path'];
            }

            $data['is_active'] = $request->boolean('is_active');

            Banner::query()->create($data);
        } catch (Throwable $exception) {
            $this->deleteManagedImages($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'اسلایدر با موفقیت ایجاد شد.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', [
            'banner' => $banner,
        ]);
    }

    public function update(
        Request $request,
        Banner $banner
    ): RedirectResponse {
        $data = $this->validateBanner($request, false);
        $oldImagePath = $banner->image_path;
        $oldMobileImagePath = $banner->mobile_image_path;
        $storedPaths = [];

        try {
            if ($request->hasFile('image')) {
                $data['image_path'] = $this->storeImage(
                    $request->file('image')
                );
                $storedPaths[] = $data['image_path'];
            }

            if ($request->hasFile('mobile_image')) {
                $data['mobile_image_path'] = $this->storeImage(
                    $request->file('mobile_image')
                );
                $storedPaths[] = $data['mobile_image_path'];
            }

            $data['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use ($banner, $data): void {
                $banner->update($data);
            });
        } catch (Throwable $exception) {
            $this->deleteManagedImages($storedPaths);

            throw $exception;
        }

        $pathsToDelete = [];

        if (
            isset($data['image_path'])
            && $oldImagePath !== $data['image_path']
        ) {
            $pathsToDelete[] = $oldImagePath;
        }

        if (
            isset($data['mobile_image_path'])
            && $oldMobileImagePath !== $data['mobile_image_path']
        ) {
            $pathsToDelete[] = $oldMobileImagePath;
        }

        $this->deleteManagedImages($pathsToDelete);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'تغییرات اسلایدر ذخیره شد.');
    }

    public function toggleStatus(Banner $banner): RedirectResponse
    {
        $banner->update([
            'is_active' => ! $banner->is_active,
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'وضعیت نمایش اسلایدر تغییر کرد.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $imagePaths = [
            $banner->image_path,
            $banner->mobile_image_path,
        ];

        DB::transaction(function () use ($banner): void {
            $banner->delete();
        });

        $this->deleteManagedImages($imagePaths);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'اسلایدر حذف شد.');
    }

    private function validateBanner(
        Request $request,
        bool $isNew
    ): array {
        $imageRules = $isNew
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'];

        return $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],

            'image' => $imageRules,
            'mobile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:8192',
            ],
            'image_alt' => ['nullable', 'string', 'max:180'],

            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => [
                'nullable',
                'string',
                'max:2048',
                'regex:/^(https?:\/\/|\/|#)/i',
            ],

            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ], [
            'title.required' => 'عنوان اسلایدر را وارد کن.',
            'image.required' => 'برای اسلایدر تصویر اصلی انتخاب کن.',
            'button_url.regex' => 'نشانی دکمه باید با http، https، / یا # شروع شود.',
            'ends_at.after' => 'زمان پایان باید بعد از زمان شروع باشد.',
        ]);
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('banners', 'public');

        if (! $path) {
            throw new \RuntimeException('ذخیرهٔ تصویر اسلایدر انجام نشد.');
        }

        return $path;
    }

    private function deleteManagedImages(array $paths): void
    {
        foreach ($paths as $path) {
            if (
                is_string($path)
                && $path !== ''
                && str_starts_with($path, 'banners/')
            ) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}