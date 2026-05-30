<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "Clients",
    description: "API CRUD"
)]

class ClientController extends Controller
{

    #[OA\Get(
        path: "/api/clients",
        summary: "Obtener todos los clientes",
        tags: ["Clients"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de clientes"
            )
        ]
    )]

    public function index()
    {
        $client = Client::all();

        return response()->json([
            'client' => $client,
            'status' => 200
        ],200);
    }


    #[OA\Post(
        path: "/api/clients",
        summary: "Crear cliente",
        tags: ["Clients"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["firstName","lastName","email","phone"],
                properties: [
                    new OA\Property(property:"firstName", type:"string"),
                    new OA\Property(property:"lastName", type:"string"),
                    new OA\Property(property:"email", type:"string"),
                    new OA\Property(property:"phone", type:"string")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Cliente creado"
            )
        ]
    )]

    public function store(Request $request)
    {
        // tu código actual
    }


    #[OA\Get(
        path: "/api/clients/{id}",
        summary: "Obtener cliente por ID",
        tags: ["Clients"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type:"integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Cliente encontrado"
            ),
            new OA\Response(
                response: 404,
                description: "No encontrado"
            )
        ]
    )]

    public function show($id)
    {
        // tu código actual
    }
    #[OA\Put(
    path: "/api/clients/{id}",
    summary: "Actualizar cliente",
    tags: ["Clients"],

    parameters: [
        new OA\Parameter(
            name: "id",
            in: "path",
            required: true,
            schema: new OA\Schema(type:"integer")
        )
    ],

    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["firstName","lastName","email","phone"],
            properties: [

                new OA\Property(
                    property: "firstName",
                    type: "string",
                    example: "Juan"
                ),

                new OA\Property(
                    property: "lastName",
                    type: "string",
                    example: "Perez"
                ),

                new OA\Property(
                    property: "email",
                    type: "string",
                    example: "juan@test.com"
                ),

                new OA\Property(
                    property: "phone",
                    type: "string",
                    example: "987654321"
                )

            ]
        )
    ),

    responses: [

        new OA\Response(
            response: 200,
            description: "Cliente actualizado correctamente"
        ),

        new OA\Response(
            response: 400,
            description: "Error validación"
        ),

        new OA\Response(
            response: 404,
            description: "Cliente no encontrado"
        )

    ]
)]

public function update(Request $request, $id)
{
    $client = Client::find($id);

    if (!$client) {
        return response()->json([
            'message'=>'cliente no encontrado',
            'status'=>404
        ],404);
    }

    $validator = Validator::make($request->all(),[
        'firstName'=>'required',
        'lastName'=>'required',
        'email'=>'required|email',
        'phone'=>'required'
    ]);

    if($validator->fails()){
        return response()->json([
            'errors'=>$validator->errors()
        ],400);
    }

    $client->update($request->all());

    return response()->json([
        'client'=>$client,
        'status'=>200
    ]);
}



#[OA\Delete(
    path: "/api/clients/{id}",
    summary: "Eliminar cliente",
    tags: ["Clients"],

    parameters: [

        new OA\Parameter(
            name: "id",
            in: "path",
            required: true,
            schema: new OA\Schema(type:"integer")
        )

    ],

    responses: [

        new OA\Response(
            response: 200,
            description: "Cliente eliminado"
        ),

        new OA\Response(
            response: 404,
            description: "Cliente no encontrado"
        )

    ]
)]

public function destroy($id)
{
    $client = Client::find($id);

    if(!$client){
        return response()->json([
            'message'=>'cliente no encontrado'
        ],404);
    }

    $client->delete();

    return response()->json([
        'message'=>'cliente eliminado',
        'status'=>200
    ]);
}

}
