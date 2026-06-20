<?php

namespace App\Services\Admin;

use App\Models\InvoiceImage;

/**
 * Class InvoiceImageService
 * @package App\Services
 */
class InvoiceImageService
{
    public function index()
    {
        $inv_image = InvoiceImage::orderBy('id', 'DESC')->get();
        return $inv_image;
    }
}
