<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class IssueComment extends Model
{
    protected $table = 'issue_comments';
    protected $primaryKey = 'comment_id';
    public $timestamps = false;

    protected $fillable = [
        'issue_id',
        'user_id',
        'comment_text',
        'created_at'
    ];
}