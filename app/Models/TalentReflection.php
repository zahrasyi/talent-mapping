<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TalentReflection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'talent_result_id',
        'r1', 'r2', 'r3', 'r4', 'r5',
        'r6', 'r7', 'r8', 'r9', 'r10',
        'total_skor',
        'catatan_komitmen',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function talentResult()
    {
        return $this->belongsTo(TalentResult::class);
    }
}