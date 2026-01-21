<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Client::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',   // Customer Name required
            'phone'         => 'nullable|string|max:20',    // Phone optional
            'whatsapp'      => 'nullable|string|max:20',    // WhatsApp optional
            'address'       => 'nullable|string',           // Address optional
            'customer_type' => 'nullable|string|max:50',    // Customer type optional
        ]);

        $client = Client::create([
            'customer_name'   => $request->customer_name,
            'phone'   => $request->phone,
            'whatsapp'   => $request->whatsapp,
            'address'   => $request->address,
            'customer_type'   => $request->customer_type,
            
        ]);

        return response()->json([
            'success' => true,
            'data' => $client
        ], 201);
    }

    public function show(Client $client)
    {
        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',   // Customer Name required
            'phone'         => 'nullable|string|max:20',    // Phone optional
            'whatsapp'      => 'nullable|string|max:20',    // WhatsApp optional
            'address'       => 'nullable|string',           // Address optional
            'customer_type' => 'nullable|string|max:50',    // Customer type optional
        ]);

        $client->update([
            'customer_name'   => $request->customer_name,
            'phone'   => $request->phone,
            'whatsapp'   => $request->whatsapp,
            'address'   => $request->address,
            'customer_type'   => $request->customer_type,
        ]);

        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Client deleted'
        ]);
    }
}
