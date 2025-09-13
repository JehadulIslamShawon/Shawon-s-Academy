<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
      use HasFactory;

    protected $fillable = ['module_title_id', 'content_title', 'content_description', 'pdf', 'word', 'video'];

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_title_id');
    }
}
