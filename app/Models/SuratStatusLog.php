<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratStatusLog extends Model
{
    protected $fillable = ['surat_id','from_status','to_status','by_user_id','note'];

    public function surat(): BelongsTo {
        return $this->belongsTo(Surat::class);
    }
    // app/Models/SuratStatusLog.php
public function user() 
{ 
    return $this->belongsTo(\App\Models\User::class, 'by_user_id'); }

}
