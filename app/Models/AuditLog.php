<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'table_name',
        'action_type',
        'old_data',
        'new_data',
        'executed_by'
    ];

    protected function casts(): array
    {
        return [
            'old_data' => 'array',
            'new_data' => 'array',
        ];
    }

    public function usuario(){
        return $this->belongsTo(User::class, 'executed_by');
    }
}
