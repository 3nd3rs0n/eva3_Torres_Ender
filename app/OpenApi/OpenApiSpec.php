<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "API CRUD Laravel",
    description: "Documentación API"
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Servidor local"
)]

final class OpenApiSpec
{
}
