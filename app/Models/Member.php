<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [

        'user_id',

        'membership_no',

        'phone',

        'address',

        'status'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function borrows()
{
    return $this->hasMany(Borrow::class);
}
}