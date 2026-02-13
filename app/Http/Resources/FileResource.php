<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            "file" => $this->file,
            "original_name" => $this->original_name,
            "size" => $this->size,
            "type" => $this->type,
            // 'user' => new UserResource($this->whenLoaded('user')),
            // 'contract' => ContractResource::collection($this->whenLoaded('contracts'))
        ];
    }
}
