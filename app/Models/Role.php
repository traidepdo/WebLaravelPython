<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Role extends Model
{
    protected $fillable = ["name"];
    public function users(): BelongsToMany{
        return $this->belongsToMany(User::class, 'user_role');
    }
    public function permission(): BelongsToMany{
        return $this->belongsToMany(Permission::class);
    }
}
