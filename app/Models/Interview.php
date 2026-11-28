<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Application;

class Interview extends Model
{
    use HasFactory;

    protected $table = 'interviews';

    protected $primaryKey = 'interview_id';

    protected $fillable = [
        'application_id',
        'interview_date',
        'interview_time',
        'interview_mode',
        'interview_link',
        'interview_status',
        'remarks',
        'candidate_response',
        'candidate_notes',
        'responded_at',
    ];
    
    protected $attributes = [
        'interview_status' => 'Scheduled',
        'candidate_response' => 'Pending',
    ];
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }
}