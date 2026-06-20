<?php

namespace App\Services\Admin;

use App\Models\Portfolio;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Class PortfolioService
 * @package App\Services
 */
class PortfolioService
{
    /* Blade query */
    public function blogList()
    {
        return Portfolio::where('status', 'publish')->inRandomOrder()->limit(3)->get();
    }

    /* Blade query */



    /* ++++++++++++++++++++ Portfolio list ++++++++++++++++++++ */
    public function index()
    {
        try {
            $portfolio_list = Portfolio::orderBy('id', 'DESC')->get();
            return send_single_data('portfolio_list', $portfolio_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++ Portfolio show ++++++++++++++++++++ */
    public function show($id)
    {
        try {
            $portfolio = Portfolio::findOrFail($id);
            return send_single_data('portfolio', $portfolio, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++ Portfolio store ++++++++++++++++++++ */
    public function store($data, $request)
    {
        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/portfolio', 'public');
                $data['image'] = $path;
            }
            Portfolio::query()->create($data);
            DB::commit();
            return send_ms("Successfully Added New Portfolio", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++ Portfolio Update ++++++++++++++++++++ */
    public function update($data, $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);
        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($portfolio->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($portfolio->image);
                }
                $path = $request->file('imageFile')->store('images/admin/portfolio', 'public');
                $data['image'] = $path;
            }
            $portfolio->update($data);
            DB::commit();
            return send_ms("Successfully Update Portfolio", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }



    /* ++++++++++++++++++++ Portfolio delete ++++++++++++++++++++ */
    public function destroy($id)
    {
        try {
            $portfolio = Portfolio::findOrFail($id);
            if (Storage::disk('public')->exists($portfolio->image)) {
                // Delete the existing file
                Storage::disk('public')->delete($portfolio->image);
            }
            $portfolio->delete();
            return send_ms('Successfully Delete Portfolio', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }



    /* ++++++++++++++++++++ blog publish & unpublish ++++++++++++++++++++ */
    public function publishUnpublish($id)
    {
        try {
            $portfolio = Portfolio::findOrFail($id);
            if ($portfolio->status == 'publish') {
                $portfolio->status = 'unpublish';
            } else {
                $portfolio->status = 'publish';
            }
            $portfolio->save();
            $message = 'Successfully ' . $portfolio->status . ' Portfolio';
            return send_ms($message, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    /* +++++++++++++++++++++ End Class ++++++++++++++++++++++ */
}
