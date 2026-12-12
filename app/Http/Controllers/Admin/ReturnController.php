<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\OrderReturn;
use App\Services\Orders\ReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function __construct(
        private readonly ReturnService $returnService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | فهرست درخواست‌های مرجوعی
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $this->admin();

        $filters = $request->validate([
            'status' => [
                'nullable',
                'string',
                'in:pending,approved,rejected,received,cancelled',
            ],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $status = $filters['status'] ?? '';
        $search = trim($filters['q'] ?? '');

        $query = OrderReturn::query()
            ->with([
                'order',
                'item',
                'customer',
                'reviewer',
                'receiver',
            ]);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search) {

                $query->where(
                    'return_number',
                    'like',
                    "%{$search}%"
                )

                ->orWhereHas('order', function ($query) use ($search) {
                    $query->where(
                        'order_number',
                        'like',
                        "%{$search}%"
                    );
                })

                ->orWhereHas('customer', function ($query) use ($search) {
                    $query->where(
                        'name',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'mobile',
                        'like',
                        "%{$search}%"
                    );
                })

                ->orWhereHas('item', function ($query) use ($search) {
                    $query->where(
                        'product_name',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        $returns = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | آمار درخواست‌های مرجوعی
        |--------------------------------------------------------------------------
        */

        $metrics = [
            'total' => OrderReturn::query()->count(),

            'pending' => OrderReturn::query()
                ->where('status', 'pending')
                ->count(),

            'approved' => OrderReturn::query()
                ->where('status', 'approved')
                ->count(),

            'received' => OrderReturn::query()
                ->where('status', 'received')
                ->count(),

            'rejected' => OrderReturn::query()
                ->where('status', 'rejected')
                ->count(),

            'cancelled' => OrderReturn::query()
                ->where('status', 'cancelled')
                ->count(),

            'restocked' => (int) OrderReturn::query()
                ->where('status', 'received')
                ->sum('restocked_quantity'),
        ];

        return view('admin.returns.index', [
            'returns' => $returns,
            'metrics' => $metrics,
            'status' => $status,
            'search' => $search,
            'statusLabels' => OrderReturn::STATUS_LABELS,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | مشاهده جزئیات درخواست
    |--------------------------------------------------------------------------
    */

    public function show(
        OrderReturn $orderReturn
    ): View {

        $this->admin();

        $orderReturn->load([
            'order',
            'item.product.inventory',
            'customer',
            'reviewer',
            'receiver',
        ]);

        return view('admin.returns.show', [
            'orderReturn' => $orderReturn,
            'statusLabels' => OrderReturn::STATUS_LABELS,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | تأیید درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function approve(
        Request $request,
        OrderReturn $orderReturn
    ): RedirectResponse {

        $admin = $this->admin();

        $validated = $request->validate([
            'customer_message' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $this->returnService->approve(
            $admin,
            $orderReturn,
            $validated['customer_message'] ?? null
        );

        return redirect()
            ->route('admin.returns.show', $orderReturn)
            ->with(
                'success',
                'درخواست مرجوعی با موفقیت تأیید شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | رد درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function reject(
        Request $request,
        OrderReturn $orderReturn
    ): RedirectResponse {

        $admin = $this->admin();

        $validated = $request->validate([
            'customer_message' => [
                'required',
                'string',
                'min:3',
                'max:2000',
            ],
        ], [
            'customer_message.required' =>
                'وارد کردن دلیل رد درخواست الزامی است.',

            'customer_message.min' =>
                'دلیل رد درخواست باید حداقل ۳ کاراکتر باشد.',
        ]);

        $this->returnService->reject(
            $admin,
            $orderReturn,
            $validated['customer_message']
        );

        return redirect()
            ->route('admin.returns.show', $orderReturn)
            ->with(
                'success',
                'درخواست مرجوعی رد شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | دریافت و بررسی کالای مرجوعی
    |--------------------------------------------------------------------------
    */

    public function receive(
        Request $request,
        OrderReturn $orderReturn
    ): RedirectResponse {

        $admin = $this->admin();

        $validated = $request->validate([
            'received_confirmed' => [
                'required',
                'accepted',
            ],

            'restocked_quantity' => [
                'required',
                'integer',
                'min:0',
                'max:' . $orderReturn->quantity,
            ],

            'inspection_note' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'customer_message' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'received_confirmed.required' =>
                'دریافت فیزیکی تمام کالاهای درخواستی را تأیید کنید.',

            'received_confirmed.accepted' =>
                'تأیید دریافت فیزیکی کالا الزامی است.',

            'restocked_quantity.required' =>
                'تعداد کالاهای سالم را وارد کنید.',

            'restocked_quantity.integer' =>
                'تعداد کالا باید عدد صحیح باشد.',

            'restocked_quantity.min' =>
                'تعداد کالا نمی‌تواند منفی باشد.',

            'restocked_quantity.max' =>
                'تعداد کالا از تعداد درخواست مرجوعی بیشتر است.',
        ]);

        $this->returnService->receive(
            $admin,
            $orderReturn,
            (int) $validated['restocked_quantity'],
            $validated['inspection_note'] ?? null,
            $validated['customer_message'] ?? null
        );

        return redirect()
            ->route('admin.returns.show', $orderReturn)
            ->with(
                'success',
                'دریافت و بررسی کالای مرجوعی با موفقیت ثبت شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | بررسی هویت و سطح دسترسی مدیر
    |--------------------------------------------------------------------------
    */

    private function admin(): Admin
    {
        $admin = Auth::guard('admin')->user();

        abort_unless(
            $admin instanceof Admin,
            403
        );

        abort_unless(
            $admin->is_active
            && $admin->isAdminMember()
            && $admin->hasPermission('returns.manage'),
            403,
            'شما اجازه مدیریت درخواست‌های مرجوعی را ندارید.'
        );

        return $admin;
    }
}