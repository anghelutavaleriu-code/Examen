<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bock extends Model
{
    protected $table = "bocks";
    protected $fillable = [
        "id", "title", "author", "year", "description", "created_at"
    ];
}
