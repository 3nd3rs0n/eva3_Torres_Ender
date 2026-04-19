<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    public function index()
    {
        $client = Client::all();

        return response()->json([
            'client' => $client,
            'status' => 200
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstName'=> 'required',
            'lastName'=> 'required',
            'email'=> 'required|email',
            'phone'=> 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ], 400);
        }

        $client = Client::create([
            'firstName'=> $request->firstName,
            'lastName'=> $request->lastName,
            'email'=> $request->email,
            'phone'=> $request->phone
        ]);

        return response()->json([
            'client' => $client,
            'status' => 201
        ], 201);
    }

    public function show($id)
{
    $client = Client::find($id);

    if (!$client){
        return response()->json([
            'message' => 'cliente no encontrado',
            'status' => 404
        ], 404);
    }

    return response()->json([
        'client' => $client,
        'status' => 200
    ], 200);
    }

    public function destroy($id)
{
    $client = Client::find($id);

    if (!$client) {
        return response()->json([
            'message' => 'cliente no encontrado',
            'status' => 404
        ], 404);
    }

    $client->delete();

    return response()->json([
        'message' => 'cliente eliminado correctamente',
        'status' => 200
    ], 200);
}

public function update(Request $request, $id)
{
    $client = Client::find($id);

    if (!$client) {
        return response()->json([
            'message' => 'cliente no encontrado',
            'status' => 404
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'firstName'=> 'required',
        'lastName'=> 'required',
        'email'=> 'required|email',
        'phone'=> 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'error en la validacion de los datos',
            'errors' => $validator->errors(),
            'status' => 400
        ], 400);
    }

    $client->update([
        'firstName'=> $request->firstName,
        'lastName'=> $request->lastName,
        'email'=> $request->email,
        'phone'=> $request->phone
    ]);

    return response()->json([
        'client' => $client,
        'status' => 200
    ], 200);
}

}
