<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    protected $table = 'menu';
    use SoftDeletes;

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id', 'id')->where('status', 1)->orderBy('sort_order');
    }
}
