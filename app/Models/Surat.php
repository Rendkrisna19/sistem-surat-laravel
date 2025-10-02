<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surat extends Model
{
    protected $table = 'surat';
    

    protected $fillable = [
        'tracking_code','first_name','middle_name','last_name','gender','email','hp','instansi',
        'perihal','jenis','tanggal_surat','isi','status','tujuan_awal'
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public function files(): HasMany {
        return $this->hasMany(SuratFile::class);
    }

    public function logs(): HasMany {
        return $this->hasMany(SuratStatusLog::class)->latest();
    }

    public function getApplicantNameAttribute(): string {
        return trim($this->first_name.' '.($this->middle_name ? $this->middle_name.' ' : '').$this->last_name);
    }
}
