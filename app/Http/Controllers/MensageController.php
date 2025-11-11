<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MensageController extends Controller
{
    //
    public function funEnviarMensaje(Request $request){
        $request->validate([
            "number" => "required|string",
            "type" => "required|string|in:text,image,document,video,audio",
            "message" => "nullable|string",
            "file_url" => "nullable|url"
        ]);

        $baseurl = "http://127.0.0.1:7777";
        $instance = "aplicacion1";
        $token = "F1B0B6DFE1A8-4354-AFB9-12260F09F28A";

        //$endpointText = "/message/sendText/{$instance}";
        $endpoints = [
            'text' => "/message/sendText/{$instance}",
            'image' => "/message/sendMedia/{$instance}",
            'document' => "/message/sendMedia/{$instance}"
        ];

        //$url = $baseurl . $endpointText;
        $url = $baseurl . $endpoints[$request->type];

        $paylaod = ["number" => $request->number];
        $message =  $request->message ?? '';
        $file_url = $request->file_url ?? null;

        switch ($request->type) {
            case 'text':
                $paylaod += [
                    'text' => $message
                ];
                break;
            case 'image':
                $paylaod += [
                    'mediatype' => 'image',
                    'caption' => $message,
                    'media' => $file_url
                ];
                break;
            case 'document':
                $paylaod += [
                    'mediatype' => 'document',
                    'caption' => $message,
                    'media' => $file_url
                ];
                break;
            case 'video':
                break;
            default:
                break;
        };

        //enviar mensaje
        $respuesta = Http::withHeaders([
            'Content-Type' => 'application/json',
            'apikey' => $token
        ])->post($url, $paylaod);

        return response()->json([
            'status' => $respuesta->status(),
            'response' => $respuesta->json()
        ]); 
    }
}
