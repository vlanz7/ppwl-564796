<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $table = 'about_pages';
    protected $fillable = ['judul', 'paragraf_1', 'paragraf_2', 'poin'];
}
