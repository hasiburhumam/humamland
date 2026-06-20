<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\MerchantService;
use App\Http\Controllers\Controller;
use App\Services\ReviewService;

class MerchantController extends Controller
{
    public function reviewList(Request $request)
    {
        return (new ReviewService())->reviewList($request);
    }

    public function index(Request $request)
    {
        return (new MerchantService())->index($request);
    }

    public function statusChange($item_id){
        return (new ReviewService())->changeStatus($item_id);
    }

    public function destroy($item_id){  
        return (new ReviewService())->destroy($item_id);
    }
}
