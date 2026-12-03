<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductVariantImageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'url' => Storage::disk('public')->url($this->image_path),
            'alt_text' => $this->alt_text,
            'is_primary' => $this->is_primary,
        ];
    }
}