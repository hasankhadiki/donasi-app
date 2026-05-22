<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);

        // set type image to full path
        if ($this->type == 'image') {
            return [
                'key' => $this->key,
                'value' => $this->value ? asset('storage/' . $this->value): null,
                'type' => $this->type,
                'group' => $this->group,
            ];
        }

        return [
            'key' => $this->key,
            'value' => $this->value,
            'type' => $this->type,
            'group' => $this->group,
        ];
    }
}
