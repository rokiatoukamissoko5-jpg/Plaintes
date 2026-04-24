<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ComplaintResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'plaintiff_name' => $this->plaintiff_name,
            'location' => $this->location,
            'incident_date' => $this->incident_date,
            'priority' => $this->priority,
            'status' => $this->status,
            'folder' => new FolderResource($this->whenLoaded('folder')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
