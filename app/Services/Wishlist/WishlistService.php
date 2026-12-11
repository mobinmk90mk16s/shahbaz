<?php

namespace App\Services\Wishlist;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Services\Cart\GuestIdentity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistService
{
    public function __construct(
        private readonly GuestIdentity $guest
    ) {}

    public function current(bool $create = false): ?Wishlist
    {
        $customer = Auth::guard('customer')->user();

        if ($customer instanceof Customer) {
            if (! $create) {
                return Wishlist::query()
                    ->where('customer_id', $customer->id)
                    ->with('items.category')
                    ->first();
            }

            return Wishlist::firstOrCreate(
                ['customer_id' => $customer->id],
                ['guest_token_hash' => null]
            )->load('items.category');
        }

        $hash = $this->guest->hash($create);

        if (! $hash) {
            return null;
        }

        $wishlist = Wishlist::query()
            ->where('guest_token_hash', $hash)
            ->with('items.category')
            ->first();

        if (! $wishlist && $create) {
            $wishlist = Wishlist::create([
                'guest_token_hash' => $hash,
            ]);
        }

        return $wishlist?->load('items.category');
    }

    public function add(Product $product): void
    {
        $this->current(true)
            ->items()
            ->syncWithoutDetaching([$product->id]);
    }

    public function remove(Product $product): void
    {
        $this->current()?->items()->detach($product->id);
    }

    public function toggle(Product $product): bool
    {
        return DB::transaction(function () use ($product): bool {
            $wishlist = $this->current(true);

            $wishlist = Wishlist::query()
                ->lockForUpdate()
                ->findOrFail($wishlist->id);

            if ($wishlist->items()->whereKey($product->id)->exists()) {
                $wishlist->items()->detach($product->id);

                return false;
            }

            $wishlist->items()
                ->syncWithoutDetaching([$product->id]);

            return true;
        });
    }

    public function count(): int
    {
        $wishlistQuery = Wishlist::query();
        $customer = Auth::guard('customer')->user();

        if ($customer instanceof Customer) {
            $wishlistQuery->where('customer_id', $customer->id);
        } else {
            $hash = $this->guest->hash();

            if (! $hash) {
                return 0;
            }

            $wishlistQuery->where('guest_token_hash', $hash);
        }

        $wishlistId = $wishlistQuery->value('id');

        if (! $wishlistId) {
            return 0;
        }

        return (int) WishlistItem::query()
            ->where('wishlist_id', $wishlistId)
            ->whereHas('product', fn ($query) => $query->active())
            ->count();
    }

    public function importLegacy(array $ids): int
    {
        $skipped = 0;

        foreach (array_slice(array_unique($ids), 0, 200) as $id) {
            $legacyMap = [
                'daily-sneakers' => 'everyday-sneaker',
                'soft-sweatshirt' => 'ribbed-top',
            ];

            $product = Product::query()
                ->active()
                ->where('slug', $legacyMap[(string) $id] ?? $id)
                ->first();

            if ($product) {
                $this->add($product);
            } else {
                $skipped++;
            }
        }

        return $skipped;
    }

    public function mergeGuestIntoCustomer(): void
    {
        $hash = $this->guest->hash();
        $customer = Auth::guard('customer')->user();

        if (! $hash || ! $customer instanceof Customer) {
            return;
        }

        DB::transaction(function () use ($hash, $customer): void {
            $guest = Wishlist::query()
                ->where('guest_token_hash', $hash)
                ->lockForUpdate()
                ->first();

            if (! $guest) {
                return;
            }

            $target = Wishlist::query()
                ->where('customer_id', $customer->id)
                ->lockForUpdate()
                ->first();

            if (! $target) {
                $guest->update([
                    'customer_id' => $customer->id,
                    'user_id' => null,
                    'guest_token_hash' => null,
                ]);

                return;
            }

            $target->items()->syncWithoutDetaching(
                $guest->items()->pluck('products.id')->all()
            );

            $guest->delete();
        });
    }
}
