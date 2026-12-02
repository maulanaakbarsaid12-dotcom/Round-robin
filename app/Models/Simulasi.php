<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simulasi extends Model
{
    protected $table = 'simulasis';

    protected $fillable = ['quantum', 'proses', 'hasil', 'rata_tat', 'rata_wt', 'total_waktu'];

    protected function casts(): array
    {
        return [
            'proses' => 'array',
            'hasil' => 'array',
            'rata_tat' => 'float',
            'rata_wt' => 'float',
        ];
    }
}