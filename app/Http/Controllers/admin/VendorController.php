<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\RoleUser;
use App\Models\User;
use App\Models\Log;
use App\Models\Setting;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

    public function vendor()
    {
        $vendors = Vendor::all();
        return view('admin.vendor.vendor', compact('vendors'));
    }


    public function getVendors(Request $request)
    {
        $vendors = Vendor::select(['id', 'company_name', 'contact_person_name', 'address', 'phone_no', 'city'])->get();
        return response()->json(['data' => $vendors]);
    }

    public function deleteVendor($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->delete();

        return response()->json(['success' => true, 'message' => 'Vendor deleted successfully.']);
    }


    public function create()
    {
        return view('admin.vendor.add_vendor');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person_name' => 'required|string|max:255',
            'phone_no' => 'required|string|max:15',
            'mobile_no' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'payment_terms' => 'nullable|string|max:255',
            'gst_no' => 'nullable|string|max:20',
            'pan_no' => 'nullable|string|max:20',
            'add_fleet' => 'nullable|boolean',
            'fleet_size' => 'nullable|numeric',
            'fleet_capacity' => 'nullable|numeric',
            'quantity' => 'nullable|numeric',
            'supplier' => 'nullable|string|max:100',
            'vehicle_type' => 'nullable|string|max:100',
            'tds_applicable' => 'nullable|numeric|min:0',
        ]);

        Vendor::create([
            'company_name' => $validated['company_name'],
            'contact_person_name' => $validated['contact_person_name'],
            'phone_no' => $validated['phone_no'],
            'mobile_no' => $validated['mobile_no'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'payment_terms' => $validated['payment_terms'] ?? null,
            'gst_no' => $validated['gst_no'] ?? null,
            'pan_no' => $validated['pan_no'] ?? null,
            'add_fleet' => $validated['add_fleet'] ?? 0,
            'fleet_size' => $validated['fleet_size'] ?? null,
            'fleet_capacity' => $validated['fleet_capacity'] ?? null,
            'quantity' => $validated['quantity'] ?? null,
            'supplier' => $validated['supplier'] ?? null,
            'vehicle_type' => $validated['vehicle_type'] ?? null,
            'tds_applicable' => $validated['tds_applicable'] ?? null,
        ]);

        return redirect()->route('vendor')->with('success', 'Vendor added successfully!');
    }






    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendor.edit_vendor', compact('vendor'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'company_name'         => 'required|string|max:255',
            'contact_person_name'  => 'required|string|max:255',
            'phone_no'             => 'required|string|max:15',
            'mobile_no'            => 'nullable|string|max:15',
            'email'                => 'nullable|email|max:255',
            'address'              => 'nullable|string|max:500',
            'state'                => 'nullable|string|max:100',
            'city'                 => 'nullable|string|max:100',
            'pincode'              => 'nullable|string|max:10',
            'payment_terms'        => 'nullable|string|max:50',
            'gst_no'               => 'nullable|string|max:20',
            'add_fleet'            => 'nullable|in:0,1',
            'fleet_size'           => 'nullable|numeric',
            'fleet_capacity'       => 'nullable|numeric',
            'quantity'             => 'nullable|integer',
            'supplier'             => 'nullable|string|max:255',
            'vehicle_type'         => 'nullable|string|max:255',
            'pan_no'               => 'nullable|string|max:20',
            'tds_applicable'       => 'nullable|numeric',
        ]);

        // Find vendor record
        $vendor = Vendor::findOrFail($id);

        // Update vendor details
        $vendor->update([
            'company_name'        => $request->company_name,
            'contact_person_name' => $request->contact_person_name,
            'phone_no'            => $request->phone_no,
            'mobile_no'           => $request->mobile_no,
            'email'               => $request->email,
            'address'             => $request->address,
            'state'               => $request->state,
            'city'                => $request->city,
            'pincode'             => $request->pincode,
            'payment_terms'       => $request->payment_terms,
            'gst_no'              => $request->gst_no,
            'add_fleet'           => $request->add_fleet ?? 0,
            'fleet_size'          => $request->fleet_size,
            'fleet_capacity'      => $request->fleet_capacity,
            'quantity'            => $request->quantity,
            'supplier'            => $request->supplier,
            'vehicle_type'        => $request->vehicle_type,
            'pan_no'              => $request->pan_no,
            'tds_applicable'      => $request->tds_applicable,
        ]);

        return redirect()->route('vendor')->with('success', 'Vendor updated successfully!');
    }

}
