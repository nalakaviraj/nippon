<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use GlobalStatus;

    protected $guarded = ['id'];

    protected $casts = [
        'meta_keywords' => 'array',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function offers()
    {
        return $this->belongsToMany(Offer::class, 'offer_category');
    }

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_category');
    }

    public function parent()
    {
        return $this->belongsTo(static::class, 'parent_id')->with('parent');
    }

    public function subcategories()
    {
        return $this->hasMany(static::class, 'parent_id');
    }

    public function allSubcategories()
    {
        return $this->subcategories()->with('allSubcategories');
    }

    public function categoryImage()
    {
        return getImage(getFilePath('category') . '/' . $this->image);
    }

    public function categoryIcon()
    {
        return $this->categoryThumb();
    }

    public function categoryThumb()
    {
        $thumbPath = getFilePath('categoryThumb') . '/' . $this->icon;

        if ($this->icon && file_exists($thumbPath)) {
            return getImage($thumbPath);
        }

        return $this->categoryImage();
    }
    public function getSeoImageAttribute()
    {
        return $this->categoryImage();
    }

    public function getSeoImageSizeAttribute()
    {
        return getFileSize('category');
    }

    public function scopeActive($query)
    {
        return $query->where('status', Status::ENABLE);
    }

    public function scopeShowInNavbar($query)
    {
        return $query->where('show_in_navbar', Status::YES);
    }

    public function scopeIsParent($query)
    {
        return $query->whereNull('parent_id');
    }

    public function allParents()
    {
        $parents = collect();
        $current = $this;

        while ($current->parent) {
            $parents->push($current->parent);
            $current = $current->parent;
        }

        return $parents->reverse();
    }
}
