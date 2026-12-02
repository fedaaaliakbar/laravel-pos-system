<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('stock', 'asc')->get();
        $invoices = Invoice::with('items.product')->latest()->take(10)->get();
        $lowStockProducts = Product::where('stock', '<', 5)->get();

        // إحصائيات المبيعات اليومية
        $todaySales = Invoice::whereDate('created_at', today())->sum('total_amount');
        $todayInvoicesCount = Invoice::whereDate('created_at', today())->count();

        return view('pos', compact('products', 'invoices', 'lowStockProducts', 'todaySales', 'todayInvoicesCount'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:products,barcode',
            'price' => 'required|numeric|min:0.1',
            'stock' => 'required|integer|min:1',
        ]);

        Product::create($request->all());

        return redirect()->back()->with('success', 'تمت إضافة المنتج للمخزون بنجاح!');
    }

    public function createInvoice(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return redirect()->back()->with('error', "عذراً، الكمية المتوفرة من ({$product->name}) هي {$product->stock} قطع فقط!");
        }

        DB::transaction(function () use ($request, $product) {
            $total = $product->price * $request->quantity;

            $invoice = Invoice::create([
                'customer_name' => $request->customer_name ?: 'عميل نقدي',
                'total_amount' => $total,
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'unit_price' => $product->price,
            ]);

            $product->decrement('stock', $request->quantity);
        });

        return redirect()->back()->with('success', 'تم إصدار الفاتورة وخصم الكمية من المخزون بنجاح!');
    }

    // دالة عرض الفاتورة للطباعة
    public function printInvoice($id)
    {
        $invoice = Invoice::with('items.product')->findOrFail($id);
        return view('receipt', compact('invoice'));
    }
}
