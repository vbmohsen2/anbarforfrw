<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Http\Requests;
use Response;
use Storage;




class SignatureController extends Controller
{
    public function show($filename)
    {
        // Check if the user is authorized to view the signature (you can customize this logic)
        if (!auth()->check()) {
            abort(403, 'Unauthorized');
        }

        // Get the path to the stored signature image
        $path = storage_path("app\\signatures")."\\".$filename;
//        dd($path);
        // Check if the file exists
        if (!file_exists($path)) {
            abort(404, 'File not found');
        }

        // Read the file content
        $file = file_get_contents($path);
        $type = Storage::mimeType($filename);
//        dd(response($file)->header('Content-Type', 'image/png'));
        // Return the response with appropriate headers
//         return response()->file($path);
//        $response = Response::make($file, 200)->header("Content-Type", $type);
        return response($file)->header('Content-Type', 'image/png');
    }
}
