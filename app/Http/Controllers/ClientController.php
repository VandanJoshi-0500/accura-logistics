<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Address;
use Hash;
use Session;
use App\Models\RoleUser;
use App\Models\User;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;


class ClientController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

    function listClients()
    {
        try {
            $clients = Client::with([
                'addresses' => function ($query) {
                    $query->orderByRaw("FIELD(type, 'billing', 'shipping')");
                }
            ])->get();

            // Optional: Format addresses separately
            $clients = $clients->map(function ($client) {
                $billing = $client->addresses->firstWhere('type', 'billing');
                // $shipping = $client->addresses->where('type', 'shipping')->values();

                return [
                    'id' => $client->id,
                    'company_name' => $client->company_name,
                    'client_personal_name' => $client->client_personal_name,
                    'phone' => $client->phone,
                    'email' => $client->email,
                    'gst_no' => $client->gst_no,
                    'pan_no' => $client->pan_no,
                    'gst_applicable' => $client->gst_applicable,
                    'payment_terms' => $client->payment_terms,
                    'billing_address' => $billing,

                    // 'shipping_addresses' => $shipping,
                ];
            });

            return response()->json(['clients' => $clients]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to fetch clients', 'message' => $e->getMessage()], 500);
        }
    }



    function addClient(Request $request)
    {

        $rules = [
            'company_name' => 'required|min:2|max:20|string|unique:clients,company_name',
            'client_personal_name' => 'required|min:2|max:20|string|unique:clients,client_personal_name',
            'phone' => 'required|numeric|unique:clients,phone',
            'email' => 'nullable|email|unique:clients,email',
            'gst_no' => 'required|unique:clients,gst_no',
            'pan_no' => 'required|string|unique:clients,pan_no',
            'gst_applicable' => 'required|boolean',
            'payment_terms' => 'required|in:due on receipt,advance,15 days credit,30 days credit',

            // Billing
            'billing_address.contact_person_name' => 'required|string',
            'billing_address.phone' => 'required|string',
            'billing_address.email' => 'nullable|email',
            'billing_address.address_line1' => 'required|string',
            'billing_address.city' => 'required|string',
            'billing_address.state' => 'required|string',
            'billing_address.postal_code' => 'required|string',
            'billing_address.country' => 'required|string',

        ];
        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            return response()->json(['errors' => $validation->errors()], 422);
        }

        try {
            DB::beginTransaction();

            // Create client
            $client = Client::create([
                'company_name' => $request->company_name,
                'client_personal_name' => $request->client_personal_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'gst_no' => $request->gst_no,
                'pan_no' => $request->pan_no,
                'gst_applicable' => $request->gst_applicable,
                'payment_terms' => $request->payment_terms,
            ]);


            $billing = $request->billing_address;
            $client->addresses()->create([
                'type' => 'billing',
                'contact_person_name' => $billing['contact_person_name'],
                'phone' => $billing['phone'],
                'email' => $billing['email'] ?? null,
                'address_line1' => $billing['address_line1'],
                'city' => $billing['city'],
                'state' => $billing['state'],
                'postal_code' => $billing['postal_code'],
                'country' => $billing['country'],
            ]);

            DB::commit();
            return response()->json(['result' => 'Client and addresses added successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Something went wrong', 'message' => $e->getMessage()], 500);
        }
    }




    public function updateClient(Request $request, $id)
    {
        $client = Client::find($id);
        if (!$client) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        $rules = [
            'company_name' => 'required|min:2|max:20|string|unique:clients,company_name,' . $client->id,
            'client_personal_name' => 'required|min:2|max:20|string|unique:clients,client_personal_name,' . $client->id,
            'phone' => 'required|numeric|unique:clients,phone,' . $client->id,
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'gst_no' => 'required|unique:clients,gst_no,' . $client->id,
            'pan_no' => 'required|string|unique:clients,pan_no,' . $client->id,
            'gst_applicable' => 'required|boolean',
            'payment_terms' => 'required|in:due on receipt,advance,15 days credit,30 days credit',

            // Billing
            'billing_address.contact_person_name' => 'required|string',
            'billing_address.phone' => 'required|string',
            'billing_address.email' => 'nullable|email',
            'billing_address.address_line1' => 'required|string',
            'billing_address.city' => 'required|string',
            'billing_address.state' => 'required|string',
            'billing_address.postal_code' => 'required|string',
            'billing_address.country' => 'required|string',

        ];

        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            return response()->json(['errors' => $validation->errors()], 422);
        }

        try {
            DB::beginTransaction();

            // Update client info
            $client->update([
                'company_name' => $request->company_name,
                'client_personal_name' => $request->client_personal_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'gst_no' => $request->gst_no,
                'pan_no' => $request->pan_no,
                'gst_applicable' => $request->gst_applicable,
                'payment_terms' => $request->payment_terms,
            ]);

            // Update billing address
            $billing = $request->billing_address;
            $billingAddress = $client->addresses()->where('type', 'billing')->first();

            if ($billingAddress) {
                $billingAddress->update([
                    'contact_person_name' => $billing['contact_person_name'],
                    'phone' => $billing['phone'],
                    'email' => $billing['email'] ?? null,
                    'address_line1' => $billing['address_line1'],
                    'city' => $billing['city'],
                    'state' => $billing['state'],
                    'postal_code' => $billing['postal_code'],
                    'country' => $billing['country'],
                ]);
            }

            DB::commit();
            return response()->json(['result' => 'Client updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Update failed', 'message' => $e->getMessage()], 500);
        }
    }






    function deleteClient($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        try {
            DB::beginTransaction();

            // Delete related addresses first (if not using cascading deletes)
            $client->addresses()->delete();

            // Delete the client
            $client->delete();

            DB::commit();

            return response()->json(['message' => 'Client deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete client', 'message' => $e->getMessage()], 500);
        }
    }


    public function exportClientsCsv()
    {
        $clients = Client::with('addresses')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_export_' . date('Y-m-d') . '.csv"',
        ];

        $columns = [
            'Client ID',
            'Company Name',
            'Client Personal Name',
            'Phone',
            'Email',
            'GST Number',
            'Address Type',
            'Address Line 1',
            'Address Line 2',
            'City',
            'State',
            'Postal Code',
            'Country',
        ];

        $callback = function () use ($clients, $columns) {
            $file = fopen('php://output', 'w');

            // Write header row
            fputcsv($file, $columns);

            // Write data rows
            foreach ($clients as $client) {
                foreach ($client->addresses as $address) {
                    fputcsv($file, [
                        $client->id,
                        $client->company_name,
                        $client->client_personal_name,
                        $client->phone,
                        $client->email,
                        $client->gst_no,
                        $client->gst_applicable ? 'Yes' : 'No',
                        $client->pan_no,
                        $client->payment_terms,
                        $address->type,
                        $address->contact_person_name,
                        $address->phone,
                        $address->email ? $address->email : 'N/A',
                        $address->address_line1,
                        $address->city,
                        $address->state,
                        $address->postal_code,
                        $address->country,
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



    public function importClientsCsv(Request $request)
    {
        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return response()->json(['error' => 'A valid CSV file is required.'], 422);
        }

        $file = $request->file('file');
        $handle = fopen($file, 'r');

        if (!$handle) {
            return response()->json(['error' => 'Unable to open file.'], 500);
        }

        $header = fgetcsv($handle); // read header

        $rowNumber = 1;
        $imported = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;

                // Map CSV columns
                $data = array_combine($header, $row);

                $validator = Validator::make($data, [
                    'company_name' => 'required|string|min:2|max:16|unique:clients,company_name',
                    'client_personal_name' => 'required|string|min:2|max:20|unique:clients,client_personal_name',
                    'phone' => 'required|numeric|unique:clients,phone',
                    'email' => 'required|email|unique:clients,email',
                    'gst_no' => 'required|unique:clients,gst_no',
                    'billing_address_line1' => 'required|string',
                    'billing_city' => 'required|string',
                    'billing_state' => 'required|string',
                    'billing_postal_code' => 'required|string',
                    'billing_country' => 'required|string',
                    // 'shipping_address_line1' => 'required|string',
                    // 'shipping_city' => 'required|string',
                    // 'shipping_state' => 'required|string',
                    // 'shipping_postal_code' => 'required|string',
                    // 'shipping_country' => 'required|string',
                ]);

                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $rowNumber,
                        'messages' => $validator->errors()->all(),
                    ];
                    continue;
                }

                // Insert client and addresses
                $client = Client::create([
                    'company_name' => $data['company_name'],
                    'client_personal_name' => $data['client_personal_name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'gst_no' => $data['gst_no'],
                    'pan_no' => $data['pan_no'],
                    'gst_applicable' => isset($data['gst_applicable']) ? (bool)$data['gst_applicable'] : false,
                    'payment_terms' => $data['payment_terms'] ?? 'N/A',
                ]);

                // Billing Address
                $client->addresses()->create([
                    'type' => 'billing',
                    'contact_person_name' => $data['billing_contact_person_name'],
                    'email' => $data['billing_email'],
                    'phone' => $data['billing_phone'],
                    'address_line1' => $data['billing_address_line1'],
                    'city' => $data['billing_city'],
                    'state' => $data['billing_state'],
                    'postal_code' => $data['billing_postal_code'],
                    'country' => $data['billing_country'],
                ]);

                // Shipping Address
                // $client->addresses()->create([
                //     'type' => 'shipping',
                //     'address_line1' => $data['shipping_address_line1'],
                //     'address_line2' => $data['shipping_address_line2'] ?? null,
                //     'city' => $data['shipping_city'],
                //     'state' => $data['shipping_state'],
                //     'postal_code' => $data['shipping_postal_code'],
                //     'country' => $data['shipping_country'],
                // ]);

                $imported++;
            }

            DB::commit();
            return response()->json([
                'message' => "$imported clients imported successfully.",
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Import failed', 'message' => $e->getMessage()], 500);
        }
    }


    public function showClientData($id)
    {
        try {
            // Load client with related addresses
            $client = Client::with([
                'addresses' => function ($query) {
                    $query->orderByRaw("FIELD(type, 'billing', 'shipping')");
                }
            ])->find($id);

            if (!$client) {
                return response()->json(['error' => 'Client not found'], 404);
            }

            // Extract billing and shipping from addresses
            $billing = $client->addresses->firstWhere('type', 'billing');
            $shipping = $client->addresses->where('type', 'shipping')->values();

            return response()->json([
                'id' => $client->id,
                'company_name' => $client->company_name,
                'gst_no' => $client->gst_no,
                'billing_address' => $billing,
                'shipping_addresses' => $shipping,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
