<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Snack;
use Illuminate\Http\Request;

class SnackController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::active()->orderBy('name')->pluck('name');

        $snacks = Snack::active()
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->risk, function ($q) use ($request) {
                match ($request->risk) {
                    'low'    => $q->where('sugar_per_100g', '<=', 5),
                    'medium' => $q->whereBetween('sugar_per_100g', [5.01, 15]),
                    'high'   => $q->where('sugar_per_100g', '>', 15),
                    default  => null,
                };
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('snacks.index', compact('snacks', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $snacks = Snack::active()
            ->search($query)
            ->limit(8)
            ->get(['id', 'name', 'brand', 'sugar_per_100g', 'serving_size_g', 'category']);

        return response()->json($snacks->map(function ($snack) {
            return [
                'id'              => $snack->id,
                'name'            => $snack->name,
                'brand'           => $snack->brand,
                'sugar_per_100g'  => $snack->sugar_per_100g,
                'serving_size_g'  => $snack->serving_size_g,
                'category'        => $snack->category,
                'risk_level'      => $snack->risk_level,
                'risk_label'      => $snack->risk_label,
                'risk_color'      => $snack->risk_color,
            ];
        }));
    }

    public function show(Snack $snack)
    {
        // Similar snacks from same category
        $similar = Snack::active()
            ->where('category', $snack->category)
            ->where('id', '!=', $snack->id)
            ->limit(4)
            ->get();

        return view('snacks.show', compact('snack', 'similar'));
    }
}
