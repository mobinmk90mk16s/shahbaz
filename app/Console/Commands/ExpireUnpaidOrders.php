<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\Orders\OrderCancellationService;
use Illuminate\Console\Command;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'shahbaz:expire-unpaid-orders
                            {--dry-run : Preview without changes}
                            {--order= : Process a specific order ID}';

    protected $description =
        'Cancel expired unpaid orders and release inventory reservations';

    public function handle(
        OrderCancellationService $cancellations
    ): int {

        /*
        |--------------------------------------------------------------------------
        | دریافت مهلت پرداخت
        |--------------------------------------------------------------------------
        */

        $minutes = (int) config(
            'orders.reservation_minutes',
            30
        );

        if ($minutes <= 0) {

            $this->error(
                'Invalid order reservation timeout.'
            );

            return self::FAILURE;
        }

        $cutoff = now()->subMinutes($minutes);

        /*
        |--------------------------------------------------------------------------
        | پیدا کردن سفارش‌های منقضی‌شده
        |--------------------------------------------------------------------------
        */

        $query = Order::query()

            ->where('status', 'pending')

            ->where('payment_status', 'unpaid')

            ->where('fulfillment_status', 'unfulfilled')

            ->whereNotNull('placed_at')

            ->where('placed_at', '<=', $cutoff);

        /*
        |--------------------------------------------------------------------------
        | امکان بررسی یک سفارش مشخص برای تست
        |--------------------------------------------------------------------------
        */

        if ($this->option('order') !== null) {

            $orderId = (string) $this->option('order');

            if (! ctype_digit($orderId) || (int) $orderId < 1) {

                $this->error('Invalid order ID.');

                return self::FAILURE;
            }

            $query->whereKey((int) $orderId);
        }

        /*
        |--------------------------------------------------------------------------
        | حالت آزمایشی بدون تغییر دیتابیس
        |--------------------------------------------------------------------------
        */

        if ($this->option('dry-run')) {

            $count = $query->count();

            $this->info(
                "Expired orders found: {$count}"
            );

            $this->info(
                'DRY RUN - No database changes.'
            );

            return self::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | پردازش سفارش‌های منقضی‌شده
        |--------------------------------------------------------------------------
        */

        $cancelled = 0;

        $skipped = 0;

        $failed = 0;

        $query->chunkById(
            100,

            function ($orders) use (
                $cancellations,
                $cutoff,
                &$cancelled,
                &$skipped,
                &$failed
            ): void {

                foreach ($orders as $order) {

                    try {

                        $result = $cancellations
                            ->expireUnpaid(
                                $order,
                                $cutoff
                            );

                        if ($result) {

                            $cancelled++;

                            $this->info(
                                "Cancelled: {$order->order_number}"
                            );

                        } else {

                            $skipped++;
                        }

                    } catch (\Throwable $exception) {

                        $failed++;

                        report($exception);

                        $this->error(
                            "Failed: {$order->order_number}"
                        );
                    }
                }
            }
        );

        /*
        |--------------------------------------------------------------------------
        | گزارش نهایی
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->table(
            ['Operation', 'Count'],
            [
                ['Cancelled', $cancelled],
                ['Skipped', $skipped],
                ['Failed', $failed],
            ]
        );

        return $failed > 0
            ? self::FAILURE
            : self::SUCCESS;
    }
}

