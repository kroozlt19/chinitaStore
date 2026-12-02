<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::latest()->paginate(24);

        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['image', 'max:8192'],
        ]);

        foreach ($request->file('files') as $file) {
            $path = ImageUpload::store($file, 'media');

            Media::create([
                'name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $request->user()->id,
            ]);
        }

        return back()->with('success', 'Imágenes subidas a la biblioteca.');
    }

    public function destroy(Media $medium)
    {
        ImageUpload::delete($medium->path);
        $medium->delete();

        return back()->with('success', 'Imagen eliminada.');
    }
}
