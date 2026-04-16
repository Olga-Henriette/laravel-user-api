<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{

    public function index()
    {
        $clients = Client::latest()->get();
        
        return response()->json([
            'status'  => 'success',
            'count'   => $clients->count(),
            'data'    => $clients
        ], Response::HTTP_OK);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email|unique:clients,email',
            'industry'  => 'required|string|max:50',
            'status'    => 'sometimes|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $data = $validator->validated();
        $data['uuid'] = (string) Str::uuid();

        $client = Client::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Client created successfully',
            'data' => $client
        ], Response::HTTP_CREATED);
    }

    public function show(Client $client)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $client
        ], Response::HTTP_OK);
    }


    public function update(Request $request, Client $client)
    {
        $client->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Client updated successfully',
            'data' => $client
        ], Response::HTTP_OK);
    }

    
    public function destroy(Client $client)
    {
        $client->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Client deleted successfully'
        ], Response::HTTP_NO_CONTENT);
    }
}