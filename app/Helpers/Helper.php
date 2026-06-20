<?php

// use stdClass;
use Carbon\Carbon;
use App\Models\InvoiceSetting;
use Illuminate\Support\Facades\Auth;

function merchant_id()
{
    $auth = Auth::guard('merchant')->user();
    return $auth->id;
}

function owner_merchant_id()
{
    $auth = Auth::guard('merchant')->user();
    if ($auth->owner_id == null && $auth->role == 'owner') {
        return $auth->id;
    } else {
        return $auth->owner_id;
    }
}

function admin_id()
{
    $auth = Auth::guard('admin')->user();
    return $auth->id;
}

function send_ms($msg, $status)
{
    return response()->json([
        'status' => $status,
        'message' => $msg,
    ]);
}

function send_single_data($dataKey, $data, $status)
{
    return response()->json([
        'status' => $status,
        $dataKey => $data,
    ]);
}

function send_single_data_with_message($dataKey, $data, $status, $message)
{
    return response()->json([
        'status' => $status,
        'message' => $message,
        $dataKey => $data,
    ]);
}

function activeInactive($dataKey, $data, $status, $message)
{
    return response()->json([
        'status' => $status,
        $dataKey => $data,
        'message' => $message,
    ]);
}

function invoiceSettings()
{
    return InvoiceSetting::where('merchant_id', session()->get('owner_merchant'))->firstOrFail();
}

/* ========================= Previous month and years ============================== */
function previousMonthYearsObject()
{
    $currentMonth = Carbon::now();
    $previousMonthYears = [];

    for ($i = 1; $i <= 12; $i++) {
        $previousMonth = $currentMonth->subMonth();

        $object = new stdClass();
        $object->month_name = $previousMonth->format('F');
        $object->month = $previousMonth->format('m');
        $object->year = $previousMonth->format('Y');
        $previousMonthYears[] = $object;
    }
    // push current month
    $current_month_year = new stdClass();
    $current_month_year->month_name = Carbon::now()->format('F');
    $current_month_year->month = Carbon::now()->format('m');
    $current_month_year->year = Carbon::now()->format('Y');

    array_unshift($previousMonthYears, $current_month_year);

    return $previousMonthYears;
}

function previousMonthYears()
{
    $currentMonth = Carbon::now();
    $previousMonthYears = [];

    for ($i = 1; $i <= 12; $i++) {
        $previousMonth = $currentMonth->subMonth();
        $previousMonthYears[] = $previousMonth->format('F Y');
    }
    // push current month
    array_unshift($previousMonthYears, Carbon::now()->format('F Y'));

    return $previousMonthYears;
}
