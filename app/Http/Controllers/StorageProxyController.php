<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StorageProxyController extends Controller
{
    public function __invoke(string $path): BinaryFileResponse|StreamedResponse
    {
        $normalizedPath = ltrim($path, '/');

        if ($normalizedPath === '' || str_contains($normalizedPath, '..')) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($normalizedPath)) {
            abort(Response::HTTP_NOT_FOUND);
        }

        return $disk->response($normalizedPath);
    }
}

