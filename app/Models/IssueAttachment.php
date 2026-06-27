<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class IssueAttachment extends Model
{
    protected $table = 'issue_attachments';
    protected $primaryKey = 'attachment_id';
    public $timestamps = false;

    protected $fillable = [
        'issue_id',
        'uploaded_by',
        'file_name',
        'file_path',
        'file_type',
        'uploaded_at'
    ];

    public function issue()
    {
        return $this->belongsTo(Issue::class, 'issue_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isImage(): bool
    {
        $type = strtolower($this->file_type ?? '');

        if (strpos($type, 'image/') === 0) {
            return true;
        }

        $extension = strtolower(pathinfo($this->file_name ?? '', PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']);
    }

    public function getPublicUrl(): string
    {
        if (empty($this->file_path)) {
            return '';
        }

        return Storage::disk('public')->exists($this->file_path)
            ? Storage::url($this->file_path)
            : '';
    }
}