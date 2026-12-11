<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\Admin\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:all,active,inactive'],
            'sort' => ['nullable', 'in:newest,oldest,name'],
        ]);

        $customers = Customer::query()
            ->where('is_internal', false);

        $metricsQuery = Customer::query()
            ->where('is_internal', false);

        if (! empty($filters['q'])) {
            $term = trim($filters['q']);
            $like = '%' . str_replace(
                ['%', '_'],
                ['\\%', '\\_'],
                $term
            ) . '%';

            $customers->where(function ($query) use ($like) {
                $query
                    ->where('name', 'like', $like)
                    ->orWhere('mobile', 'like', $like)
                    ->orWhere('email', 'like', $like);
            });
        }

        match ($filters['status'] ?? 'all') {
            'active' => $customers->where('is_active', true),
            'inactive' => $customers->where('is_active', false),
            default => null,
        };

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $customers->oldest(),
            'name' => $customers->orderBy('name'),
            default => $customers->latest(),
        };

        return view('admin.customers.index', [
            'customers' => $customers
                ->withCount(['orders', 'addresses'])
                ->paginate(15)
                ->withQueryString(),

            'metrics' => [
                'total' => (clone $metricsQuery)->count(),
                'active' => (clone $metricsQuery)
                    ->where('is_active', true)
                    ->count(),
                'inactive' => (clone $metricsQuery)
                    ->where('is_active', false)
                    ->count(),
                'recent' => (clone $metricsQuery)
                    ->where('created_at', '>=', now()->subDays(30))
                    ->count(),
            ],

            'filters' => $filters,
        ]);
    }

    public function updateStatus(
        Request $request,
        Customer $customer,
        AdminActivityLogger $activityLogger
    ): RedirectResponse {
        abort_if($customer->is_internal, 404);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $customer->update([
            'is_active' => (bool) $validated['is_active'],
        ]);

        $activityLogger->record(
            'customer.status_updated',
            $customer,
            ['is_active' => (bool) $validated['is_active']],
            $request
        );

        return redirect()
            ->route('admin.customers.index', $request->only([
                'q',
                'status',
                'sort',
                'page',
            ]))
            ->with(
                'success',
                $customer->is_active
                    ? 'حساب مشتری فعال شد.'
                    : 'حساب مشتری غیرفعال شد.'
            );
    }
}
