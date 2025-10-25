<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Resolution extends Model
{
    protected $fillable = [
        'resolution_number',
        'title',
        'description',
        'author',
        'date_filed',
        'date_approved',
        'status',
        'pdf_file_path',
        'pdf_original_name',
        'pdf_file_size',
        'category_id',
        'tags',
        'notes'
    ];

    protected $casts = [
        'date_filed' => 'date',
        'date_approved' => 'date',
        'tags' => 'array',
        'pdf_file_size' => 'integer'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getPdfUrlAttribute(): ?string
    {
        if ($this->pdf_file_path) {
            return Storage::url($this->pdf_file_path);
        }
        return null;
    }

    public function getFormattedFileSizeAttribute(): string
    {
        if (!$this->pdf_file_size) {
            return 'Unknown';
        }
        
        $bytes = $this->pdf_file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes >= 1024 && $i < 3; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
}
