<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function index()
    {
        return response()->json(Account::with('transactions')->get());
    }

    public function show(Account $account)
    {
        return response()->json($account->load('transactions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'balance' => 'sometimes|numeric',
        ]);

        $account = Account::create($data);

        return response()->json($account, 201);
    }

    public function update(Request $request, Account $account)
    {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'balance' => 'sometimes|numeric',
        ]);

        $account->update($data);

        return response()->json($account);
    }

    public function destroy(Account $account)
    {
        $account->delete();

        return response()->json(null, 204);
    }

    // Create a transaction and update account balance
    public function transact(Request $request, Account $account)
    {
        $data = $request->validate([
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($account, $data) {
            $transaction = Transaction::create([
                'account_id' => $account->id,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
            ]);

            $delta = $data['type'] === 'credit' ? $data['amount'] : -1 * $data['amount'];
            $account->balance = $account->balance + $delta;
            $account->save();

            return response()->json([
                'account' => $account,
                'transaction' => $transaction,
            ], 201);
        });
    }
}
