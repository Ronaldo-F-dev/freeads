<?php
namespace App\Http\Controllers;

use App\Models\Ads;
use Illuminate\Http\Request;
use App\Models\Category;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = Ads::query();

        if ($request->filled('annonce')) {
            $query->where('title', 'like', '%' . $request->annonce . '%')
                ->orWhere('description', 'like', '%' . $request->annonce . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('address')) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('sortBy')) {
            switch ($request->sortBy) {
                case 'Date(Décroissant)':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'Date(Croissant)':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'Titre A-Z':
                    $query->orderBy('title', 'asc');
                    break;
                case 'Titre Z-A':
                    $query->orderBy('title', 'desc');
                    break;
                case 'Prix(Croissant)':
                    $query->orderBy('price', 'asc');
                    break;
                case 'Prix(Décroissant)':
                    $query->orderBy('price', 'desc');
                    break;
            }
        }

        $ads = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('ads')->get();
        return view('index', compact('ads', 'categories'));
    }
}
