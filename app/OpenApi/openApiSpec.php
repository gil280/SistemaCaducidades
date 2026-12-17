<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Sistema de Control de Caducidades',
    version: '1.0.0',
    description: 'API REST para administrar categorías, productos y fechas de caducidad.'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Servidor local de desarrollo'
)]
#[OA\OpenApi(
    components: new OA\Components(
        securitySchemes: [
            new OA\SecurityScheme(
                securityScheme: 'bearerAuth',
                type: 'http',
                scheme: 'bearer',
                bearerFormat: 'Token'
            )
        ]
    )
)]
class OpenApiSpec
{
}