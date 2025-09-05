<?php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class Ads extends Model{
        use HasFactory;
        protected $fillable = ['title', 'description', 'price', 'location', 'category_id', 'user_id', 'image','image2','image3'];

        public function User(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function Category(): BelongsTo
        {
            return $this->belongsTo(Category::class);
        }

        public function searchByCategory($query, $categoryId)
        {
            return $query->where('category_id', $categoryId);
        }

        public static function search($query, $search)
        {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        public function searchPriceBetween($query, $min, $max)
        {
            return $query->whereBetween('price', [$min, $max]);
        }

        public function searchByLocation($query, $location)
        {
            return $query->where('location', 'like', "%{$location}%");
        }
    }
