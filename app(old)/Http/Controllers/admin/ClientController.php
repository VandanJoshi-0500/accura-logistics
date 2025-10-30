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


    
}
