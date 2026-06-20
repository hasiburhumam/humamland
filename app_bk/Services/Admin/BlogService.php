<?php

namespace App\Services\Admin;

use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

/**
 * Class BlogService
 * @package App\Services
 */
class BlogService
{
    /* Blade query */
    public function blogList()
    {
        return Blog::where('status', 'publish')->inRandomOrder()->limit(3)->get();
    }

    public function blogDetails($id)
    {
        return Blog::where('status', 'publish')->where('id', $id)->firstOrFail();
    }

    public function randomBlogList()
    {
        return Blog::where('status', 'publish')->inRandomOrder()->limit(12)->get();
    }
    /* Blade query */



    /* ++++++++++++++++++++ blog list ++++++++++++++++++++ */
    public function index()
    {
        try {
            $blog_list = Blog::orderBy('id', 'DESC')->get();
            return send_single_data('blog_list', $blog_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++ blog show ++++++++++++++++++++ */
    public function show($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blog->{'meta_keyword'} =  explode(", " ,$blog->meta_keyword);
            return send_single_data('blog', $blog, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++ blog store ++++++++++++++++++++ */
    public function store($data, $request)
    {
        DB::beginTransaction();
        try {
            $data['create_by_id'] = admin_id();
            $data['blog_slug_en'] = Str::slug($data['blog_title_en']);
            $data['blog_slug_bn'] = Str::slug($data['blog_title_bn']);
            $data['meta_keyword'] = implode(', ', $data['meta_keyword']);
            //save product multiple image in store directory
            if ($request->hasFile('imageFile')) {
                $files = $request->file('imageFile');
                //make thumbnail image
                $filename = time() . $files->getClientOriginalName();
                $image_resize = Image::make($files->getRealPath());
                $image_resize->resize(970, 470, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $image_resize->save(public_path('storage/images/admin/blog/' . $filename));
                $data['image'] = 'images/admin/blog/' . $filename;
            }
            Blog::query()->create($data);
            DB::commit();
            return send_ms("Successfully Added New Blog", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++ blog Update ++++++++++++++++++++ */
    public function update($data, $request, $id)
    {
        $blog = Blog::findOrFail($id);
        DB::beginTransaction();
        try {
            $data['create_by_id'] = admin_id();
            $data['blog_slug_en'] = Str::slug($data['blog_title_en']);
            $data['blog_slug_bn'] = Str::slug($data['blog_title_bn']);
            $data['meta_keyword'] = implode(', ', $data['meta_keyword']);
            //save product multiple image in store directory
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($blog->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($blog->image);
                }

                $files = $request->file('imageFile');
                //make thumbnail image
                $filename = time() . $files->getClientOriginalName();
                $image_resize = Image::make($files->getRealPath());
                $image_resize->resize(970, 470, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $image_resize->save(public_path('storage/images/admin/blog/' . $filename));
                $data['image'] = 'images/admin/blog/' . $filename;
            }
            $blog->update($data);
            DB::commit();
            return send_ms("Successfully Added New Blog", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }



    /* ++++++++++++++++++++ blog delete ++++++++++++++++++++ */
    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            if (Storage::disk('public')->exists($blog->image)) {
                // Delete the existing file
                Storage::disk('public')->delete($blog->image);
            }
            $blog->delete();
            return send_ms('Successfully Delete Blog', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }



    /* ++++++++++++++++++++ blog publish & unpublish ++++++++++++++++++++ */
    public function publishUnpublish($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            if ($blog->status == 'publish') {
                $blog->status = 'unpublish';
            } else {
                $blog->status = 'publish';
            }
            $blog->save();
            $message = 'Successfully ' . $blog->status . ' blog';
            return send_ms($message, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    /* +++++++++++++++++++++ End Class ++++++++++++++++++++++ */
}
