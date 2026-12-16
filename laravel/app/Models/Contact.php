<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['fio', 'email', 'subject', 'text', 'file_path'])]
class Contact extends Model
{
    public $timestamps = false;
}
