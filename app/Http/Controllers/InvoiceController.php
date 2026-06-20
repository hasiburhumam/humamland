<?php

namespace App\Http\Controllers;

use App\Models\InvoiceImage;
use App\Models\MerchantCompany;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\ServiceQuotation;
use App\Models\ServiceQuotationItem;
use App\Models\ServiceSaleItem;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    /* ++++++++++++++++++++++++++++ Inventory Module ++++++++++++++++++++++++++++ */
    public function inventory()
    {
        return MerchantCompany::where('merchant_id', owner_merchant_id())->firstOrFail();
    }

    // Sale Invoice ===========================
    public function inventorySaleInvoice($id)
    {
        try {
            $sale = Sale::with('customer:id,name,phone,address')->findOrFail($id);
            $sale_items = SaleItem::with('product:id,name,code,price')->where('sale_id', $sale->id)->get();
            $invoice_settings = invoiceSettings();
            $invoice = InvoiceImage::where('id', $invoice_settings->sale_template_id)->first();
            $company = $this->inventory();

            if (!empty($invoice)) {
                if ($invoice->name == 'small') {
                    return view("inventory.invoice.small_sale", compact('company', 'sale', 'sale_items', 'invoice_settings'));
                } else {
                    return view("inventory.invoice.large_sale", compact('company', 'sale', 'sale_items', 'invoice_settings'));
                }
            }
            return view("inventory.invoice.small_sale", compact('company', 'sale', 'sale_items', 'invoice_settings'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }

    // Purchase Invoice ===========================
    public function inventoryPurchaseInvoice($id)
    {
        try {
            $invoice_settings = invoiceSettings();
            $invoice = InvoiceImage::where('id', $invoice_settings->purchase_template_id)->first();
            $company = $this->inventory();
            $purchase = Purchase::with('supplier:id,name,phone,address')->findOrFail($id);
            $purchase_items = PurchaseItem::with('product:id,name,code,price')->where('purchase_id', $purchase->id)->get();

            if (!empty($invoice)) {
                if ($invoice->name == 'small') {
                    return view("inventory.invoice.small_purchase", compact('company', 'purchase', 'purchase_items', 'invoice_settings'));
                } else {
                    return view("inventory.invoice.large_purchase", compact('company', 'purchase', 'purchase_items', 'invoice_settings'));
                }
            }
            return view("inventory.invoice.large_purchase", compact('company', 'purchase', 'purchase_items', 'invoice_settings'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }

    // Service Quotation Invoice ===========================
    public function inventoryQuotationInvoice($id)
    {
        try {
            $company = $this->inventory();
            $quotation = ServiceQuotation::with('customer')->findOrFail($id);
            $quotation_items = ServiceQuotationItem::with('service')->where('service_quotation_id', $quotation->id)->get();
            return view("inventory.invoice.quotation", compact('company', 'quotation', 'quotation_items'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }

    // Service Quotation Invoice ===========================
    public function inventoryServiceSaleInvoice($id)
    {
        try {
            $company = $this->inventory();
            $sale = Sale::with('customer:id,name,phone,address')->findOrFail($id);
            $sale_items = ServiceSaleItem::with('service')->where('sale_id', $sale->id)->get();
            return view("inventory.invoice.service_sale", compact('company', 'sale', 'sale_items'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }





    /* ++++++++++++++++++++++++++++ Admin Module ++++++++++++++++++++++++++++ */





    /* ++++++++++++++++++++++++++++ End Class ++++++++++++++++++++++++++++ */
}
