<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;


class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();
        return view('admin.driver.driver', compact('drivers'));
    }


    public function getDrivers(Request $request)
    {
        $drivers = Driver::select(['id', 'driver_name', 'phone_no', 'dl_expiry', 'aadhar_no'])->get();
        return response()->json(['data' => $drivers]);
    }

    public function deleteDriver($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        return response()->json(['success' => true, 'message' => 'Driver deleted successfully.']);
    }








    public function create()
    {
        return view('admin.driver.add_driver');
    }




    public function store(Request $request)
    {
        // Validate form input
        $request->validate([
            'driver_name' => 'required|string|max:255',
            'phone_no' => 'required|string|max:15',
            'mobile_no' => 'nullable|string|max:15',
            // 'dl_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'dl_expiry' => 'required|date',
            'aadhar_no' => 'required|string|max:20',
            // 'aadhar_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'salary' => 'required|numeric',
            'bank_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_holder_name' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'driver_type' => 'nullable|in:Hired,Own',
            'reference_person_name' => 'required|string|max:255',
            'reference_person_number' => 'required|string|max:15',
        ]);

        // Handle file uploads
        $dlFilePath = $request->file('dl_image')->store('uploads/drivers/dl', 'public');
        $aadharFilePath = $request->file('aadhar_image')->store('uploads/drivers/aadhar', 'public');

        // Save to database
        Driver::create([
            'driver_name' => $request['driver_name'],
            'phone_no' => $request['phone_no'],
            'mobile_no' => $request['mobile_no'] ?? null,
            'dl_image' => $dlFilePath,
            'dl_expiry' => $request['dl_expiry'],
            'aadhar_no' => $request['aadhar_no'],
            'aadhar_image' => $aadharFilePath,
            'salary' => $request['salary'],
            'bank_name' => $request['bank_name'],
            'branch_name' => $request['branch_name'],
            'account_number' => $request['account_number'],
            'account_holder_name' => $request['account_holder_name'],
            'ifsc_code' => $request['ifsc_code'],
            'driver_type' => $request['driver_type'] ?? 'Hired',
            'reference_person_name' => $request['reference_person_name'],
            'reference_person_number' => $request['reference_person_number'],
        ]);

        return redirect()->route('driver')->with('success', 'Driver added successfully!');
    }








    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        return view('admin.driver.edit_driver', compact('driver'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'driver_name' => 'required|string|max:255',
            'phone_no' => 'required|string|max:15',
            'mobile_no' => 'nullable|string|max:15',
            'dl_expiry' => 'required|date',
            'aadhar_no' => 'required|string|max:20',
            'salary' => 'required|numeric',
            'bank_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_holder_name' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'driver_type' => 'nullable|in:Hired,Own',
            'reference_person_name' => 'required|string|max:255',
            'reference_person_number' => 'required|string|max:15',
        ]);

        $driver = Driver::findOrFail($id);

        // Handle file uploads
        if ($request->hasFile('dl_image')) {
            $dlFilePath = $request->file('dl_image')->store('/app/public/uploads/drivers/dl', 'public');
        } else {
            $dlFilePath = $driver->dl_image; // keep old file
        }

        if ($request->hasFile('aadhar_image')) {
            $aadharFilePath = $request->file('aadhar_image')->store('/app/public/uploads/drivers/aadhar', 'public');
        } else {
            $aadharFilePath = $driver->aadhar_image; // keep old file
        }

        $driver->update([
            'driver_name'             => $request->driver_name,
            'phone_no'                => $request->phone_no,
            'mobile_no'               => $request->mobile_no,
            'dl_image'                => $dlFilePath,
            'dl_expiry'               => $request->dl_expiry,
            'aadhar_no'               => $request->aadhar_no,
            'aadhar_image'            => $aadharFilePath,
            'salary'                  => $request->salary,
            'bank_name'               => $request->bank_name,
            'branch_name'             => $request->branch_name,
            'account_number'          => $request->account_number,
            'account_holder_name'     => $request->account_holder_name,
            'ifsc_code'               => $request->ifsc_code,
            'driver_type'             => $request->driver_type ?? 'Hired',
            'reference_person_name'   => $request->reference_person_name,
            'reference_person_number' => $request->reference_person_number,
        ]);

        return redirect()->route('driver')->with('success', 'Driver updated successfully!');
    }

}
