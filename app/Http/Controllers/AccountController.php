<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Address;
use App\Models\Customer;
use App\Models\GuestProfile;
use App\Services\Cart\GuestIdentity;
use App\Services\Wishlist\WishlistService;
use App\Support\PhoneNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Models\OrderReturn;

class AccountController extends Controller
{
    public function __construct(
        private readonly GuestIdentity $guest,
        private readonly WishlistService $wishlists
    ) {}

    /*
    |--------------------------------------------------------------------------
    | داشبورد حساب کاربری
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $customer = Auth::guard('customer')->user();

        $allowedTabs = [
            'overview',
            'orders',
            'addresses',
            'wishlist',
            'profile',
            'security',
            'returns',
        ];

        $activeTab = (string) $request->query('tab', 'overview');

        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'overview';
        }

        /*
        |--------------------------------------------------------------------------
        | حساب مهمان
        |--------------------------------------------------------------------------
        */

        if (! $customer instanceof Customer) {
            $hash = $this->guest->hash();

            $guestProfile = $hash
                ? GuestProfile::query()
                    ->where('guest_token_hash', $hash)
                    ->where('expires_at', '>', now())
                    ->first()
                : null;

            return view('account.index', [
                'customer' => null,
                'activeTab' => 'overview',
                'guestProfile' => $guestProfile,
                'orderStats' => [],
                'recentOrders' => collect(),
                'orders' => null,
                'returnRequests' => collect(),
                'returnOrders' => collect(),
                'returnStats' => [],
                'addresses' => collect(),
                'addressCount' => 0,
                'wishlistProducts' => collect(),
                'wishlistCount' => 0,
                'orderStatusLabels' => $this->orderStatusLabels(),
                'paymentStatusLabels' => $this->paymentStatusLabels(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | آمار سفارش‌ها
        |--------------------------------------------------------------------------
        */

        $ordersQuery = $customer->orders();

        $orderStats = [
            'total' => (clone $ordersQuery)->count(),

            'open' => (clone $ordersQuery)
                ->whereIn('status', [
                    'pending',
                    'confirmed',
                    'processing',
                    'shipped',
                ])
                ->count(),

            'completed' => (clone $ordersQuery)
                ->where('status', 'completed')
                ->count(),

            'cancelled' => (clone $ordersQuery)
                ->where('status', 'cancelled')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | آمار آدرس‌ها
        |--------------------------------------------------------------------------
        */

        $addressCount = $customer->addresses()->count();

        /*
        |--------------------------------------------------------------------------
        | علاقه‌مندی‌ها
        |--------------------------------------------------------------------------
        */

        $wishlist = $this->wishlists->current();

        $wishlistCount = $wishlist
            ? $wishlist->items()->count()
            : 0;

        $wishlistProducts = collect();

        if ($activeTab === 'wishlist' && $wishlist) {
            $wishlistProducts = $wishlist
                ->items()
                ->active()
                ->with('category')
                ->orderBy('products.name')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | آدرس‌های مشتری
        |--------------------------------------------------------------------------
        */

        $addresses = collect();

        if ($activeTab === 'addresses') {
            $addresses = $customer->addresses()
                ->orderByDesc('is_default')
                ->latest('id')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | سفارش‌های اخیر
        |--------------------------------------------------------------------------
        */

        $recentOrders = collect();

        if ($activeTab === 'overview') {
            $recentOrders = $customer->orders()
                ->with($this->orderRelations())
                ->latest('created_at')
                ->limit(4)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | فهرست کامل سفارش‌ها
        |--------------------------------------------------------------------------
        */

        $orders = null;

        if ($activeTab === 'orders') {
            $query = $customer->orders()
                ->with($this->orderRelations());

            $search = trim((string) $request->query('q', ''));

            if ($search !== '') {
                $query->where(
                    'order_number',
                    'like',
                    '%' . $search . '%'
                );
            }

            $orders = $query
                ->latest('created_at')
                ->paginate(8)
                ->withQueryString();
        }

        /*
|--------------------------------------------------------------------------
| درخواست‌های مرجوعی مشتری
|--------------------------------------------------------------------------
*/

$returnRequests = null;

$returnOrders = collect();

$returnStats = [];

if ($activeTab === 'returns') {

    $returnsQuery = OrderReturn::query()
        ->where('customer_id', $customer->id);

    // آمار درخواست‌ها
    $returnStats = [
        'total' => (clone $returnsQuery)->count(),

        'pending' => (clone $returnsQuery)
            ->where('status', 'pending')
            ->count(),

        'approved' => (clone $returnsQuery)
            ->where('status', 'approved')
            ->count(),

        'received' => (clone $returnsQuery)
            ->where('status', 'received')
            ->count(),

        'rejected' => (clone $returnsQuery)
            ->where('status', 'rejected')
            ->count(),

        'cancelled' => (clone $returnsQuery)
            ->where('status', 'cancelled')
            ->count(),
    ];

    // تاریخچه مرجوعی‌ها
    $returnRequests = (clone $returnsQuery)
        ->with([
            'order:id,order_number,placed_at',

            'item:id,product_name,product_image,selected_size,selected_color',
        ])
        ->latest('created_at')
        ->paginate(6, ['*'], 'returns_page')
        ->withQueryString();

    // فقط سفارش‌های تحویل‌شده قابلیت درخواست مرجوعی دارند.
    $returnOrders = $customer->orders()
        ->where('status', 'completed')
        ->where('fulfillment_status', 'delivered')
        ->with([
            'items.returnRequests' => function ($query) {
                $query
                    ->whereIn(
                        'status',
                        OrderReturn::ACTIVE_STATUSES
                    )
                    ->select([
                        'id',
                        'order_item_id',
                        'quantity',
                        'status',
                    ]);
            },
        ])
        ->latest('placed_at')
        ->get()
        ->filter(function ($order) {

            return $order->items->contains(
                function ($item) {

                    $requestedQuantity = (int) $item
                        ->returnRequests
                        ->sum('quantity');

                    return (int) $item->quantity
                        > $requestedQuantity;
                }
            );

        })
        ->values();
}
        /*
        |--------------------------------------------------------------------------
        | نمایش داشبورد
        |--------------------------------------------------------------------------
        */

        return view('account.index', [
            'customer' => $customer,
            'activeTab' => $activeTab,
            'guestProfile' => null,

            'orderStats' => $orderStats,
            'recentOrders' => $recentOrders,
            'orders' => $orders,

            'addresses' => $addresses,
            'addressCount' => $addressCount,

            'wishlistProducts' => $wishlistProducts,
            'wishlistCount' => $wishlistCount,

            'orderStatusLabels' => $this->orderStatusLabels(),
            'paymentStatusLabels' => $this->paymentStatusLabels(),
            'returnRequests' => $returnRequests,
'returnOrders' => $returnOrders,
'returnStats' => $returnStats,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | اطلاعات موردنیاز برای نمایش سفارش
    |--------------------------------------------------------------------------
    */

    private function orderRelations(): array
    {
        return [
            'items',
            'shipments',
            'statusHistory.admin:id,name',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | برچسب وضعیت سفارش
    |--------------------------------------------------------------------------
    */

    private function orderStatusLabels(): array
    {
        return [
            'pending' => 'در انتظار بررسی',
            'confirmed' => 'تأیید شده',
            'processing' => 'در حال آماده‌سازی',
            'shipped' => 'ارسال شده',
            'completed' => 'تحویل شده',
            'cancelled' => 'لغو شده',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | برچسب وضعیت پرداخت
    |--------------------------------------------------------------------------
    */

    private function paymentStatusLabels(): array
    {
        return [
            'unpaid' => 'پرداخت نشده',
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'failed' => 'پرداخت ناموفق',
            'refunded' => 'بازپرداخت شده',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | دریافت مشتری احراز هویت شده
    |--------------------------------------------------------------------------
    */

    private function customer(): Customer
    {
        $customer = Auth::guard('customer')->user();

        abort_unless(
            $customer instanceof Customer,
            403
        );

        return $customer;
    }

    /*
    |--------------------------------------------------------------------------
    | به‌روزرسانی اطلاعات شخصی
    |--------------------------------------------------------------------------
    */

    public function update(
        ProfileUpdateRequest $request
    ): RedirectResponse {
        $customer = $this->customer();

        $customer->update(
            $request->validated()
        );

        return redirect()
            ->route('account.index', ['tab' => 'profile'])
            ->with('success', 'اطلاعات حساب کاربری به‌روزرسانی شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | اعتبارسنجی اطلاعات آدرس
    |--------------------------------------------------------------------------
    */

    private function validatedAddress(Request $request): array
    {
        $data = $request->validate([
            'label' => [
                'nullable',
                'string',
                'max:60',
            ],

            'recipient_name' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'mobile' => [
                'required',
                'string',
                'max:32',
            ],

            'province' => [
                'required',
                'string',
                'max:100',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'district' => [
                'nullable',
                'string',
                'max:120',
            ],

            'address_line' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],

            'postal_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'plaque' => [
                'nullable',
                'string',
                'max:20',
            ],

            'unit' => [
                'nullable',
                'string',
                'max:20',
            ],

            'delivery_note' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'is_default' => [
                'sometimes',
                'boolean',
            ],
        ]);

        $data['mobile'] = PhoneNormalizer::normalize(
            $data['mobile']
        );

        $data['is_default'] = $request->boolean('is_default');

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | ثبت آدرس جدید
    |--------------------------------------------------------------------------
    */

    public function storeAddress(
        Request $request
    ): RedirectResponse {
        $customer = $this->customer();

        $data = $this->validatedAddress($request);

        DB::transaction(function () use (
            $customer,
            $data
        ): void {

            $makeDefault = $data['is_default']
            || ! $customer->addresses()->where('is_default', true)->exists();
            if ($makeDefault) {
                $customer->addresses()->update([
                    'is_default' => false,
                ]);
            }

            $data['is_default'] = $makeDefault;

            $customer->addresses()->create($data);
        });

        return redirect()
            ->route('account.index', ['tab' => 'addresses'])
            ->with('success', 'آدرس جدید با موفقیت ثبت شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | ویرایش آدرس
    |--------------------------------------------------------------------------
    */

    public function updateAddress(
        Request $request,
        Address $address
    ): RedirectResponse {
        $customer = $this->customer();

        // فقط آدرس متعلق به همین مشتری قابل ویرایش است.
        $address = $customer->addresses()
            ->whereKey($address->getKey())
            ->firstOrFail();

        $data = $this->validatedAddress($request);

        $wasDefault = (bool) $address->is_default;

        DB::transaction(function () use (
            $customer,
            $address,
            $data,
            $wasDefault
        ): void {

            if ($data['is_default']) {
                $customer->addresses()->update([
                    'is_default' => false,
                ]);
            }

            $address->update($data);

            // اگر آدرس پیش‌فرض قبلی از حالت پیش‌فرض خارج شد،
            // یک آدرس دیگر به‌عنوان پیش‌فرض انتخاب می‌شود.
            if ($wasDefault && ! $data['is_default']) {
                $replacement = $customer->addresses()
                    ->where('id', '!=', $address->id)
                    ->latest('id')
                    ->first();

                if ($replacement) {
                    $replacement->update([
                        'is_default' => true,
                    ]);
                } else {
                    $address->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return redirect()
            ->route('account.index', ['tab' => 'addresses'])
            ->with('success', 'آدرس با موفقیت ویرایش شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | تعیین آدرس پیش‌فرض
    |--------------------------------------------------------------------------
    */

    public function setDefaultAddress(
        Address $address
    ): RedirectResponse {
        $customer = $this->customer();

        $address = $customer->addresses()
            ->whereKey($address->getKey())
            ->firstOrFail();

        DB::transaction(function () use (
            $customer,
            $address
        ): void {

            $customer->addresses()->update([
                'is_default' => false,
            ]);

            $address->update([
                'is_default' => true,
            ]);
        });

        return redirect()
            ->route('account.index', ['tab' => 'addresses'])
            ->with('success', 'آدرس پیش‌فرض تغییر کرد.');
    }

    /*
    |--------------------------------------------------------------------------
    | حذف آدرس
    |--------------------------------------------------------------------------
    */

    public function destroyAddress(
        Address $address
    ): RedirectResponse {
        $customer = $this->customer();

        $address = $customer->addresses()
            ->whereKey($address->getKey())
            ->firstOrFail();

        DB::transaction(function () use (
            $customer,
            $address
        ): void {

            $wasDefault = (bool) $address->is_default;

            $address->delete();

            if ($wasDefault) {
                $replacement = $customer->addresses()
                    ->latest('id')
                    ->first();

                if ($replacement) {
                    $replacement->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return redirect()
            ->route('account.index', ['tab' => 'addresses'])
            ->with('success', 'آدرس حذف شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | ذخیره اطلاعات مهمان
    |--------------------------------------------------------------------------
    */

    public function saveGuestProfile(
        Request $request
    ): RedirectResponse {
        abort_if(
            Auth::guard('customer')->check(),
            403
        );

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'mobile' => [
                'nullable',
                'string',
                'max:32',
            ],

            'email' => [
                'nullable',
                'email',
                'max:254',
            ],
        ]);

        $mobile = ! empty($data['mobile'])
            ? PhoneNormalizer::normalize($data['mobile'])
            : null;

        $hash = $this->guest->hash(true);

        GuestProfile::updateOrCreate(
            [
                'guest_token_hash' => $hash,
            ],
            [
                'name' => $data['name'],
                'mobile' => $mobile,
                'email' => $data['email'] ?? null,
                'expires_at' => now()->addDays(30),
            ]
        );

        return back()->with(
            'success',
            'اطلاعات مهمان به‌صورت امن ذخیره شد.'
        );
    }
}
