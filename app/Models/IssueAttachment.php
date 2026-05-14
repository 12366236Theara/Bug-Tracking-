<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}