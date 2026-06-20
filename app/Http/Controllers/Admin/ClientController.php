<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::orderBy('id','desc')->where('status',$request->status)->get();
        return response()->json([
            'status'    => true,
            'clients'   => $clients,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'nullable',
            'comment' => 'nullable',
        ]);
        $client = new Client();
        $client->name = $request->name;
        $client->address = $request->address;
        $client->comment = $request->comment;
        $client->phone = $request->phone;
        $client->save();

        return response()->json([
            'status'    => true,
            'message'   => 'Client added',
        ]);

    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);

        return response()->json([
            'status'    => true,
            'client'   => $client,
        ]);
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'nullable',
            'comment' => 'nullable',
        ]);
        $client = Client::findOrFail($id);
        $client->name = $request->name;
        $client->address = $request->address;
        $client->comment = $request->comment;
        $client->phone = $request->phone;
        $client->save();

        return response()->json([
            'status'    => true,
            'message'   => 'Client Updated',
        ]);

    }



    public function status($id)
    {
        $client = Client::findOrFail($id);
        if($client->status == 1){
            $client->status = 0;
        }else{
            $client->status = 1;
        }
        $client->save();
        return response()->json([
            'status'    => true,
            'message'   => 'Status Changed',
        ]);
    }


    public function clientPDF()
    {
        $clients = Client::where('status',1)->orderBy('id','desc')->get();
        return view('admin.invoice.client_pdf', compact('clients'));     

    }
}
