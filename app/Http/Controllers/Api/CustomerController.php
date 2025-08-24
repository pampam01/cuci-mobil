<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'plate_number' => 'required|string|max:12',
            'car_type' => 'required|string|in:Kecil,Sedang,Besar',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            DB::beginTransaction();

            // Cari atau buat customer baru berdasarkan nomor telepon
            $customer = Customer::firstOrCreate(
                ['phone_number' => $request->phone_number],
                ['name' => $request->name]
            );

            // Daftarkan mobil baru untuk customer tersebut
            // updateOrCreate akan membuat mobil baru atau update jika plat nomor sudah ada
            $car = $customer->cars()->updateOrCreate(
                ['plate_number' => $request->plate_number],
                ['type' => $request->car_type]
            );

            DB::commit();

            return response()->json([
                'message' => 'Customer and car data saved successfully!',
                'customer' => $customer,
                'car' => $car
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'An error occurred while saving data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function findByPhone($phone_number)
    {
        $customer = Customer::with('cars')->where('phone_number', $phone_number)->first();

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        
        return response()->json($customer, 200);
    }
}