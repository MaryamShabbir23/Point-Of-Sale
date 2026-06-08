<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use Validator;

class ExpenseController extends Controller
{
    public function __construct(private StoreContextService $storeContext) {}

    public function index()
    {
        Session::put('active_tab', 'expenses');
        $storeId  = $this->storeContext->currentStoreId();
        $expenses = Expense::with('recorder')
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->latest('expense_date')
            ->get();

        $totalAmount = $expenses->sum('amount');

        return view('admin.expenses.index', compact('expenses', 'totalAmount'));
    }

    public function create()
    {
        Session::put('active_tab', 'expenses');
        $categories = ['Rent', 'Utilities', 'Salaries', 'Supplies', 'Maintenance', 'Transport', 'Marketing', 'Other'];
        $storeId    = $this->storeContext->currentStoreId();
        $stores     = $this->storeContext->isSuperAdmin() && !$storeId
            ? \App\Models\Store::where('is_active', 1)->orderBy('name')->get()
            : collect();

        return view('admin.expenses.add', compact('categories', 'storeId', 'stores'));
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $validator = Validator::make($request->all(), [
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'amount'       => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $storeId = (int) ($request->store_id ?? $this->storeContext->currentStoreId() ?? 1);

        $expense = Expense::create([
            'store_id'     => $storeId,
            'recorded_by'  => Auth::guard('admin')->id(),
            'category'     => $request->category,
            'title'        => $request->title,
            'description'  => $request->description,
            'amount'       => $request->amount,
            'expense_date' => $request->expense_date,
            'sync_status'  => 'pending',
        ]);

        return response()->json([
            'message'  => 'Expense recorded successfully!',
            'redirect' => 'expense/edit/' . $expense->id,
        ]);
    }

    public function edit(int $id)
    {
        Session::put('active_tab', 'expenses');
        $expense = Expense::find($id);
        if (!$expense) {
            return redirect('admin/expenses')->with('error_message', 'Expense not found.');
        }
        $categories = ['Rent', 'Utilities', 'Salaries', 'Supplies', 'Maintenance', 'Transport', 'Marketing', 'Other'];
        return view('admin.expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $expense   = Expense::findOrFail($request->id);
        $validator = Validator::make($request->all(), [
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'amount'       => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $expense->update([
            'category'     => $request->category,
            'title'        => $request->title,
            'description'  => $request->description,
            'amount'       => $request->amount,
            'expense_date' => $request->expense_date,
            'sync_status'  => 'pending',
        ]);

        return response()->json(['message' => 'Expense updated successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        Expense::findOrFail($request->id)->delete();
        return response()->json(['message' => 'Expense deleted successfully!']);
    }
}
