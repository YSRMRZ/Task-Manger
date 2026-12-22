<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = ['title','description','priority','user_id'];
    protected $guarded =['id'];
    protected $table = 'tasks';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function Categories()
    {
        return $this->belongsToMany(Category::class, 'category_task');
    }

    public function favoriteByUser()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
