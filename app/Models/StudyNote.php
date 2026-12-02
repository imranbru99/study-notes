<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyNote extends Model
{
    protected $table = 'study_notes';

    protected $fillable = ['subject', 'source_page', 'note', 'can_teach'];

    protected $casts = ['can_teach' => 'boolean'];
}
