<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{


    public function index()
    {
        $clients = Client::all();
        return view('admin.client.client', compact('clients'));
    }

    public function getClients(Request $request)
    {
        $clients = Client::select(['id', 'company_name', 'client_personal_name', 'client_phone', 'city'])->get();
        return response()->json(['data' => $clients]);
    }

    public function deleteClient($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
    }



    public function create()
    {
        return view('admin.client.add_client');
    }




    
    public function store(Request $request) 
    { 
        $request->validate([ 
            'company_name' => 'required|string|max:255', 
            'client_personal_name' => 'required|string|max:255', 
            'client_phone' => 'required|string|max:20', 
            'client_email' => 'nullable|email', 
            'gst_no' => 'required|string|max:50', 
            'pan_no' => 'required|string|max:50', 
            'gst_applicable' => 'required|in:0,1', 
            'billing_person_name' => 'required|string|max:255', 
            'billing_phone' => 'required|string|max:20', 
            'billing_email' => 'nullable|email', 
            'billing_address' => 'required|string|max:255', 
            'city' => 'required|string|max:100', 
            'state' => 'required|string|max:100', 
            'postal_code' => 'required|string|max:10', 
            'country' => 'required|string|max:100', 
            'payment_terms' => 'required|string|max:100', 
        ]); 
        
        Client::create([ 
            'company_name' => $request->company_name, 
            'client_personal_name' => $request->client_personal_name, 
            'client_phone' => $request->client_phone, 
            'client_email' => $request->client_email, 
            'gst_no' => $request->gst_no, 
            'pan_no' => $request->pan_no, 
            'gst_applicable' => (int)$request->gst_applicable, 
            'billing_person_name' => $request->billing_person_name, 
            'billing_phone' => $request->billing_phone, 
            'billing_email' => $request->billing_email, 
            'billing_address' => $request->billing_address, 
            'city' => $request->city, 
            'state' => $request->state, 
            'postal_code' => $request->postal_code, 
            'country' => $request->country, 
            'payment_terms' => $request->payment_terms, ]); 
            return redirect()->route('client')->with('success', 'Client added successfully!'); 
    }




    // ✅ Load edit form with existing data
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.client.edit_client', compact('client'));
    }

    
    public function update(Request $request, $id)
    {
        // ✅ Step 1: Validate form inputs
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'client_personal_name' => 'required|string|max:255',
            'client_phone' => 'required|string|max:20',
            'gst_no' => 'nullable|string|max:30',
            'pan_no' => 'nullable|string|max:30',
            'billing_person_name' => 'nullable|string|max:255',
            'billing_phone' => 'nullable|string|max:20',
            'billing_email' => 'nullable|email',
            'billing_address' => 'nullable|string|max:255',
            'billing_city' => 'nullable|string|max:100',
            'billing_state' => 'nullable|string|max:100',
            'billing_pincode' => 'nullable|string|max:10',
            'billing_country' => 'nullable|string|max:100',
        ]);

        // ✅ Step 2: Find the client by ID
        $client = Client::findOrFail($id);

        // ✅ Step 3: Update the client data
        $client->update([
            'company_name'          => $request->company_name,
            'client_personal_name'  => $request->client_personal_name,
            'client_phone'          => $request->client_phone,
            'client_email'          => $request->client_email,
            'gst_no'                => $request->gst_no,
            'pan_no'                => $request->pan_no,
            'gst_applicable'        => $request->paymentTerms == 'Yes' ? 1 : 0,
            'billing_person_name'   => $request->billing_person_name,
            'billing_phone'         => $request->billing_phone,
            'billing_email'         => $request->billing_email,
            'billing_address'       => $request->billing_address,
            'city'                  => $request->city,
            'state'                 => $request->state,
            'postal_code'           => $request->postal_code,
            'country'               => $request->country,
            'payment_terms'         => $request->payment_terms,
        ]);

        // ✅ Step 4: Redirect back to the client list page
        return redirect()->route('client')->with('success', 'Client updated successfully!');
    }






    public function importCsv(Request $request)
    {
        // 1️⃣ Validate uploaded file
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = fopen($request->file('csv_file'), 'r');

        // 2️⃣ Read CSV header row
        $header = fgetcsv($file);
        if (!$header) {
            return back()->with('error', 'Invalid CSV file structure!');
        }

        $inserted = 0;
        $updated = 0;

        // 3️⃣ Loop through each row
        while ($row = fgetcsv($file)) {
            $data = array_combine($header, $row);

            // Skip if row is empty
            if (empty($data['company_name'])) {
                continue;
            }

            // Normalize data (trim all values)
            $data = array_map('trim', $data);

            // 4️⃣ Update existing or create new client by email or phone
            $client = \App\Models\Client::updateOrCreate(
                [
                    'client_email' => $data['client_email'] ?? null, // Unique identifier
                ],
                [
                    'company_name'          => $data['company_name'] ?? null,
                    'client_personal_name'  => $data['client_personal_name'] ?? null,
                    'client_phone'          => $data['client_phone'] ?? null,
                    'gst_no'                => $data['gst_no'] ?? null,
                    'pan_no'                => $data['pan_no'] ?? null,
                    'gst_applicable'        => isset($data['gst_applicable']) && strtolower($data['gst_applicable']) === 'yes' ? 1 : 0,
                    'billing_person_name'   => $data['billing_person_name'] ?? null,
                    'billing_phone'         => $data['billing_phone'] ?? null,
                    'billing_email'         => $data['billing_email'] ?? null,
                    'billing_address'       => $data['billing_address'] ?? null,
                    'city'                  => $data['city'] ?? null,
                    'state'                 => $data['state'] ?? null,
                    'postal_code'           => $data['postal_code'] ?? null,
                    'country'               => $data['country'] ?? null,
                    'payment_terms'         => $data['payment_terms'] ?? null,
                ]
            );

            // Count inserted/updated
            $client->wasRecentlyCreated ? $inserted++ : $updated++;
        }

        fclose($file);

        return back()->with('success', "Clients imported successfully! Inserted: $inserted, Updated: $updated");
    }




    public function exportCsv()
    {
        $fileName = 'clients_' . date('Y-m-d_H-i-s') . '.csv';

        // Open temporary file handle
        $handle = fopen('php://output', 'w');

        // Set CSV headers for browser download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Define the CSV column headers
        fputcsv($handle, [
            'company_name',
            'client_personal_name',
            'client_phone',
            'client_email',
            'gst_no',
            'pan_no',
            'gst_applicable',
            'billing_person_name',
            'billing_phone',
            'billing_email',
            'billing_address',
            'city',
            'state',
            'postal_code',
            'country',
            'payment_terms'
        ]);

        // Fetch all clients from database
        $clients = \App\Models\Client::all();

        foreach ($clients as $client) {
            fputcsv($handle, [
                $client->company_name,
                $client->client_personal_name,
                $client->client_phone,
                $client->client_email,
                $client->gst_no,
                $client->pan_no,
                $client->gst_applicable ? 'Yes' : 'No',
                $client->billing_person_name,
                $client->billing_phone,
                $client->billing_email,
                $client->billing_address,
                $client->city,
                $client->state,
                $client->postal_code,
                $client->country,
                $client->payment_terms,
            ]);
        }

        fclose($handle);
        exit;
    }




    
}
