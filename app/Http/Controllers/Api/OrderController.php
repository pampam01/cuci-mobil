<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'plate_number' => 'required|string|max:12',
            'car_type' => 'required|string|in:Kecil,Sedang,Besar',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Memulai transaksi. Jika ada gagal, semua dibatalkan.
            $order = DB::transaction(function () use ($request) {
                
                // Langkah 1: Cari atau buat customer
                $customer = Customer::firstOrCreate(
                    ['phone_number' => $request->phone_number],
                    ['name' => $request->name]
                );

                // Langkah 2: Cari atau buat mobil untuk customer tsb
                $car = $customer->cars()->firstOrCreate(
                    ['plate_number' => $request->plate_number],
                    ['type' => $request->car_type]
                );

                // Langkah 3: Buat order baru untuk mobil tersebut
                $order = $car->orders()->create([
                    'status' => 'PENDING_PAYMENT',
                ]);

                return $order;
            });
            
            // Jika berhasil, kirim respons sukses
            return response()->json([
                'message' => 'Order created successfully. Please proceed to payment.',
                'order_id' => $order->id,
            ], 201);

        } catch (\Exception $e) {
            // Jika ada error selama transaksi
            return response()->json([
                'message' => 'Failed to create order.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    // ...
public function showStatusPage(Order $order)
{
    // Cukup tampilkan view, logika real-time ada di JavaScript
    return view('order.status', ['order' => $order]);
}
// ...
}
