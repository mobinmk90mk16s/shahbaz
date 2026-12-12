<?php

namespace App\Http\Requests;

class CheckoutRequest extends NormalizeMobileRequest
{
    /**
     * اجازه ثبت اطلاعات Checkout
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * نرمال‌سازی اطلاعات قبل از اعتبارسنجی
     */
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $postalCode = $this->input('postal_code');

        if (is_string($postalCode)) {

            $postalCode = strtr(trim($postalCode), [
                '۰' => '0',
                '۱' => '1',
                '۲' => '2',
                '۳' => '3',
                '۴' => '4',
                '۵' => '5',
                '۶' => '6',
                '۷' => '7',
                '۸' => '8',
                '۹' => '9',

                '٠' => '0',
                '١' => '1',
                '٢' => '2',
                '٣' => '3',
                '٤' => '4',
                '٥' => '5',
                '٦' => '6',
                '٧' => '7',
                '٨' => '8',
                '٩' => '9',
            ]);

            $postalCode = preg_replace(
                '/\s+/',
                '',
                $postalCode
            );

            $this->merge([
                'postal_code' => $postalCode,
            ]);
        }
    }

    /**
     * قوانین اعتبارسنجی
     */
    public function rules(): array
    {
        return [

            'recipient_name' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'mobile' => [
                'required',
                'string',
                'regex:/^09[0-9]{9}$/',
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

            'address_line' => [
                'required',
                'string',
                'min:8',
                'max:2000',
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

            'postal_code' => [
                'required',
                'string',
                'regex:/^[0-9]{10}$/',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'customer_note' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'shipping_method' => [
                'required',
                'string',
                'max:80',
            ],

            'save_address' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    /**
     * پیام‌های فارسی
     */
    public function messages(): array
    {
        return [

            'recipient_name.required' =>
                'نام تحویل‌گیرنده را وارد کنید.',

            'recipient_name.min' =>
                'نام تحویل‌گیرنده معتبر نیست.',

            'recipient_name.max' =>
                'نام تحویل‌گیرنده بیش از حد طولانی است.',

            'mobile.required' =>
                'شماره موبایل را وارد کنید.',

            'mobile.regex' =>
                'شماره موبایل باید یک شماره معتبر ۱۱ رقمی باشد.',

            'province.required' =>
                'استان را انتخاب کنید.',

            'city.required' =>
                'شهر را وارد کنید.',

            'address_line.required' =>
                'آدرس کامل را وارد کنید.',

            'address_line.min' =>
                'آدرس واردشده بیش از حد کوتاه است.',

            'postal_code.required' =>
                'کد پستی را وارد کنید.',

            'postal_code.regex' =>
                'کد پستی باید دقیقاً ۱۰ رقم باشد.',

            'email.email' =>
                'آدرس ایمیل معتبر نیست.',

            'customer_note.max' =>
                'توضیحات سفارش بیش از حد طولانی است.',

            'shipping_method.required' =>
                'لطفاً روش ارسال را انتخاب کنید.',

            'shipping_method.max' =>
                'روش ارسال انتخاب‌شده معتبر نیست.',

            'save_address.boolean' =>
                'گزینه ذخیره آدرس معتبر نیست.',
        ];
    }

    /**
     * نام فارسی فیلدها
     */
    public function attributes(): array
    {
        return [

            'recipient_name' => 'نام تحویل‌گیرنده',

            'mobile' => 'شماره موبایل',

            'province' => 'استان',

            'city' => 'شهر',

            'address_line' => 'آدرس',

            'plaque' => 'پلاک',

            'unit' => 'واحد',

            'postal_code' => 'کد پستی',

            'email' => 'ایمیل',

            'customer_note' => 'توضیحات سفارش',

            'shipping_method' => 'روش ارسال',

        ];
    }
}
