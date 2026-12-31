<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'price',
        'stock',
        'status'
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function tag(string $name): void
    {
        $tag = Tag::firstOrCreate(['name' => Str::lower(Str::squish($name))]);

        $this->tags()->attach($tag);
    }

    public function addTags(Array $validatedData): void
    {
        if (empty($validatedData['tags']) == false)
        {
            $uniqueTags = [];

            foreach (explode(' ' , $validatedData['tags']) as $tag)
            {
                $cleanTag = trim($tag);

                if ($cleanTag == '') continue;

                if (isset($uniqueTags[$cleanTag]) == false)
                {
                    $uniqueTags[$cleanTag] = true;

                    $this->tag($cleanTag);
                }
            }
        }
    }
}
