<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;
    //
    // protected $fillable = ['title', 'slug', 'author_id','category_id', 'body'];
    protected $guarded = ['id'];

    protected $with = ['author', 'category'];
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    #[Scope]
    public function filter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%');
        });

        //dari youtube untuk category filter
        // $query->when($filters['category'] ?? false, function($query, $search){
        //     return $query->whereHas('category', fn($query) => $query->where('slug', $search) );
        // });
        //yang diatas diubah menjadi arrow function seperti dibawah ini
        $query->when($filters['category'] ?? false,  fn($query, $category) => $query->whereHas('category', fn($query) => $query->where('slug', $category)));
        $query->when($filters['author'] ?? false,  fn($query, $author) => $query->whereHas('author', fn($query) => $query->where('username', $author)));


    }
}
