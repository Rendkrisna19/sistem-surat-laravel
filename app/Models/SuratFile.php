<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratFile extends Model
{
    protected $fillable = ['surat_id','path','original_name','mime','size'];

    public function surat(): BelongsTo {
        return $this->belongsTo(Surat::class);
    }
}
