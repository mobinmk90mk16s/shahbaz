<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ProductGalleryController extends Controller
{
    /**
     * افزودن تصاویر جدید به گالری محصول
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:8'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use ($request, $product, &$uploadedPaths) {
                $lockedProduct = Product::query()
                    ->lockForUpdate()
                    ->findOrFail($product->id);

                $nextSortOrder = (int) (
                    $lockedProduct->images()->max('sort_order') ?? -1
                ) + 1;

                foreach ($request->file('images', []) as $file) {
                    $storedPath = $file->store('products', 'public');

                    if (! is_string($storedPath) || $storedPath === '') {
                        throw new RuntimeException('ذخیره تصویر با خطا مواجه شد.');
                    }

                    $uploadedPaths[] = $storedPath;

                    $lockedProduct->images()->create([
                        'path' => 'storage/' . $storedPath,
                        'alt' => null,
                        'sort_order' => $nextSortOrder++,
                        'is_primary' => false,
                    ]);
                }

                // اگر محصول تصویر اصلی نداشته باشد،
                // اولین تصویر گالری را به‌عنوان تصویر اصلی انتخاب می‌کنیم.
                if (! $lockedProduct->image_path) {
                    $firstImage = $lockedProduct->images()
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->first();

                    if ($firstImage) {
                        $this->setPrimaryImage($lockedProduct, $firstImage);
                    }
                }
            });
        } catch (Throwable $exception) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تصاویر جدید با موفقیت به گالری اضافه شدند.');
    }

    /**
     * حذف تصویر از گالری
     */
    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        $deletedPath = null;

        DB::transaction(function () use ($product, $image, &$deletedPath) {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            // اطمینان از اینکه تصویر متعلق به همین محصول است.
            $lockedImage = $lockedProduct->images()
                ->whereKey($image->id)
                ->lockForUpdate()
                ->firstOrFail();

            $deletedPath = $lockedImage->path;

            $isCurrentMainImage =
                $lockedProduct->image_path === $lockedImage->path
                || $lockedImage->is_primary;

            $lockedImage->delete();

            if ($isCurrentMainImage) {
                $lockedProduct->images()->update([
                    'is_primary' => false,
                ]);

                $nextImage = $lockedProduct->images()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->first();

                if ($nextImage) {
                    $this->setPrimaryImage($lockedProduct, $nextImage);
                } else {
                    $lockedProduct->forceFill([
                        'image_path' => null,
                        'image_alt' => null,
                    ])->save();
                }
            }
        });

        // فقط زمانی فایل فیزیکی حذف می‌شود که جای دیگری استفاده نشده باشد.
        if ($deletedPath && ! $this->isImagePathInUse($deletedPath)) {
            $this->deleteManagedImage($deletedPath);
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تصویر با موفقیت از گالری حذف شد.');
    }

    /**
     * انتخاب یک تصویر گالری به‌عنوان تصویر اصلی محصول
     */
    public function makePrimary(Product $product, ProductImage $image): RedirectResponse
    {
        DB::transaction(function () use ($product, $image) {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            $lockedImage = $lockedProduct->images()
                ->whereKey($image->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->setPrimaryImage($lockedProduct, $lockedImage);
        });

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تصویر اصلی محصول تغییر کرد.');
    }

    /**
     * جابه‌جایی ترتیب تصاویر گالری
     */
    public function move(Request $request, Product $product, ProductImage $image): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        DB::transaction(function () use ($product, $image, $validated) {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            $images = $lockedProduct->images()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $items = $images->values()->all();

            $currentIndex = null;

            foreach ($items as $index => $item) {
                if ($item->id === $image->id) {
                    $currentIndex = $index;
                    break;
                }
            }

            if ($currentIndex === null) {
                abort(404);
            }

            $targetIndex = $validated['direction'] === 'up'
                ? $currentIndex - 1
                : $currentIndex + 1;

            if (isset($items[$targetIndex])) {
                [$items[$currentIndex], $items[$targetIndex]] = [
                    $items[$targetIndex],
                    $items[$currentIndex],
                ];
            }

            // مرتب‌سازی مجدد برای داشتن ترتیب یکپارچه
            foreach ($items as $index => $item) {
                $item->update([
                    'sort_order' => $index,
                ]);
            }
        });

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'ترتیب تصاویر گالری به‌روزرسانی شد.');
    }

    /**
     * تنظیم تصویر اصلی و حفظ تصویر اصلی قبلی در گالری
     */
    private function setPrimaryImage(Product $product, ProductImage $selectedImage): void
    {
        $oldMainPath = $product->image_path;

        // تصویر اصلی قبلی را در گالری نگه می‌داریم.
        if ($oldMainPath && $oldMainPath !== $selectedImage->path) {
            $oldImageExists = $product->images()
                ->where('path', $oldMainPath)
                ->exists();

            if (! $oldImageExists) {
                $nextSortOrder = (int) (
                    $product->images()->max('sort_order') ?? -1
                ) + 1;

                $product->images()->create([
                    'path' => $oldMainPath,
                    'alt' => $product->image_alt ?: $product->name,
                    'sort_order' => $nextSortOrder,
                    'is_primary' => false,
                ]);
            }
        }

        // ابتدا تمام تصاویر را از حالت اصلی خارج می‌کنیم.
        $product->images()->update([
            'is_primary' => false,
        ]);

        $selectedImage->update([
            'is_primary' => true,
        ]);

        // مسیر تصویر اصلی را در جدول محصولات به‌روزرسانی می‌کنیم.
        $product->forceFill([
            'image_path' => $selectedImage->path,
            'image_alt' => $selectedImage->alt
                ?: $product->image_alt
                ?: $product->name,
        ])->save();
    }

    /**
     * بررسی اینکه مسیر تصویر هنوز در محصول یا گالری دیگری استفاده می‌شود یا نه
     */
    private function isImagePathInUse(string $path): bool
    {
        return Product::query()
            ->where('image_path', $path)
            ->exists()
            || ProductImage::query()
                ->where('path', $path)
                ->exists();
    }

    /**
     * حذف فایل مدیریت‌شده از دیسک عمومی
     */
    private function deleteManagedImage(string $path): void
    {
        if (! str_starts_with($path, 'storage/products/')) {
            return;
        }

        $diskPath = substr($path, strlen('storage/'));

        Storage::disk('public')->delete($diskPath);
    }
}


