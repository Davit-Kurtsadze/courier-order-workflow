<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class CourierController extends Controller
{
    public function index() {
        $orders = \App\Models\Order::with('restaurant')->get();
        return view('courier.dashboard', compact('orders'));
    }

    public function uploadReport(Request $request, $orderId) {
        $request->validate([
            'report_file' => 'required|mimes:txt|max:1024', 
        ]);

        $order = Order::findOrFail($orderId);

        if ($request->hasFile('report_file')) {
            $path = $request->file('report_file')->store('reports', 'public');
            
            $order->delivery_report = $path;
            $order->status_id = 4;
            $order->save();
        }

        return back()->with('success', 'ანგარიში აიტვირთა და სტატუსი შეიცვალა!');
    }

    public function downloadPDF($id) {
        return $this->downloadInvoice($id);
    }

    public function downloadInvoice($id) {
        $order = Order::with('restaurant')->findOrFail($id);
        
        $pdf = Pdf::loadHTML("
            <h1>შეკვეთის ინვოისი #{$order->id}</h1>
            <p>რესტორანი: " . e($order->restaurant->name ?? 'უცნობია') . "</p>
            <p>სტატუსი: {$order->status_id}</p>
            <p>თარიღი: " . date('Y-m-d') . "</p>
        ");

        return $pdf->download("order_invoice_{$order->id}.pdf");
    }
}