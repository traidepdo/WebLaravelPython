<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Product;

class Categories extends Model
{
    protected $fillable = ['parent_id','name','slug','image','description','is_active'];

    public function parent() :BelongsTo{
        return $this->belongsTo(Categories::class,'parent_id');
    }
    public function children(): HasMany{
        return $this->hasMany(Categories::class,'parent_id');
    }
    public function product(): HasMany{
    return $this->hasMany(Product::class,'product_id');
    }
    public function products(): HasMany{
        return $this->hasMany(Product::class, 'category_id');
    }
}
