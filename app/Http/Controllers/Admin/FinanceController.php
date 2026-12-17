<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(): View
    {
        $orders = Order::orderByDesc('created_at')->get();
        $expenses = Expense::orderByDesc('expense_date')->orderByDesc('id')->get();

        $incomeActive = $orders->where('status', 'active')->sum('price');
        $incomeProcessing = $orders->where('status', 'processing')->sum('price');
        $incomePending = $orders->where('status', 'pending')->sum('price');
        $incomeTotalAll = $orders->sum('price');
        $incomeCancelled = $orders->where('status', 'cancelled')->sum('price');
        $incomeSuspended = $orders->where('status', 'suspended')->sum('price');
        $totalExpenses = $expenses->sum('amount');
        $netProfit = $incomeActive - $totalExpenses;

        $countActive = $orders->where('status', 'active')->count();
        $countPending = $orders->where('status', 'pending')->count();
        $countProcessing = $orders->where('status', 'processing')->count();
        $countSuspended = $orders->where('status', 'suspended')->count();
        $countCancelled = $orders->where('status', 'cancelled')->count();

        // monthly income (active orders) grouped by Y-m
        $monthlyIncome = $orders->where('status', 'active')
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))
            ->map(fn ($group, $key) => [
                'month' => $key,
                'label' => $group->first()->created_at->format('M Y'),
                'total' => $group->sum('price'),
                'count' => $group->count(),
            ])
            ->sortKeysDesc()
            ->values();

        // income by service
        $incomeByService = $orders->where('status', 'active')
            ->groupBy('item_name')
            ->map(fn ($group, $name) => [
                'name' => $name,
                'total' => $group->sum('price'),
                'count' => $group->count(),
            ])
            ->sortByDesc('total')
            ->values();

        return view('admin.finance.index', [
            'brand' => config('mincity.brand'),
            'orders' => $orders,
            'expenses' => $expenses,
            'incomeActive' => $incomeActive,
            'incomeProcessing' => $incomeProcessing,
            'incomePending' => $incomePending,
            'incomeTotalAll' => $incomeTotalAll,
            'incomeCancelled' => $incomeCancelled,
            'incomeSuspended' => $incomeSuspended,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'countActive' => $countActive,
            'countPending' => $countPending,
            'countProcessing' => $countProcessing,
            'countSuspended' => $countSuspended,
            'countCancelled' => $countCancelled,
            'monthlyIncome' => $monthlyIncome,
            'incomeByService' => $incomeByService,
        ]);
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        Expense::create($data);

        return back()->with('status', 'Pengeluaran berhasil ditambahkan.');
    }

    public function destroyExpense(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return back()->with('status', 'Data pengeluaran dihapus.');
    }
}
