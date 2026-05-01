<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\Paginator;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function showLogin()
    {
        return view('login');   // your custom login blade
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        try {

            $response = Http::asJson()->post(
                'http://139.59.4.76:5000/api/users/login',
                [
                    'email'    => $request->email,
                    'password' => $request->password,
                ]
            );

            $data = $response->json();

            // API returned error (400, 401, etc)
            if ($response->failed()) {

                return back()
                    ->withErrors([
                        'email' => $data['message'] ?? 'Login failed'
                    ])
                    ->withInput();
            }

            // API success (only if your API sends success=true)
            if (!empty($data['success']) && $data['success'] === true) {

                // If later API sends token/user, store them here
                Session::put('api_user', $data['data'] ?? null);
                Session::put('api_token', $data['token'] ?? null);

                return redirect()->route('home');
            }

            // fallback (safety)
            return back()
                ->withErrors([
                    'email' => $data['message'] ?? 'Invalid login'
                ])
                ->withInput();
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            return back()
                ->withErrors([
                    'email' => 'Unable to connect login service'
                ])
                ->withInput();
        }
    }
    public function hindex()
    {
        $orders = $this->fetchFromApi('orders');

        return view('home', compact('orders'));   // or your dashboard view
    }

    public function aindex()
    {
        $orders = $this->fetchFromApi('orders');

        return view('ahome', compact('orders'));   // or your dashboard view
    }
    public function logout(Request $request)
    {
        Session::forget('api_user');
        Session::forget('api_token');
        Session::flush();   // optional but clean

        return redirect()->route('login');
    }




    public function index()
    {
        // Default dashboard load → Orders
        $orders = $this->fetchFromApi('orders');

        return view('home', compact('orders'));
    }

    public function fetchDashboardData(Request $request)
    {
        $type = $request->type ?? 'orders';

        return response()->json([
            'type' => $type,
            'data' => $this->fetchFromApi($type)
        ]);
    }

    private function fetchFromApi(string $type): array
    {

        try {
            switch ($type) {
                case 'drivers':
                    $url = 'http://139.59.4.76:5000/drivers';
                    break;

                case 'customers':
                    $url = 'http://139.59.4.76:5000/customers';
                    break;

                case 'outstation':
                    $url = 'http://139.59.4.76:5000/outstation';
                    break;

                default:
                    $url = 'http://139.59.4.76:5000/orders';
            }

            $response = Http::timeout(10)->get($url);

            if (!$response->successful()) {
                return [];
            }

            $json = $response->json();

            return match ($type) {
                'drivers' => $json['drivers'] ?? [],
                'customers' => $json['users'] ?? [],
                default => $json['data'] ?? (is_array($json) ? $json : []),
            };
        } catch (\Exception $e) {
            return [];
        }
    }




    public function listm()
    {
        return view('vendors');
    }
    public function list()
    {
        $response = Http::get('http://139.59.4.76:5000/api/getvendors');

        $vendors = $response->successful()
            ? $response->json('data')
            : [];

        return view('vendors', compact('vendors')); // 👈 FIXED
    }

    public function vlist()
    {
        $response = Http::get('http://139.59.4.76:5000/api/getvehicles');

        $vehicles = $response->successful()
            ? $response->json('data')
            : [];

        return view('vehicles', compact('vehicles')); // 👈 FIXED
    }
    public function olist()
    {
        $response = Http::get('http://139.59.4.76:5000/orders');


        if ($response->successful()) {
            $data = $response->json();

            // Handle both cases (with or without 'data' key)
            $orders = $data['data'] ?? $data ?? [];
        } else {
            $orders = [];
        }
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        // exit;
        return view('order', compact('orders'));
    }
    public function oedit($id)
    {
        $response = Http::get("http://139.59.4.76:5000/orders/{$id}");

        if (!$response->successful()) {
            return redirect('/orders')->with('error', 'Order not found');
        }

        // ✅ API gives flat structure
        $order = $response->json();

        $locations = Http::get('http://139.59.4.76:5000/api/states/dropdown')
            ->json('data') ?? [];

        $vendors = Http::get('http://139.59.4.76:5000/api/getvendors')
            ->json('data') ?? [];

        $vehicles = Http::get('http://139.59.4.76:5000/api/getvehicles')
            ->json('data') ?? [];

        // ✅ Find selected vehicle using vehicleId
        $selectedVehicle = collect($vehicles)
            ->firstWhere('vehicle_id', $order['vehicleId'] ?? null);

        // ✅ Extract vendor + vehicle cleanly
        $order['vendor_id'] = $selectedVehicle['vendor_id'] ?? '';
        $order['vehicle_id'] = $order['vehicleId'] ?? '';

        return view('oedit', compact('order', 'locations', 'vendors', 'vehicles'));
    }
    // public function oupdate(Request $request, $id)
    // {
    //     $response = Http::put("http://139.59.4.76:5000/order/update", [

    //         "orderId" => $id,
    //         "vehicleId" => $request->vehicle_id,

    //         "materialSelected" => $request->material_type,
    //         "materialTon" => $request->material_qty,

    //         "paymentStatus" => 1,
    //         "orderStatus" => 2,

    //         "totalPrice" => $request->price,
    //     ]);

    //     if (!$response->successful()) {
    //         return response()->json([
    //             'message' => 'Update failed',
    //             'error' => $response->body()
    //         ]);
    //     }

    //     return response()->json([
    //         'message' => 'Order updated successfully'
    //     ]);
    // }
    // public function oupdate(Request $request, $id)
    // {
    //     try {

    //         $payload = [

    //             // REQUIRED
    //             "orderId" => $id,

    //             // ORDER
    //             "typeOfOrder" => $request->typeOfOrder,

    //             // PICKUP
    //             "pickup_city" => $request->pickup_city,
    //             "pickup_address1" => $request->pickup_address,
    //             "pickup_home" => $request->pickup_home,
    //             "pickupsendername" => $request->sender_name,
    //             "pickupsenderphone" => $request->sender_phone,
    //             "pickupsenderemail" => $request->sender_email,
    //             "pickup_zip" => $request->szip_code,

    //             // DROP
    //             "dropoff_city" => $request->drop_city,
    //             "dropoff_address1" => $request->drop_address,
    //             "drop_home" => $request->drop_home,
    //             "dropreceivername" => $request->receiver_name,
    //             "dropreceiverphone" => $request->receiver_phone,
    //             "dropreceiveremail" => $request->receiver_email,
    //             "dropoff_zip" => $request->rzip_code,

    //             // MATERIAL
    //             "materialSelected" => $request->material_type,
    //             "materialTon" => $request->material_qty,

    //             // TRANSPORT
    //             "vehicleId" => $request->vehicle_id,

    //             // STATUS
    //             "paymentStatus" => 1,
    //             "orderStatus" => 2,

    //             // PRICE
    //             "totalPrice" => $request->price,
    //         ];

    //         $response = Http::put("http://139.59.4.76:5000/order/update", $payload);

    //         if (!$response->successful()) {
    //             return response()->json([
    //                 'message' => 'Update failed',
    //                 'error' => $response->json()
    //             ], 500);
    //         }

    //         return response()->json([
    //             'message' => 'Order updated successfully'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'message' => 'Something went wrong',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    public function oupdate(Request $request, $id)
    {
        try {

            /* ===============================
        1️⃣ GET EXISTING ORDER
        ===============================*/
            $orderResponse = Http::get("http://139.59.4.76:5000/orders/{$id}");

            if (!$orderResponse->successful()) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            $order = $orderResponse->json();

            $pickupLocationId = $order['pickupLocationId'] ?? null;
            $dropLocationId   = $order['dropoffLocationId'] ?? null;


            /* ===============================
        2️⃣ UPDATE PICKUP LOCATION
        ===============================*/
            if ($pickupLocationId) {

                Http::put("http://139.59.4.76:5000/locations/{$pickupLocationId}", [

                    "address_line1" => $request->pickup_address,
                    "address_line2" => $request->pickup_home,
                    "city" => $request->pickup_city,
                    "state" => $request->state,
                    "country" => "India",
                    "zip_code" => $request->szip_code,

                    "sender_name" => $request->sender_name,
                    "sender_phone" => $request->sender_phone,
                    "sender_email" => $request->sender_email

                ]);
            }


            /* ===============================
        3️⃣ UPDATE DROP LOCATION
        ===============================*/
            if ($dropLocationId) {

                Http::put("http://139.59.4.76:5000/locations/{$dropLocationId}", [

                    "address_line1" => $request->drop_address,
                    "address_line2" => $request->drop_home,
                    "city" => $request->drop_city,
                    "state" => $request->state,
                    "country" => "India",
                    "zip_code" => $request->rzip_code,

                    "receiver_name" => $request->receiver_name,
                    "receiver_phone" => $request->receiver_phone,
                    "receiver_email" => $request->receiver_email

                ]);
            }


            /* ===============================
        4️⃣ UPDATE ORDER
        ===============================*/
            $payload = [

                "orderId" => $id,
                "vehicleId" => $request->vehicle_id,

                "materialSelected" => $request->material_type,
                "materialTon" => $request->material_qty,

                "orderStatus" => 2,
                "paymentStatus" => 1,

                "totalPrice" => $request->price
            ];

            $response = Http::put("http://139.59.4.76:5000/order/update", $payload);

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Order update failed',
                    'error' => $response->body()
                ], 500);
            }

            return response()->json([
                'message' => 'Order + Locations updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function odupdate(Request $request, $id)
    {
        $response = Http::put("http://139.59.4.76:5000/order/update/{$id}", [
            "pickup_city" => $request->pickup_city,
            "pickup_address" => $request->pickup_address,
            "drop_city" => $request->drop_city,
            "drop_address" => $request->drop_address,
            "vendor_id" => $request->vendor_id,
            "vehicle_id" => $request->vehicle_id,
            "price" => $request->price,
            // add remaining fields if needed
        ]);

        if ($response->successful()) {
            return redirect('/orders')->with('success', 'Order updated successfully');
        }

        return back()->with('error', 'Update failed');
    }
    public function viewOrder($id)
    {
        $response = Http::get("http://139.59.4.76:5000/orders");

        if ($response->successful()) {
            $data = $response->json();
            $orders = $data['data'] ?? $data ?? [];

            $order = collect($orders)->firstWhere('id', $id);
        } else {
            $order = null;
        }

        return view('order-view', compact('order'));
    }



    public function createPayment(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $razorpayOrder = $api->order->create([
            'receipt' => 'ORD_' . $request->order_id,
            'amount' => $request->amount * 100,
            'currency' => 'INR'
        ]);
        // dd($razorpayOrder);
        return response()->json($razorpayOrder);
    }
    public function paymentSuccess(Request $request)
    {
        $paymentId = $request->payment_id;
        $orderId = $request->order_id;

        // save in DB
        DB::table('payments')->insert([
            'order_id' => $orderId,
            'payment_id' => $paymentId,
            'status' => 'Paid',
            'created_at' => now()
        ]);

        return redirect('/orders')->with('success', 'Payment successful');
    }
    public function verify(Request $request)
    {
        try {
            $payload = [
                "orderId" => $request->input('orderId'),
                "razorpay_order_id" => $request->input('razorpay_order_id'),
                "razorpay_payment_id" => $request->input('razorpay_payment_id'),
                "razorpay_signature" => $request->input('razorpay_signature'),
            ];

            Log::info("Verify Payload", $payload);

            $response = Http::post(
                'http://139.59.4.76:5000/api/payment/verify',
                $payload
            );

            Log::info("Verify Response", $response->json());

            return response()->json($response->json());
        } catch (\Exception $e) {
            Log::error("Verify Error: " . $e->getMessage());

            return response()->json([
                "status" => "error",
                "message" => $e->getMessage()
            ], 500);
        }
    }
    // public function plist(Request $request)
    // {
    //     $response = Http::withoutVerifying()
    //         ->get('http://139.59.4.76:5000/location_pricing');

    //     if ($response->successful()) {
    //         $data = $response->json();
    //         $pricings = $data['data'] ?? $data ?? [];
    //     } else {
    //         $pricings = [];
    //     }

    //     // ✅ Convert array to collection
    //     $collection = collect($pricings);

    //     // ✅ Pagination setup
    //     $perPage = 10; // records per page
    //     $currentPage = Paginator::resolveCurrentPage() ?: 1;

    //     $currentItems = $collection->slice(
    //         ($currentPage - 1) * $perPage,
    //         $perPage
    //     )->values();

    //     $paginatedPricings = new LengthAwarePaginator(
    //         $currentItems,
    //         $collection->count(),
    //         $perPage,
    //         $currentPage,
    //         [
    //             'path' => $request->url(),
    //             'query' => $request->query()
    //         ]
    //     );

    //     return view('pricing_list', [
    //         'pricings' => $paginatedPricings
    //     ]);
    // }
    public function plist()
    {
        $response = Http::withoutVerifying()
            ->get('http://139.59.4.76:5000/location_pricing');

        if ($response->successful()) {
            $data = $response->json();
            $pricings = $data['data'] ?? $data ?? [];
        } else {
            $pricings = [];
        }

        // ❌ NO pagination
        return view('pricing_list', [
            'pricings' => $pricings
        ]);
    }
    public function bedit($origin, $destination, $vendor_id)
    {
        $response = Http::withoutVerifying()
            ->get('http://139.59.4.76:5000/location_pricing');

        $pricings = $response->json()['data'] ?? [];

        $pricing = collect($pricings)->first(function ($item) use ($origin, $destination, $vendor_id) {
            return $item['origin'] == $origin &&
                $item['destination'] == $destination &&
                $item['vendor_id'] == $vendor_id;
        });

        if (!$pricing) {
            return redirect('/pricing-list')->with('error', 'Pricing not found');
        }

        // ✅ FIXED (important)
        $locations = Http::get('http://139.59.4.76:5000/locations')->json()['data'] ?? [];
        $vendors   = Http::get('http://139.59.4.76:5000/vendors')->json()['data'] ?? [];
        $vehicles  = Http::get('http://139.59.4.76:5000/vehicles')->json()['data'] ?? [];

        return view('pricing_edit', compact('pricing', 'locations', 'vendors', 'vehicles'));
    }
    public function bupdate(Request $request)
    {
        $validated = $request->validate([
            'vendor_id'    => 'required',
            'vehicle_id'   => 'required',
            'origin'       => 'required',
            'destination'  => 'required',
            'price'        => 'required|numeric'
        ]);

        try {

            // 🔥 get extra data from APIs (needed for PUT body)
            $vendors  = Http::get('http://139.59.4.76:5000/vendors')->json();
            $vehicles = Http::get('http://139.59.4.76:5000/vehicles')->json();
            $locations = Http::get('http://139.59.4.76:5000/locations')->json();

            // vendor name
            $vendor = collect($vendors)->firstWhere('vendor_id', $request->vendor_id);

            // vehicle details
            $vehicle = collect($vehicles)->firstWhere('vehicle_id', $request->vehicle_id);

            // origin & destination names
            $originLoc = collect($locations)->firstWhere('id', $request->origin);
            $destLoc   = collect($locations)->firstWhere('id', $request->destination);

            // 🔥 FINAL PAYLOAD (VERY IMPORTANT)
            $payload = [
                "vendor_id"    => $request->vendor_id,
                "vehicle_type" => $vehicle['vehicle_type'] ?? '',
                "origin"       => $originLoc['city_name'] ?? '',
                "destination"  => $destLoc['city_name'] ?? '',
                "vendor_name"  => $vendor['vendor_name'] ?? '',
                "vehicle_name" => $vehicle['vehicle_name'] ?? '',
                "price"        => (float)$request->price
            ];

            $response = Http::withoutVerifying()
                ->put('http://139.59.4.76:5000/location_pricing', $payload);

            if ($response->successful()) {
                return redirect('/pricing-list')->with('success', 'Updated Successfully');
            }

            return back()->with('error', $response->body());
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function create()
    {
        return view('create');
    }
    public function ucreate()
    {
        return view('ucreate');
    }
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'vendor_name' => 'required|string',
    //         'contact_person_name' => 'required|string',
    //         'contact_phone' => 'required|string',
    //         'email' => 'nullable|email',
    //         'gst_number' => 'nullable|string',
    //         'registered_address' => 'nullable|string',
    //         'account_number' => 'nullable|string',
    //         'account_holder_name' => 'nullable|string',
    //         'ifsc_code' => 'nullable|string',
    //         'bank_name' => 'nullable|string',
    //         'branch_name' => 'nullable|string',
    //         'is_user' => 'required|in:0,1'
    //     ]);


    //     $response = Http::post(
    //         'http://139.59.4.76:5000/api/vendor',
    //         $validated
    //     );

    //     return response()->json(
    //         $response->json(),
    //         $response->status()
    //     );
    // }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_name' => 'required|string',
            'contact_person_name' => 'required|string',
            'contact_phone' => 'required|string',
            'email' => 'required|email', // 🔴 make email required if user is created
            'gst_number' => 'nullable|string',
            'registered_address' => 'nullable|string',
            'account_number' => 'nullable|string',
            'account_holder_name' => 'nullable|string',
            'ifsc_code' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'branch_name' => 'nullable|string',
            'is_user' => 'required|in:0,1'
        ]);

        // ✅ STEP 1: Create Vendor
        $vendorResponse = Http::post(
            'http://139.59.4.76:5000/api/vendor',
            $validated
        );

        $vendorData = $vendorResponse->json();

        // ❌ If vendor failed → stop here
        if (!$vendorResponse->successful()) {
            return response()->json($vendorData, $vendorResponse->status());
        }

        // ✅ STEP 2: If is_user = 1 → Create User
        if ((int)$validated['is_user'] === 1) {

            // 🔴 DEBUG (important)
            \Log::info('Creating user for vendor', $validated);

            $defaultPassword = 'default@123';

            $userPayload = [
                "name" => $validated['contact_person_name'],
                "email" => $validated['email'],
                "password" => $defaultPassword,
                "role" => 2,
                "role_name" => "Vendor",
                "status" => 1
            ];

            $userResponse = Http::post(
                'http://139.59.4.76:5000/api/users/insert',
                $userPayload
            );

            // 🔴 DEBUG response
            \Log::info('User API response', [
                'status' => $userResponse->status(),
                'body' => $userResponse->json()
            ]);

            // ❌ If user creation fails
            if (!$userResponse->successful()) {
                return response()->json([
                    "status" => false,
                    "message" => "Vendor created, but user creation failed",
                    "vendor" => $vendorData,
                    "user_error" => $userResponse->json()
                ], 500);
            }

            return response()->json([
                "status" => true,
                "message" => "Vendor and user created successfully",
                "data" => [
                    "vendor_id" => $vendorData['data']['vendor_id'] ?? null,
                    "is_user" => 1,
                    "user" => [
                        "email" => $validated['email'],
                        "default_password" => $defaultPassword
                    ]
                ]
            ]);
        }

        // ✅ STEP 3: Only Vendor
        return response()->json([
            "status" => true,
            "message" => "Vendor created successfully",
            "data" => [
                "vendor_id" => $vendorData['data']['vendor_id'] ?? null,
                "is_user" => 0
            ]
        ]);
    }
    public function vlikst()
    {
        return view('vehicles');
    }
    public function vcreate()
    {

        $response = Http::get('http://139.59.4.76:5000/api/getvendors');

        $vendors = $response->successful()
            ? $response->json('data')
            : [];

        return view('vcreate', compact('vendors'));
        // return view('vcreate');
    }

    public function vstore(Request $request)
    {
        // echo "<pre>";
        // print_r($request);
        // exit;
        $request->validate([
            'vendor_id' => 'required|string',
            'vehicle_number' => 'required|string',
            'vehicle_type' => 'required|string',
            'tracking_link' => 'nullable|string',

            // we receive files in UI, but API expects paths
            'rc_document' => 'nullable|file',
            'insurance_document' => 'nullable|file',
            'fitness_document' => 'nullable|file',
        ]);

        $data = [
            'vendor_id'      => $request->vendor_id,
            'vehicle_number' => $request->vehicle_number,
            'vehicle_type'   => $request->vehicle_type,
        ];

        if ($request->filled('tracking_link')) {
            $data['tracking_link'] = $request->tracking_link;
        }

        // store files locally and send only path to API
        if ($request->hasFile('rc_document')) {
            $path = $request->file('rc_document')->store('uploads/vehicles/rc', 'public');
            $data['rc_document'] = '/storage/' . $path;
        }

        if ($request->hasFile('insurance_document')) {
            $path = $request->file('insurance_document')->store('uploads/vehicles/insurance', 'public');
            $data['insurance_document'] = '/storage/' . $path;
        }

        if ($request->hasFile('fitness_document')) {
            $path = $request->file('fitness_document')->store('uploads/vehicles/fitness', 'public');
            $data['fitness_document'] = '/storage/' . $path;
        }
        // echo "<pre>";
        // print_r($data);
        // exit;
        $response = Http::post(
            'http://139.59.4.76:5000/api/vendor/vehicle',
            $data
        );

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Vehicle API failed',
                'status'  => $response->status(),
                'body'    => $response->body(),
            ], 200);
        }

        return response()->json($response->json(), 200);
    }

    public function edit($id)
    {
        $response = Http::get('http://139.59.4.76:5000/api/getvendors');

        if (!$response->successful()) {
            return redirect('/vendors')->with('error', 'API error');
        }

        $vendor = collect($response->json('data'))
            ->firstWhere('vendor_id', $id);
        // echo print_r($vendor);
        // exit;
        if (!$vendor) {
            return redirect('/vendors')->with('error', 'Vendor not found');
        }

        return view('edit', compact('vendor'));
    }

    public function vedit($id)
    {
        $response = Http::get('http://139.59.4.76:5000/api/getvehicles');

        if (!$response->successful()) {
            return redirect('/vehicles')->with('error', 'API error');
        }

        $vehicles = collect($response->json('data'))
            ->firstWhere('vehicle_id', $id);
        // echo print_r($vendor);
        // exit;
        if (!$vehicles) {
            return redirect('/vehicles')->with('error', 'Vendor not found');
        }

        return view('vedit', compact('vehicles'));
    }

    public function vupdate(Request $request, $id)
    {
        $validated = $request->validate([
            "vehicle_id"        => "required|integer",
            "vehicle_code"      => "required|string",

            'vehicle_number' => 'required|string',
            'vehicle_type'   => 'required|string',
            'tracking_link'  => 'nullable|string',

            'rc_document'         => 'nullable|file',
            'insurance_document' => 'nullable|file',
            'fitness_document'   => 'nullable|file',

            'vehicle_status' => 'nullable|string',
        ]);

        $http = Http::timeout(30);

        foreach (['rc_document', 'insurance_document', 'fitness_document'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);

                $http = $http->attach(
                    $fileField,
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }
        }

        $payload = collect($validated)->except([
            'rc_document',
            'insurance_document',
            'fitness_document',
            'vehicle_id',      // ❗ not required by API
            'vehicle_code',    // ❗ goes in URL
        ])->toArray();


        $vehicleCode = $validated['vehicle_code'];

        $response = $http->put(
            "http://139.59.4.76:5000/api/vendor/vehicle/{$vehicleCode}",
            $payload
        );

        if (!$response->successful()) {
            return response()->json([
                'message' => $response->json('message') ?? $response->body()
            ], $response->status());
        }

        return response()->json([
            'message' => $response->json('message') ?? 'Vehicle updated successfully'
        ]);
    }



    // public function update(Request $request, $id)
    // {
    //     $validated = $request->validate([
    //         'vendor_name' => 'required|string',
    //         'contact_person_name' => 'required|string',
    //         'contact_phone' => 'required|string',
    //         'email' => 'nullable|email',
    //         'gst_number' => 'nullable|string',
    //         'registered_address' => 'nullable|string',
    //         'account_number' => 'nullable|string',
    //         'account_holder_name' => 'nullable|string',
    //         'ifsc_code' => 'nullable|string',
    //         'bank_name' => 'nullable|string',
    //         'branch_name' => 'nullable|string',
    //     ]);

    //     $response = Http::put(
    //         "http://139.59.4.76:5000/api/vendor/{$id}",
    //         $validated
    //     );

    //     if (! $response->successful()) {

    //         $apiMessage = $response->json('message')
    //             ?? $response->json('error')
    //             ?? $response->body()
    //             ?? 'Vendor update failed';

    //         return response()->json([
    //             'message' => $apiMessage
    //         ], $response->status());
    //     }

    //     return response()->json([
    //         'message' => $response->json('message') ?? 'Vendor updated successfully'
    //     ]);
    // }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'vendor_name' => 'required|string',
            'contact_person_name' => 'required|string',
            'contact_phone' => 'required|string',
            'email' => 'required|email', // 🔴 required if user needed
            'gst_number' => 'nullable|string',
            'registered_address' => 'nullable|string',
            'account_number' => 'nullable|string',
            'account_holder_name' => 'nullable|string',
            'ifsc_code' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'branch_name' => 'nullable|string',
            'is_user' => 'required|in:0,1' // ✅ IMPORTANT
        ]);

        // ✅ 1. Update Vendor
        $response = Http::put(
            "http://139.59.4.76:5000/api/vendor/{$id}",
            $validated
        );

        if (! $response->successful()) {

            $apiMessage = $response->json('message')
                ?? $response->json('error')
                ?? $response->body()
                ?? 'Vendor update failed';

            return response()->json([
                'message' => $apiMessage
            ], $response->status());
        }

        // ✅ 2. If is_user = 1 → Create / Update User
        if ((int)$validated['is_user'] === 1) {

            $defaultPassword = 'default@123';

            $userPayload = [
                "name" => $validated['contact_person_name'],
                "email" => $validated['email'],
                "password" => $defaultPassword,
                "role" => 2,
                "role_name" => "Vendor",
                "status" => 1
            ];

            // 🔥 Try create user
            $userResponse = Http::post(
                'http://139.59.4.76:5000/api/users/insert',
                $userPayload
            );

            // ❌ If failed (like duplicate email), try update
            if (! $userResponse->successful()) {

                \Log::info('User create failed, trying update', [
                    'response' => $userResponse->json()
                ]);

                $userResponse = Http::put(
                    'http://139.59.4.76:5000/api/users/update',
                    $userPayload
                );
            }

            return response()->json([
                'message' => 'Vendor and user updated successfully',
                'is_user' => 1
            ]);
        }

        // ✅ 3. Only Vendor
        return response()->json([
            'message' => 'Vendor updated successfully',
            'is_user' => 0
        ]);
    }

    public function vdelete($id)
    {
        $response = Http::delete("http://139.59.4.76:5000/api/vehicle/$id");
        // print_r($response);
        // exit;
        if (!$response->successful()) {

            $apiMessage = $response->json('message')
                ?? $response->json('error')
                ?? 'Failed to delete vehicle';
            print_r($apiMessage);
            exit;
            return redirect()
                ->route('vehicle')
                ->with('error', $apiMessage);
        }

        return redirect()
            ->route('Vehicle')
            ->with('success', 'Vehicle deleted successfully');

        // return redirect('/vehicle')->with('success', 'Vehicle deleted');
    }


    public function deleteVehicle($code)
    {
        $response = Http::delete("http://139.59.4.76:5000/api/vehicle/$code");

        if (!$response->successful()) {

            $apiMessage = $response->json('message')
                ?? $response->json('error')
                ?? 'Failed to delete vehicle';

            return redirect()
                ->route('vehicle')
                ->with('error', $apiMessage);
        }

        return redirect()
            ->route('vehicle')
            ->with('success', 'Vehicle deleted successfully');
    }


    ///user//
    public function ulist()
    {
        $response = Http::get('http://139.59.4.76:5000/api/getusers');

        $users = $response->successful()
            ? $response->json('data')
            : [];

        return view('users', compact('users')); // 
    }


    public function ustore(Request $request)
    {
        $validated = $request->validate([

            "name" => 'required|string',
            "email" => 'nullable|email',
            "password" => "nullable|string",
            "role" => 'nullable|int',
            "role_name" => "nullable|string",
            "status" => 'nullable|int',
        ]);

        $response = Http::post(
            'http://139.59.4.76:5000/api/users/insert',
            $validated
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }

    public function uedit($id)
    {
        $response = Http::get('http://139.59.4.76:5000/api/getusers');

        if (!$response->successful()) {
            return redirect('/users')->with('error', 'API error');
        }

        $users = collect($response->json('data'))
            ->firstWhere('id', $id);
        // echo print_r($vendor);
        // exit;
        if (!$users) {
            return redirect('/users')->with('error', 'Vendor not found');
        }

        return view('uedit', compact('users'));
    }


    public function uupdate(Request $request)
    {
        $validated = $request->validate([
            "id"        => "required|integer",
            "name"      => "required|string",
            "email"     => "required|email",
            "password"  => "nullable|string|min:6",
            "role"      => "required|integer",
            "role_name" => "required|string",
            "status"    => "required|integer",
        ]);


        if (!$request->filled('password')) {
            unset($validated['password']);
        }

        $response = Http::put(
            "http://139.59.4.76:5000/api/users/update",
            $validated
        );

        if (!$response->successful()) {
            return response()->json([
                'message' => $response->json('message')
                    ?? $response->json('error')
                    ?? 'User update failed'
            ], $response->status());
        }

        return response()->json([
            'message' => $response->json('message') ?? 'User updated successfully'
        ]);
    }

    public function bcreate()
    {
        // Locations API
        $locationResponse = Http::get('http://139.59.4.76:5000/api/states/dropdown');

        $locations = $locationResponse->successful()
            ? $locationResponse->json('data')
            : [];

        // Vendors API
        $vendorResponse = Http::get('http://139.59.4.76:5000/api/getvendors');

        $vendors = $vendorResponse->successful()
            ? $vendorResponse->json('data')
            : [];

        // Vehicles API
        $vehicleResponse = Http::get('http://139.59.4.76:5000/api/getvehicles');

        $vehicles = $vehicleResponse->successful()
            ? $vehicleResponse->json('data')
            : [];

        return view('Booking', compact('locations', 'vendors', 'vehicles'));
    }
    public function ocreate()
    {
        /* ---------- LOCATIONS ---------- */

        $locationResponse = Http::get('http://139.59.4.76:5000/api/states/dropdown');

        $locations = $locationResponse->successful()
            ? $locationResponse->json('data')
            : [];


        /* ---------- VENDORS ---------- */

        $vendorResponse = Http::get('http://139.59.4.76:5000/api/getvendors');

        $vendors = $vendorResponse->successful()
            ? $vendorResponse->json('data')
            : [];


        /* ---------- VEHICLES ---------- */

        $vehicleResponse = Http::get('http://139.59.4.76:5000/api/getvehicles');

        $vehicles = $vehicleResponse->successful()
            ? $vehicleResponse->json('data')
            : [];

        return view('orders', compact('locations', 'vendors', 'vehicles'));
    }


    public function pedit($id)
    {
        try {
            // ✅ Dropdown APIs
            $locations = Http::get('http://139.59.4.76:5000/api/states/dropdown')
                ->json('data') ?? [];

            $vendors = Http::get('http://139.59.4.76:5000/api/getvendors')
                ->json('data') ?? [];

            $vehicles = Http::get('http://139.59.4.76:5000/api/getvehicles')
                ->json('data') ?? [];

            // ✅ Pricing API response
            $response = Http::get('http://139.59.4.76:5000/location_pricing')
                ->json();

            // ✅ Handle both direct array and data wrapper
            $pricingList = isset($response['data']) ? $response['data'] : $response;

            // ✅ Debug full list once
            // dd($pricingList);

            // ✅ Find selected pricing by ID
            $pricing = collect($pricingList)->first(function ($item) use ($id) {
                return (int)$item['id'] === (int)$id;
            });

            if (!$pricing) {
                return redirect()->route('pricing.list')
                    ->with('error', 'Pricing not found for ID: ' . $id);
            }

            // ✅ Find vehicle_id using vendor + type
            $selectedVehicle = collect($vehicles)->first(function ($v) use ($pricing) {
                return $v['vendor_id'] == $pricing['vendor_id']
                    && $v['vehicle_type'] == $pricing['vehicle_type'];
            });

            $pricing['vehicle_id'] = $selectedVehicle['vehicle_id'] ?? '';
            // dd($selectedVehicle);

            return view('pricing_edit', compact(
                'pricing',
                'locations',
                'vendors',
                'vehicles'
            ));
        } catch (\Exception $e) {
            return redirect()->route('pricing.list')
                ->with('error', $e->getMessage());
        }
    }

    public function pupdate(Request $request, $id)
    {
        $validated = $request->validate([
            'origin_id'      => 'required',
            'destination_id' => 'required',
            'vendor_id'      => 'required',
            'vehicle_id'     => 'required',
            'price'          => 'required|numeric'
        ]);

        try {
            $locations = Http::get('http://139.59.4.76:5000/api/states/dropdown')
                ->json('data') ?? [];

            $vendors = Http::get('http://139.59.4.76:5000/api/getvendors')
                ->json('data') ?? [];

            $vehicles = Http::get('http://139.59.4.76:5000/api/getvehicles')
                ->json('data') ?? [];

            $origin = collect($locations)->firstWhere('id', $validated['origin_id']);
            $destination = collect($locations)->firstWhere('id', $validated['destination_id']);
            $vendor = collect($vendors)->firstWhere('vendor_id', $validated['vendor_id']);
            $vehicle = collect($vehicles)->firstWhere('vehicle_id', $validated['vehicle_id']);

            if (!$origin || !$destination || !$vendor || !$vehicle) {
                return response()->json([
                    'message' => 'Mapping failed',
                    'debug'   => compact('origin', 'destination', 'vendor', 'vehicle')
                ], 422);
            }

            $payload = [
                "vendor_id"    => (string) $vendor['vendor_id'],
                "vendor_name"  => trim($vendor['vendor_name']),
                "vehicle_type" => trim($vehicle['vehicle_type']),
                "vehicle_name" => trim($vehicle['vehicle_number'] ?? ''),
                "origin"       => trim($origin['city_name']),
                "destination"  => trim($destination['city_name']),
                "price"        => (float) $validated['price']
            ];

            // ✅ TRY PATCH WITH ID IN URL
            $response = Http::asJson()
                ->acceptJson()
                ->patch("http://139.59.4.76:5000/location_pricing/{$id}", $payload);

            // ✅ FALLBACK 1 → PUT
            if ($response->status() == 405 || $response->status() == 404) {
                $response = Http::asJson()
                    ->acceptJson()
                    ->put("http://139.59.4.76:5000/location_pricing/{$id}", $payload);
            }

            // ✅ FALLBACK 2 → PATCH WITH QUERY PARAM
            if ($response->status() == 405 || $response->status() == 404) {
                $response = Http::asJson()
                    ->acceptJson()
                    ->patch("http://139.59.4.76:5000/location_pricing?id={$id}", $payload);
            }

            // ✅ FALLBACK 3 → PUT WITH QUERY PARAM
            if ($response->status() == 405 || $response->status() == 404) {
                $response = Http::asJson()
                    ->acceptJson()
                    ->put("http://139.59.4.76:5000/location_pricing?id={$id}", $payload);
            }

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'update failed',
                    'status'  => $response->status(),
                    'body'    => $response->body(),
                    'payload' => $payload,
                    'url_try' => "location_pricing/{$id}"
                ], $response->status());
            }

            return response()->json([
                'message' => 'Updated successfully',
                'data'    => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Server error',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function pdelete(Request $request)
    {
        $validated = $request->validate([
            'vendor_id'    => 'required',
            'vehicle_type' => 'required',
            'origin'       => 'required',
            'destination'  => 'required',
        ]);

        try {
            $payload = [
                "vendor_id"    => $validated['vendor_id'],
                "vehicle_type" => $validated['vehicle_type'],
                "origin"       => $validated['origin'],
                "destination"  => $validated['destination'],
            ];

            $response = Http::asJson()
                ->acceptJson()
                ->delete('http://139.59.4.76:5000/location_pricing', $payload);

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Delete failed',
                    'status'  => $response->status(),
                    'body'    => $response->body(),
                    'payload' => $payload
                ], $response->status());
            }

            return response()->json([
                'message' => 'Pricing deleted successfully',
                'data'    => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Server error',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function ostore(Request $request)
    {

        /* ===============================
       1️⃣ SAVE PICKUP LOCATION
    ===============================*/

        $pickupResponse = Http::post('http://139.59.4.76:5000/locations', [
            "typeOfOrder" => $request->typeOfOrder,
            "user_id" => $request->sender_phone,
            "address_line1" => $request->pickup_address,
            "address_line2" => $request->pickup_home,
            "city" => $request->pickup_city,
            "state" => $request->state,
            "country" => "India",
            "zip_code" => $request->szip_code,
            "latitude" => $request->latitude,
            "longitude" => $request->longitude,

            "location_type" => "pickup",
            "location_name" => "Pickup Location",

            "sender_name" => $request->sender_name,
            "sender_phone" => $request->sender_phone,
            "sender_email" => $request->sender_email,

            "receiver_name" => null,
            "receiver_phone" => null,
            "receiver_email" => null

        ]);

        if (!$pickupResponse->successful()) {
            return response()->json([
                'message' => 'Pickup location failed',
                'error' => $pickupResponse->body()
            ]);
        }

        $pickupLocationId = $pickupResponse->json('location_id');
        // dd($pickupResponse->json());

        /* ===============================
       2️⃣ SAVE DROP LOCATION
    ===============================*/

        $dropResponse = Http::post('http://139.59.4.76:5000/locations', [

            "user_id" => $request->sender_phone,
            "address_line1" => $request->drop_address,
            "address_line2" => $request->drop_home,
            "city" => $request->drop_city,
            "state" => $request->state,
            "country" => "India",
            "zip_code" => $request->rzip_code,
            "latitude" => $request->latitude,
            "longitude" => $request->longitude,

            "location_type" => "drop",
            "location_name" => "Drop Location",

            // "sender_name" => null,
            // "sender_phone" => null,
            // "sender_email" => null,

            "receiver_name" => $request->receiver_name,
            "receiver_phone" => $request->receiver_phone,
            "receiver_email" => $request->receiver_email

        ]);

        if (!$dropResponse->successful()) {
            return response()->json([
                'message' => 'Drop location failed',
                'error' => $dropResponse->body()
            ]);
        }

        $dropLocationId = $dropResponse->json('location_id');
        // dd($dropResponse->json());

        /* ===============================
       3️⃣ CREATE ORDER
    ===============================*/

        $orderResponse = Http::post('http://139.59.4.76:5000/order', [

            "userId" => $request->sender_phone,
            "pickupLocationId" => $pickupLocationId,
            "dropoffLocationId" => $dropLocationId,
            "vehicleId" => $request->vehicle_id,

            "materialSelected" => $request->material_type,
            "materialTon" => $request->material_qty,

            "paymentStatus" => 0,

            "pickupScheduledAt" => now()->toISOString(),
            "deliveryEstimatedAt" => now()->addHours(4)->toISOString(),
            "actualDeliveryAt" => null,

            "totalPrice" => $request->price,
            "distanceKm" => 10,

            "specialInstructions" => "Order created from admin panel",

            "typeOfOrder" => "LOCAL",
            "outstationType" => null

        ]);
        // dd($orderResponse->json());
        if (!$orderResponse->successful()) {
            return response()->json([
                'message' => 'Order creation failed',
                'error' => $orderResponse->body()
            ]);
        }

        return response()->json([
            'message' => 'Booking Created Successfully',
            'order' => $orderResponse->json()
        ]);
    }
    public function getPrice(Request $request)
    {
        $response = Http::post('http://139.59.4.76:5000/location_pricing/price', [
            'origin' => $request->origin,
            'destination' => $request->destination,
            'vendor_id' => $request->vendor_id,
            'vehicle_type' => $request->vehicle_type,
        ]);

        return response()->json($response->json());
    }
    public function bstore(Request $request)
    {
        $validated = $request->validate([
            'origin_id'      => 'required',
            'destination_id' => 'required',
            'vendor_id'      => 'required',
            'vehicle_id'     => 'required',
            'price'          => 'required|numeric'
        ]);

        try {

            // Fetch APIs
            $locations = Http::get('http://139.59.4.76:5000/api/states/dropdown')->json('data') ?? [];
            $vendors   = Http::get('http://139.59.4.76:5000/api/getvendors')->json('data') ?? [];
            $vehicles  = Http::get('http://139.59.4.76:5000/api/getvehicles')->json('data') ?? [];

            // Find selected data
            $origin = collect($locations)->firstWhere('id', $validated['origin_id']);
            $destination = collect($locations)->firstWhere('id', $validated['destination_id']);
            $vendor = collect($vendors)->firstWhere('vendor_id', $validated['vendor_id']);
            $vehicle = collect($vehicles)->firstWhere('vehicle_id', $validated['vehicle_id']);

            if (!$vehicle) {
                return response()->json([
                    'message' => 'Invalid vehicle selected',
                    'vehicle_id' => $validated['vehicle_id']
                ], 422);
            }

            // ❌ Mapping check
            if (!$origin || !$destination || !$vendor || !$vehicle) {
                return response()->json([
                    'message' => 'Mapping failed',
                    'debug' => compact('origin', 'destination', 'vendor', 'vehicle')
                ], 422);
            }

            // ✅ CORRECT PAYLOAD
            $payload = [
                "vendor_id"    => (string)$vendor['vendor_id'],
                "vendor_name"  => trim($vendor['vendor_name']),
                "vehicle_type" => trim($vehicle['vehicle_type']),
                "vehicle_name" => trim($vehicle['vehicle_number'] ?? $vehicle['vehicle_name'] ?? ''),
                "origin"       => trim($origin['city_name']),
                "destination"  => trim($destination['city_name']),
                "price"        => (int)$validated['price']
            ];

            // ❌ Check empty values
            foreach ($payload as $key => $value) {
                if (empty($value)) {
                    return response()->json([
                        'message' => "$key is empty",
                        'payload' => $payload
                    ], 422);
                }
            }

            // ✅ API CALL (JSON)
            $response = Http::asJson()->acceptJson()->post(
                'http://139.59.4.76:5000/location_pricing',
                $payload
            );

            // ❌ API failure
            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Pricing already exists for this vendor, vehicle, route',
                    'status'  => $response->status(),
                    'body'    => $response->body()
                ], $response->status());
            }

            return response()->json([
                'message' => 'Booking created successfully',
                'data'    => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Server error',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
