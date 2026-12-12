<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OrderReturn;
use App\Services\Orders\ReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function __construct(
        private readonly ReturnService $returnService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | ثبت درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $customer = $this->customer();

        $validated = $request->validate([
            'order_item_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ], [
            'order_item_id.required' =>
                'لطفاً کالای موردنظر را انتخاب کنید.',

            'quantity.required' =>
                'تعداد کالا را وارد کنید.',

            'quantity.integer' =>
                'تعداد کالا باید عدد صحیح باشد.',

            'quantity.min' =>
                'تعداد کالا باید حداقل یک عدد باشد.',

            'reason.required' =>
                'لطفاً دلیل مرجوعی کالا را وارد کنید.',

            'reason.min' =>
                'دلیل مرجوعی باید حداقل ۵ کاراکتر باشد.',

            'reason.max' =>
                'دلیل مرجوعی نباید بیشتر از ۲۰۰۰ کاراکتر باشد.',
        ]);

        $orderReturn = $this->returnService->create(
            $customer,
            (int) $validated['order_item_id'],
            (int) $validated['quantity'],
            $validated['reason']
        );

        return redirect()
            ->route('account.index', [
                'tab' => 'returns',
            ])
            ->with(
                'success',
                'درخواست مرجوعی شما با شماره '
                . $orderReturn->return_number
                . ' با موفقیت ثبت شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | انصراف از درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function cancel(
        OrderReturn $orderReturn
    ): RedirectResponse {

        $customer = $this->customer();

        abort_unless(
            (int) $orderReturn->customer_id
                === (int) $customer->id,
            404
        );

        $this->returnService->cancel(
            $customer,
            $orderReturn
        );

        return redirect()
            ->route('account.index', [
                'tab' => 'returns',
            ])
            ->with(
                'success',
                'درخواست مرجوعی شما با موفقیت لغو شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | دریافت مشتری احراز هویت‌شده
    |--------------------------------------------------------------------------
    */

    private function customer(): Customer
    {
        $customer = Auth::guard('customer')->user();

        abort_unless(
            $customer instanceof Customer,
            403
        );

        abort_unless(
            $customer->is_active,
            403
        );

        return $customer;
    }
}