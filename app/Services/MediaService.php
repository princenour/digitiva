<?php

namespace App\Services;

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

/** Upload sécurisé d'images : type réel vérifié, nom aléatoire, SVG refusé. */
class MediaService
{
    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    public function store(UploadedFile $file, ?string $alt = null, ?User $user = null): Media
    {
        $mime = $file->getMimeType(); // détecté côté serveur (fileinfo), pas celui du client
        $ext = self::ALLOWED[$mime] ?? null;

        if (! $ext || @getimagesize($file->getRealPath()) === false) {
            throw new InvalidArgumentException(__('Format d\'image non autorisé.'));
        }

        $path = $file->storeAs('media/'.now()->format('Y/m'), Str::uuid().'.'.$ext, 'public');

        return Media::create([
            'disk' => 'public',
            'path' => $path,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 200, ''),
            'alt_text' => $alt,
            'mime_type' => $mime,
            'size' => $file->getSize(),
            'uploaded_by' => $user?->id,
        ]);
    }

    public function replace(?Media $old, UploadedFile $file, ?string $alt, ?User $user): Media
    {
        $new = $this->store($file, $alt, $user);
        // L'ancien fichier n'est supprimé que s'il n'est plus référencé par une galerie.
        if ($old && ! $old->mediables()->exists()) {
            $old->delete();
        }

        return $new;
    }

    public function disk(): \Illuminate\Contracts\Filesystem\Filesystem
    {
        return Storage::disk('public');
    }
}
