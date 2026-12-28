<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['badge', 'highlight', 'button_label', 'title', 'description', 'image_path', 'link', 'sort_order', 'is_active'];

    public function imageUrl(): string
    {
        return $this->image_path === 'defaults/merchandise-banner.webp'
            ? asset('images/merchandise-banner.webp') : asset('storage/'.$this->image_path);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
