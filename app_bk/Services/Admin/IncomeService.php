<?php

namespace App\Services\Admin;

use App\Models\AdminBalance;
use App\Models\AdminCreditCashbook;
use Illuminate\Support\Facades\DB;

/**
 * Class IncomeService
 * @package App\Services
 */
class IncomeService
{


    public function index($data)
    {
        try {
            if (!empty($data->start_date) && !empty($data->end_date)) {
                $income_list = AdminCreditCashbook::whereDate('created_at', '>=', $data->start_date)
                    ->whereDate('created_at', '<=', $data->end_date)
                    ->with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            } elseif (empty($data->start_date) && !empty($data->end_date)) {
                $income_list = AdminCreditCashbook::whereDate('created_at', '<=', $data->end_date)
                    ->with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            } elseif (!empty($data->start_date) && empty($data->end_date)) {
                $income_list = AdminCreditCashbook::whereDate('created_at', '>=', $data->start_date)
                    ->with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            } else {
                $income_list = AdminCreditCashbook::with('balance', 'createBy')
                    ->orderBy('id', 'DESC')->paginate($data->perPage);
            }

            return send_single_data('income_list', $income_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function show($id)
    {
        try {
            $income = AdminCreditCashbook::findOrFail($id);
            return send_single_data('income', $income, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function store($data)
    {
        DB::beginTransaction();
        try {
            $credit = AdminCreditCashbook::create($data);
            // update balance Amount
            $balance = AdminBalance::where('id', $credit->balance_id)->firstOrFail();
            $balance->amount = intval($balance->amount) + intval($credit->amount);
            $balance->save();
            DB::commit();
            return send_ms('Successfully added new income record', true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }


    public function update($data, $id)
    {
        DB::beginTransaction();
        try {
            $credit = AdminCreditCashbook::where('id', $id)->firstOrFail();
            if ($credit->status == 'lock') {
                DB::commit();
                return send_ms('This Income Record Has Been Locked!', false);
            }
            //update Previous balance amount 
            $prev_balance =  AdminBalance::where('id', $credit->balance_id)->firstOrFail();
            $prev_balance->amount = intval($prev_balance->amount) - intval($credit->amount);
            $prev_balance->save();
            $credit->update($data);

            // assign new balance Amount
            $balance = AdminBalance::where('id', $data['balance_id'])->firstOrFail();
            $balance->amount = intval($balance->amount) + intval($data['amount']);
            $balance->save();
            DB::commit();
            return send_ms('Successfully updated Income Record', true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }
}
