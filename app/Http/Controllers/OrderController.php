<?php

namespace App\Http\Controllers;

use App\Mail\OrderNotification;
use App\Models\Order;
use App\Models\ReservasiItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage; 
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Menampilkan formulir order.
     */
    public function create(Request $request)
    {
        if (!$request->package_id) {
             return redirect()->route('landing.service')->with('error', 'Silakan pilih paket adopsi terlebih dahulu.');
        }
        
        $reservasiItem = ReservasiItem::findOrFail($request->package_id);
        
        return view('orders.create', compact('reservasiItem')); 
    }

    /**
     * Menyimpan order baru, termasuk bukti transfer QRIS.
     * */
    public function store(Request $request)
    {

        $reservasiItem = ReservasiItem::findOrFail($request->reservasiitem_id);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $durationDays = $startDate->diffInDays($endDate) + 1; 


        $pricePerDay = $reservasiItem->price; 
        $expectedTotal = $pricePerDay * $durationDays;

         // 1. Validasi
        $request->validate([
            'reservasiitem_id' => 'required|exists:reservasiitems,id',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'whatsapp' => 'required|string|max:15',
            'payment_account' => 'nullable|string|max:255', 
            

            'proof_of_payment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5000', 
            
            'start_date' => 'required|date', 
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        
        // 2. Proses File Upload Bukti Transfer (menggunakan nama field dari form)
        $paymentProofPath = null;
        if($request->hasFile('proof_of_payment')) {
            $paymentProofPath = $request->file('proof_of_payment')->store('public/order_proofs');
            $paymentProofPath = str_replace('public/', '', $paymentProofPath); 
        }

        // 3. Simpan Order ke Database
        $order = Order::create([
            'reservasiitem_id' => $request->reservasiitem_id,
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            
            'payment_account' => $request->payment_account ?? 'QRIS_Transfer', 
            
            'payment_proof' => $paymentProofPath, 
            
            'status' => 'pending',
            'start_date' => $request->start_date,  
            'end_date' => $request->end_date,      
        ]);

        // 3. Kirim Notifikasi Email ke Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'pandanantamanlaut@gmail.com'); 
            Mail::to($adminEmail)->send(new OrderNotification($order));
        } catch (\Exception $e) {

        }

        // 4. Redirect ke Halaman Konfirmasi
        return redirect()->route('order.confirmation', $order->id)->with('success', 'Order berhasil dibuat. Menunggu konfirmasi pembayaran dari Admin.');
    
    
    }

    /**
     * Menampilkan halaman konfirmasi order.
     */
    public function confirmation($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('orders.confirmation', compact('order'));
    }
}