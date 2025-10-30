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
use App\Models\Driver;
use Carbon\Carbon;


class DriverController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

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


    // Show import form
    public function importDriver()
    {
        return view('admin.driver.import_driver');
    }

    

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048',
        ]);

        try {
            $file = $request->file('csv_file');
            $handle = fopen($file, 'r');
            $header = true;
            $inserted = 0;
            $updated = 0;

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if ($header) {
                    $header = false;
                    continue;
                }

                // ✅ Convert date to Y-m-d safely
                $dl_expiry = null;
                if (!empty($data[4])) {
                    try {
                        $dl_expiry = Carbon::createFromFormat('d-m-Y', trim($data[4]))->format('Y-m-d');
                    } catch (\Exception $e) {
                        // If format invalid, skip or set null
                        $dl_expiry = null;
                    }
                }

                $driver = \App\Models\Driver::updateOrCreate(
                    ['phone_no' => $data[1]], // unique field
                    [
                        'driver_name' => $data[0] ?? '',
                        'phone_no' => $data[1] ?? '',
                        'mobile_no' => $data[2] ?? null,
                        'salary' => $data[3] ?? 0,
                        'dl_expiry' => $dl_expiry,
                        'aadhar_no' => $data[5] ?? null,
                        'bank_name' => $data[6] ?? '',
                        'account_number' => $data[7] ?? '',
                        'account_holder_name' => $data[8] ?? '',
                        'ifsc_code' => $data[9] ?? '',
                        'branch_name' => $data[10] ?? '',
                        'driver_type' => $data[11] ?? 'Hired',
                        'reference_person_name' => $data[12] ?? '',
                        'reference_person_number' => $data[13] ?? '',
                    ]
                );

                $driver->wasRecentlyCreated ? $inserted++ : $updated++;
            }

            fclose($handle);
            return redirect()->route('driver')->with(
                'success',
                "Drivers imported successfully! Inserted: $inserted, Updated: $updated"
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Error importing file: ' . $e->getMessage());
        }
    }

    // Export CSV
    public function exportCsv()
    {
        $fileName = 'drivers_export_' . date('Y-m-d_His') . '.csv';
        $drivers = Driver::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $columns = [
            'Driver Name',
            'Phone No',
            'Mobile No',
            'Salary',
            'DL Expiry',
            'Aadhar No',
            'Bank Name',
            'Account Number',
            'Account Holder Name',
            'IFSC Code',
            'Branch Name',
            'Driver Type',
            'Reference Person Name',
            'Reference Person Number',
        ];

        $callback = function () use ($drivers, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($drivers as $d) {
                fputcsv($file, [
                    $d->driver_name,
                    $d->phone_no,
                    $d->mobile_no,
                    $d->salary,
                    $d->dl_expiry,
                    $d->aadhar_no,
                    $d->bank_name,
                    $d->account_number,
                    $d->account_holder_name,
                    $d->ifsc_code,
                    $d->branch_name,
                    $d->driver_type,
                    $d->reference_person_name,
                    $d->reference_person_number,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
