<?php

namespace App\Services\Admin;

use App\Models\AdminBalance;
use App\Models\AdminDebitCashbook;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Class ExpenseService
 * @package App\Services
 */
class ExpenseService
{
    public function index($data)
    {

        try {
            if (!empty($data->start_date) && !empty($data->end_date)) {
                $expense_list = AdminDebitCashbook::with('project')->whereDate('created_at', '>=', $data->start_date)
                    ->whereDate('created_at', '<=', $data->end_date)
                    ->with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            } elseif (empty($data->start_date) && !empty($data->end_date)) {
                $expense_list = AdminDebitCashbook::with('project')->whereDate('created_at', '<=', $data->end_date)
                    ->with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            } elseif (!empty($data->start_date) && empty($data->end_date)) {
                $expense_list = AdminDebitCashbook::with('project')->whereDate('created_at', '>=', $data->start_date)
                    ->with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            } else {
                $expense_list = AdminDebitCashbook::with('project','balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            }

            return send_single_data('expense_list', $expense_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function show($id)
    {
        try {
            $expense = AdminDebitCashbook::findOrFail($id);
            return send_single_data('expense', $expense, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function storeDebit(array $data)
    {

        DB::beginTransaction();
        try {

            /* ============================ check balance ============================ */
            $balance = AdminBalance::findOrFail($data['balance_id']);
            if ($balance->amount < $data['amount']) {
                DB::commit();
                $message = 'Sorry your expense amount not available . your current balance is .' . $balance->amount;
                return send_ms($message, false);
            }

            AdminDebitCashbook::create($data);
            // update balance Amount
            $balance->amount = (intval($balance->amount) - intval($data['amount']));
            $balance->save();
            DB::commit();
            return send_ms('Successfully added new expense record', true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }


    public function updateDebitCashbooks($data, $id)
    {

        // return $data;
        DB::beginTransaction();
        try {
            $debit = AdminDebitCashbook::where('id', $id)->firstOrFail();
            if ($debit->status == 'lock') {
                DB::commit();
                return send_ms('This Expense Record Has Been Locked!', false);
            }
            //update Previous balance amount 
            $prev_balance =  AdminBalance::where('id', $debit->balance_id)->firstOrFail();
            $actual_balance = (intval($prev_balance->amount) + intval($debit->amount));
            /* Check balance */
            if ($actual_balance < $data['amount']) {
                DB::commit();
                $message = 'Sorry your expense amount not available . your current balance is .' . $actual_balance;
                return send_ms($message, false);
            }
            // previous balance save 
            $prev_balance->amount = (intval($prev_balance->amount) + intval($debit->amount));
            $prev_balance->save();

            // credit update
            $debit->update($data);

            // assign new balance Amount
            $balance =  AdminBalance::where('id', $debit->balance_id)->firstOrFail();
            $balance->amount = intval($balance->amount) - intval($data['amount']);
            $balance->save();
            DB::commit();
            return send_ms('Successfully updated Expense Record', true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }
}
