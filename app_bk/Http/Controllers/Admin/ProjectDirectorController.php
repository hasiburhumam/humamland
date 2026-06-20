<?php

namespace App\Http\Controllers\Admin;


use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectDirector;
use App\Models\AdminDebitCashbook;
use Illuminate\Support\Facades\DB;
use App\Models\AdminCreditCashbook;
use App\Http\Controllers\Controller;
use App\Models\AdminBalance;
use Illuminate\Support\Facades\Auth;
use App\Models\ProjectDirectorRefund;
use App\Models\ProjectDirectorPayment;
use App\Services\SmsService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use NumberFormatter;

class ProjectDirectorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $item_list = ProjectDirector::with("project:id,name,share_qty")->orderBy('id', 'DESC')->get();
            return send_single_data('item_list', $item_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required',
            'name' => 'required',
            'phone'  => 'required|min:11|max:11',
            'email'  => 'nullable|max:100',
            'address'  => 'required',
            'share_qty' => 'required|min:1',
            'share_value' => 'required',
            'designation' => 'required',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/director', 'public');
                $data['image'] = $path;
            }
            $data['password'] = Hash::make($data['phone']);
            $data['total_amount'] = intval($data['share_value']) * intval($data['share_qty']);
            ProjectDirector::query()->create($data);
            DB::commit();
            return send_ms("Successfully Added New Director", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $item = ProjectDirector::findOrFail($id);
            return send_single_data('item', $item, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $item = ProjectDirector::findOrFail($id);
        $data = $request->validate([
            'project_id' => 'required',
            'name' => 'required',
            'phone'  => 'required|min:11|max:11',
            'email'  => 'nullable|max:100',
            'address'  => 'required',
            'share_value'  => 'required',
            'share_qty'  => 'required',
            'designation'=> 'required',
        ]);


        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($item->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($item->image);
                }
                $path = $request->file('imageFile')->store('images/admin/director', 'public');
                $data['image'] = $path;
            }
            $data['password'] = $data['phone'] ? Hash::make($data['phone']) : $item->password;
            $data['total_amount'] = intval($data['share_value']) * intval($data['share_qty']);
            $item->update($data);
            DB::commit();
            return send_ms("Successfully Updated Director", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $item = ProjectDirector::findOrFail($id);
            $item->status = $item->status == 'active' ? 'inactive' : 'active';
            $item->save();
            $message = 'Successfully ' . $item->status . ' Director';
            return send_ms($message, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function projectWiseDirector($id)
    {
        try {
            $project = Project::findOrFail($id);
            $item_list = ProjectDirector::where('project_id', $id)->orderBy('id', 'DESC')->get();
            return response()->json([
                'status' => true,
                'project' => $project,
                'item_list' => $item_list,
            ]);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function details($id)
    {
        try {
            $director = ProjectDirector::with('project')->findOrFail($id);
            $payment_list = ProjectDirectorPayment::with('creator', 'balance')->select('*', DB::raw('DATE_FORMAT(created_at,"%d %M %Y") as date'))->where('project_director_id', $director->id)->orderBy('id', 'DESC')->get();
            $refund_list = ProjectDirectorRefund::with('creator', 'balance')->select('*', DB::raw('DATE_FORMAT(created_at,"%d %M %Y") as date'))->where('project_director_id', $director->id)->orderBy('id', 'DESC')->get();
            return response()->json([
                'status' => true,
                'director' => $director,
                'payment_list' => $payment_list,
                'refund_list' => $refund_list,
            ]);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function paymentStore(Request $request)
    {

        $data = $request->validate([
            'project_director_id' => 'required|integer',
            'trx_id' => 'nullable',
            'comment' => 'nullable',
            'amount' => 'required|integer|min:1',
            'balance_id' => 'required|integer|min:1',
        ]);



        DB::beginTransaction();
        try {
            /* ====================== Admin Balance Update ====================== */ 
            $balance = AdminBalance::findOrFail($data['balance_id']);
            $balance->amount = ($balance->amount + $data['amount']);
            $balance->save();

            /* ====================== Project Director Update ====================== */ 
            $director = ProjectDirector::where('id', $data['project_director_id'])->firstOrFail();
            $director->total_paid_amount =  $director->total_paid_amount + $data['amount'];
            $director->save();

            /* ====================== Project Director Payment Store ====================== */ 
            $data['created_by_id'] = Auth::guard('admin')->user()->id;
            ProjectDirectorPayment::create($data);

            /* ====================== Admin Credit Cashbook Store ====================== */ 
            $data['purpose'] = "director payment  refund  " . $director->name;
            $data['comments'] = $request->comment ??  "director payment collection " . $director->name;
            $data['date']  = date('Y-m-d');
            $data['create_by_id']  = Auth::guard('admin')->user()->id;
            $data['is_income']  = 'no';
            AdminCreditCashbook::query()->create($data);

            /* ====================== Send message in Project Director ====================== */ 
            $payable_amount = $director->total_amount -  $director->total_paid_amount;
            (new SmsService())::directorPaymentConfirmationMessage($director,$data['amount'],$director->total_paid_amount,$payable_amount,$director->total_amount);

            DB::commit();
            return send_ms('Successfully Collect Payment', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function refundStore(Request $request)
    {

        $data = $request->validate([
            'project_director_id' => 'required|integer',
            'trx_id' => 'nullable',
            'comment' => 'nullable',
            'amount' => 'required|integer|min:1',
            'balance_id' => 'required|integer|min:1',
        ]);



        DB::beginTransaction();
        try {
            $director = ProjectDirector::where('id', $data['project_director_id'])->firstOrFail();
            /* ====================== Admin Balance Update ====================== */ 
            $balance = AdminBalance::findOrFail($data['balance_id']);

            if($balance->amount < $data['amount']){
                DB::commit();
                return send_ms('Please Check your balance',false);
            }

            if($director->total_paid_amount < $data['amount']){
                DB::commit();
                return send_ms('Please Check your Paid Amount',false);
            }

            $balance->amount = ($balance->amount - $data['amount']);
            $balance->save();

            /* ====================== Project Director Update ====================== */ 
            $director->total_paid_amount =  $director->total_paid_amount - $data['amount'];
            $director->total_refund_amount =  $director->total_refund_amount + $data['amount'];
            $director->save();

            /* ====================== Project Director Payment Store ====================== */ 
            $data['created_by_id'] = Auth::guard('admin')->user()->id;
            ProjectDirectorRefund::create($data);

            /* ====================== Admin Credit Cashbook Store ====================== */ 
            $data['purpose'] = "director payment  refund  " . $director->name;
            $data['comments'] = $request->comment ??  "director payment collection " . $director->name;
            $data['date']  = date('Y-m-d');
            $data['create_by_id']  = Auth::guard('admin')->user()->id;
            $data['is_expense']  = 'no';
            AdminDebitCashbook::query()->create($data);

            /* ====================== Send message in Project Director ====================== */ 
            $payable_amount = $director->total_amount -  $director->total_paid_amount ;
            (new SmsService())::directorRefundConfirmationMessage($director,$data['amount'],$payable_amount);
            DB::commit();
            return send_ms('Successfully Refund Payment', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }

    }




    public function projectWiseDirectorPDF($id)
    {
        $data['project'] = Project::findOrFail($id);
        $data['share_holder_lists'] = ProjectDirector::where('project_id', $id)->orderBy('id', 'DESC')->get();
        $data['total_sale_value'] =  self::formatBangladeshiNumber(ProjectDirector::where('project_id', $id)->sum('total_amount'));
        $data['received_amount'] = self::formatBangladeshiNumber(ProjectDirector::where('project_id', $id)->sum('total_paid_amount'));
        $data['due_amount'] = self::formatBangladeshiNumber(ProjectDirector::where('project_id', $id)->sum('total_amount') - ProjectDirector::where('project_id', $id)->sum('total_paid_amount'));

        
        return view('admin.invoice.projectWiseDirector', compact('data'));     
    }


    
    public static function formatBangladeshiNumber($number) {
        $formatter = new NumberFormatter('en_IN', NumberFormatter::DECIMAL);
        return $formatter->format($number);
    }



    public function paymentWiseMoneyReceipt($id)
    {
       $payment =  ProjectDirectorPayment::with(['projectDirector.project','balance'])->findOrFail($id);
       return response()->json([
            'success' => true,
            'payment' => $payment,
       ]);
    }



    public function sendMessage(Request $request){
        // return $request->all();
        $message = $request->message;
        $directors = ProjectDirector::where('status','active')->get();
        ProjectDirector::sendMessageToDirector($directors,$message);
        return response()->json([
          'status' => true,
          'message' => 'Message Send',
        ]);
    }

}
