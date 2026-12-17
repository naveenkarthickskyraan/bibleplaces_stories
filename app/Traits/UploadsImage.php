<?php
namespace App\Traits;

use Illuminate\Http\Request;

trait UploadsImage
{
    protected function saveImage(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field)) return null;

        $file = $request->file($field);
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path("uploads/$folder"), $name);

        return "uploads/$folder/$name";
    }
}