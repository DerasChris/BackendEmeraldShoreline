<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function contenido()
    {
        // Ejemplo: obtener HTML de una web
        $response = Http::withOptions([
            'verify' => false,
        ])->get('https://example.com');


        // Extraer solo el <title> de la página (ejemplo simple)
        preg_match("/<title>(.*?)<\/title>/i", $response->body(), $matches);

        return response()->json([
            'url' => 'https://example.com',
            'titulo' => $matches[1] ?? 'No encontrado',
            'longitud_html' => strlen($response->body())
        ]);
    }
}
