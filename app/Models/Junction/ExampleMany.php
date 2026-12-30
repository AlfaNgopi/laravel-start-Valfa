<?php

namespace App\Models\Junction;

use Illuminate\Database\Eloquent\Model;

class ExampleMany extends Model
{
    protected $table = 'example_manys';
    protected $fillable = ['example_model_id', 'many_id'];
}
