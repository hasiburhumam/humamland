<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\PortfolioService;
use Illuminate\Http\Request;


class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return (new PortfolioService())->index();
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
            'title' => 'required',
            'title_bn' => 'required',
            'description' => 'required',
            'description_bn' => 'required',
            'feature' => 'required',
            'feature_bn' => 'required',
            'url' => 'required',
            'image_position' => 'required'
        ]);
        return (new PortfolioService())->store($data, $request);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return (new PortfolioService())->show($id);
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
        $data = $request->validate([
            'title' => 'required',
            'title_bn' => 'required',
            'description' => 'required',
            'description_bn' => 'required',
            'feature' => 'required',
            'feature_bn' => 'required',
            'url' => 'required',
            'image_position' => 'required'
        ]);
        return (new PortfolioService())->update($data, $request, $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return (new PortfolioService())->destroy($id);
    }

    /**
     * Publish & Unpublish the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function publishUnpublish($id)
    {
        return (new PortfolioService())->publishUnpublish($id);
    }
}
