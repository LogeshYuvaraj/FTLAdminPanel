<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $response = Http::timeout(10)->get('http://172.232.122.198:5000/orders');

            if ($response->successful()) {
                $data = $response->json();

                // Force array of orders
                if (isset($data['data']) && is_array($data['data'])) {
                    $orders = $data['data'];
                } elseif (is_array($data)) {
                    $orders = $data;
                } else {
                    $orders = [];
                }
            } else {
                $orders = [];
            }
        } catch (\Exception $e) {
            $orders = [];
        }

        return view('home', compact('orders'));
    }
    public function list()
    {
        return view('vendors');
    }
    public function create()
    {
        return view('create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|string',
            'vendor_name' => 'required|string',
            'contact_person_name' => 'required|string',
            'contact_phone' => 'required|string',
            'email' => 'nullable|email',
            'gst_number' => 'nullable|string',
            'registered_address' => 'nullable|string',
            'account_number' => 'nullable|string',
            'account_holder_name' => 'nullable|string',
            'ifsc_code' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'branch_name' => 'nullable|string',
        ]);

        $response = Http::post(
            'http://172.232.122.198:5000/api/vendor',
            $validated
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }
    public function vlist()
    {
        return view('vehicles');
    }
    public function vcreate()
    {
        return view('vcreate');
    }
}
