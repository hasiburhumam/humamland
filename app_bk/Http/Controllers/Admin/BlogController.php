<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\BlogService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return (new BlogService())->index();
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
            'blog_type_en' => 'required',
            'blog_type_bn' => 'required',
            'blog_title_en' => 'required',
            'blog_title_bn' => 'required',
            'blog_description_en' => 'required',
            'blog_description_bn' => 'required',
            'meta_title' => 'required',
            'meta_keyword' => 'required',
            'meta_description' => 'required',
        ]);
        return (new BlogService())->store($data, $request);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return (new BlogService())->show($id);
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
            'blog_type_en' => 'required',
            'blog_type_bn' => 'required',
            'blog_title_en' => 'required',
            'blog_title_bn' => 'required',
            'blog_description_en' => 'required',
            'blog_description_bn' => 'required',
            'meta_title' => 'required',
            'meta_keyword' => 'required',
            'meta_description' => 'required',
        ]);
        return (new BlogService())->update($data, $request, $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return (new BlogService())->destroy($id);
    }

    /**
     * Publish & Unpublish the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function publishUnpublish($id)
    {
        return (new BlogService())->publishUnpublish($id);
    }

    /* ++++++++++++++++++++++++++ End Class ++++++++++++++++++++++++++ */
}
