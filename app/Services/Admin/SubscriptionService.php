<?php

namespace App\Services\Admin;

use App\Models\SubscriptionBill;
use App\Models\SubscriptionPayment;

/**
 * Class SubscriptionService
 * @package App\Services
 */
class SubscriptionService
{
    public function bill_list($data)
    {
        if ($data->search == null) {
            $bill_list = SubscriptionBill::with('merchant')->orderBy('id', 'DESC')->paginate($data->perPage ?? 50);
        } else {
            $bill_list = SubscriptionBill::with('merchant')
                ->where('invoice_no', 'like', '%' . $data->search . '%')
                ->orWhere('status', 'like', '%' . $data->search . '%')
                ->orderBy('id', 'DESC')
                ->paginate($data->perPage ?? 50);
        }
        return $bill_list;
    }

    public function payment_list($data)
    {
        if ($data->search == null) {
            $payment_list = SubscriptionPayment::with('merchant')->orderBy('id', 'DESC')->paginate($data->perPage ?? 50);
        } else {
            $payment_list = SubscriptionPayment::with('merchant')
                ->where('transaction_no', 'like', '%' . $data->search . '%')
                ->orWhere('payment_method', 'like', '%' . $data->search . '%')
                ->orderBy('id', 'DESC')
                ->paginate($data->perPage ?? 50);
        }
        return $payment_list;
    }
}
