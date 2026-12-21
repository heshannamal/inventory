<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturnProof extends Model
{
    protected $fillable = [
        'order_return_id',
        'uploaded_by',
        'original_name',
        'mime_type',
        'file_size',
        'disk',
        'path',
        'caption',
    ];

    protected $casts = [
        'order_return_id' => 'integer',
        'uploaded_by' => 'integer',
        'file_size' => 'integer',
    ];

    public function orderReturn()
    {
        return $this->belongsTo(OrderReturn::class, 'order_return_id');
    }

    public function uploadedByUser()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isImage(): bool
    {
        return str_starts_with(strtolower((string) $this->mime_type), 'image/');
    }

    public function formattedSize(): string
    {
        $bytes = max(0, (int) $this->file_size);

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }
}
