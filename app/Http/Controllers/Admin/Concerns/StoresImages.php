<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\ImageOptimizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** The image field on product, service, project and category forms: upload, pasted URL, or remove. Models use HasImage. */
trait StoresImages
{
    protected function imageRules(): array
    {
        return [
            // 4 MB upload limit; ImageOptimizer resizes/compresses to WebP when GD allows.
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /** Replace the image inputs in validated $data with the `image` to save. */
    protected function withImage(Request $request, array $data, ?Model $model, string $folder): array
    {
        // Image precedence: new upload → pasted URL → remove → keep existing.
        $image = $model?->image;
        if ($request->hasFile('image_file')) {
            $image = ImageOptimizer::storeUpload($request->file('image_file'), $folder);
        } elseif (! empty($data['image_url'])) {
            $image = $data['image_url'];
        } elseif ($request->boolean('remove_image')) {
            $image = null;
        }

        if ($model && $image !== $model->image) {
            $this->deleteStoredImage($model);
        }

        $data['image'] = $image;
        unset($data['image_file'], $data['image_url'], $data['remove_image']);

        return $data;
    }

    protected function deleteStoredImage(Model $model): void
    {
        if ($model->hasStoredImage()) {
            Storage::disk('public')->delete($model->image);
        }
    }
}
