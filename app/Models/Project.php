<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'project_id';
    public $timestamps = false;

    protected $fillable = [
        'project_name',
        'project_code',
        'description',
        'start_date',
        'end_date',
        'status',
        'created_by',
        'created_at'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}