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
use App\Models\Fleet;

class FleetController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

    public function fleet()
    {
        $fleets = Fleet::all();
        return view('admin.fleet.fleet', compact('fleets'));
    }


    public function create()
    {
        return view('admin.fleet.add_fleet');
    }


    public function getFleets(Request $request)
    {
        $fleets = Fleet::select(['id', 'vehicle_no', 'brand_no', 'fleet_size', 'fleet_capacity', 'type_of_fleet'])->get();
        return response()->json(['data' => $fleets]);
    }

    public function deleteFleet($id)
    {
        $fleet = Fleet::findOrFail($id);
        $fleet->delete();

        return response()->json(['success' => true, 'message' => 'Fleet deleted successfully.']);
    }




    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_no' => 'required|string|max:255',
            'brand_no' => 'required|string|max:255',
            'fleet_size' => 'required|numeric',
            'fleet_capacity' => 'required|numeric',
            'type_of_fleet' => 'required|string|max:255',
            'carried_material' => 'required|string|max:255',
            'rto_permit' => 'required|string|max:50',
            'rto_expire_date' => 'required|date',
            'puc_no' => 'required|string|max:50',
            'puc_expire_date' => 'required|date',
            'insurence_no' => 'required|string|max:50',
            'insurence_expire_date' => 'required|date',
            'fitness_no' => 'required|string|max:50',
            'fitness_expire_date' => 'required|date',
        ]);

        // Optional file uploads
        $rtopermitFilePath = $request->hasFile('rto_permit_image')
            ? $request->file('rto_permit_image')->store('uploads/fleets/rto', 'public')
            : null;

        $pucFilePath = $request->hasFile('puc_image')
            ? $request->file('puc_image')->store('uploads/fleets/puc', 'public')
            : null;

        $insurenceFilePath = $request->hasFile('insurence_image')
            ? $request->file('insurence_image')->store('uploads/fleets/insurence', 'public')
            : null;

        $fitnessFilePath = $request->hasFile('fitness_image')
            ? $request->file('fitness_image')->store('uploads/fleets/fitness', 'public')
            : null;

        Fleet::create([
            'vehicle_no' => $validated['vehicle_no'],
            'brand_no' => $validated['brand_no'],
            'fleet_size' => $validated['fleet_size'],
            'fleet_capacity' => $validated['fleet_capacity'],
            'type_of_fleet' => $validated['type_of_fleet'],
            'carried_material' => $validated['carried_material'],
            'rto_permit' => $validated['rto_permit'],
            'rto_expire_date' => $validated['rto_expire_date'],
            'rto_permit_image' => $rtopermitFilePath,
            'puc_no' => $validated['puc_no'],
            'puc_expire_date' => $validated['puc_expire_date'],
            'puc_image' => $pucFilePath,
            'insurence_no' => $validated['insurence_no'],
            'insurence_expire_date' => $validated['insurence_expire_date'],
            'insurence_image' => $insurenceFilePath,
            'fitness_no' => $validated['fitness_no'],
            'fitness_expire_date' => $validated['fitness_expire_date'],
            'fitness_image' => $fitnessFilePath,
        ]);

        return redirect()->route('fleet')->with('success', 'Fleet added successfully!');
    }








    public function edit($id)
    {
        $fleet = Fleet::findOrFail($id);
        return view('admin.fleet.edit_fleet', compact('fleet'));
    }




    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            // 'vehicle_no' => ['required','string','max:255', Rule::unique('fleets','vehicle_no')->ignore($id)],
            'vehicle_no' => 'required|string|max:255',
            'brand_no' => 'required|string|max:255',
            'fleet_size' => 'required|numeric',
            'fleet_capacity' => 'required|numeric',
            'type_of_fleet' => 'required|string|max:255',
            'carried_material' => 'required|string|max:255',
            'rto_permit' => 'required|string|max:50',
            'rto_expire_date' => 'required|date',
            'puc_no' => 'required|string|max:50',
            'puc_expire_date' => 'required|date',
            'insurence_no' => 'required|string|max:50',
            'insurence_expire_date' => 'required|date',
            'fitness_no' => 'required|string|max:50',
            'fitness_expire_date' => 'required|date',
        ]);

        $fleet = Fleet::findOrFail($id);

        // Handle file uploads
        if ($request->hasFile('rto_permit_image')) {
            $rtopermitFilePath = $request->file('rto_permit_image')->store('uploads/fleets/rto', 'public');
        } else {
            $rtopermitFilePath = $fleet->rto_permit_image;
        }

        if ($request->hasFile('puc_image')) {
            $pucFilePath = $request->file('puc_image')->store('uploads/fleets/puc', 'public');
        } else {
            $pucFilePath = $fleet->puc_image;
        }

        if ($request->hasFile('insurence_image')) {
            $insurenceFilePath = $request->file('insurence_image')->store('uploads/fleets/insurence', 'public');
        } else {
            $insurenceFilePath = $fleet->insurence_image;
        }

        if ($request->hasFile('fitness_image')) {
            $fitnessFilePath = $request->file('fitness_image')->store('uploads/fleets/fitness', 'public');
        } else {
            $fitnessFilePath = $fleet->fitness_image;
        }

        // ✅ Corrected variable name from $driver to $fleet
        $fleet->update([
            'vehicle_no' => $request->vehicle_no,
            'brand_no' => $request->brand_no,
            'fleet_size' => $request->fleet_size,
            'fleet_capacity' => $request->fleet_capacity,
            'type_of_fleet' => $request->type_of_fleet,
            'carried_material' => $request->carried_material,
            'rto_permit' => $request->rto_permit,
            'rto_expire_date' => $request->rto_expire_date,
            'rto_permit_image' => $rtopermitFilePath,
            'puc_no' => $request->puc_no,
            'puc_expire_date' => $request->puc_expire_date,
            'puc_image' => $pucFilePath,
            'insurence_no' => $request->insurence_no,
            'insurence_expire_date' => $request->insurence_expire_date,
            'insurence_image' => $insurenceFilePath,
            'fitness_no' => $request->fitness_no,
            'fitness_expire_date' => $request->fitness_expire_date,
            'fitness_image' => $fitnessFilePath,
        ]);

        return redirect()->route('fleet')->with('success', 'Fleet updated successfully!');
    }

}
