<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerseDay extends Model
{
    protected $table = 'verse_days';

    protected $fillable = ['verse_ref', 'shown_on', 'translation', 'carried', 'audience', 'gloss'];

    protected $casts = ['shown_on' => 'date', 'carried' => 'boolean'];
}
