<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\ValidationException;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Security: decide an uploaded file's extension from its real content, never from
     * the name the uploader chose. Only genuine JPEG / PNG / WebP / GIF images pass;
     * anything else (e.g. a .php web shell renamed or disguised) is rejected.
     */
    protected function safeImageExtension(UploadedFile $file, string $field = 's_image'): string
    {
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        try {
            $mime = $file->isValid() ? $file->getMimeType() : null;   // content-based (finfo)
            $info = $file->isValid() ? @getimagesize($file->getRealPath()) : false;
        } catch (\Throwable $e) {
            $mime = null; $info = false;                               // unreadable -> reject
        }

        if (!isset($allowed[$mime]) || $info === false || !isset($allowed[$info['mime'] ?? ''])
            || $file->getSize() > 5 * 1024 * 1024) {
            throw ValidationException::withMessages([
                $field => 'Please upload a JPG, PNG, WebP or GIF image (max 5 MB).',
            ]);
        }

        return $allowed[$mime];
    }
}
