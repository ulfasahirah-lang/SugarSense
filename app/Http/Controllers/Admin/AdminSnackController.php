<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Snack;
use Illuminate\Http\Request;

class AdminSnackController extends Controller
{
    public function index(Request $request)
    {
        $snacks = Snack::when($request->search, fn($q) => $q->search($request->search))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.snacks.index', compact('snacks'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get(['id', 'name', 'icon']);
        return view('admin.snacks.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateSnack($request);
        Snack::create($data);
        return redirect()->route('admin.snacks.index')->with('success', 'Snack berhasil ditambahkan!');
    }

    public function edit(Snack $snack)
    {
        $categories = Category::active()->orderBy('name')->get(['id', 'name', 'icon']);
        return view('admin.snacks.form', compact('snack', 'categories'));
    }

    public function update(Request $request, Snack $snack)
    {
        $data = $this->validateSnack($request, $snack->id);
        $snack->update($data);
        return redirect()->route('admin.snacks.index')->with('success', 'Snack berhasil diperbarui!');
    }

    public function destroy(Snack $snack)
    {
        $snack->delete();
        return back()->with('success', 'Snack berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt']]);

        $file = $request->file('file');
        $rows = array_map('str_getcsv', file($file->getPathname()));
        $header = array_shift($rows);

        $count = 0;
        foreach ($rows as $row) {
            $data = array_combine($header, $row);
            if (!empty($data['name'])) {
                Snack::updateOrCreate(
                    ['name' => $data['name'], 'brand' => $data['brand'] ?? null],
                    [
                        'category'        => $data['category'] ?? 'Lainnya',
                        'category_id'     => \App\Models\Category::where('name', $data['category'] ?? 'Lainnya')->value('id'),
                        'sugar_per_100g'  => $data['sugar_per_100g'] ?? 0,
                        'calories_per_100g' => $data['calories_per_100g'] ?? 0,
                        'serving_size_g'  => $data['serving_size_g'] ?? 30,
                        'is_active'       => true,
                    ]
                );
                $count++;
            }
        }

        return back()->with('success', "{$count} snack berhasil diimport!");
    }

    private function validateSnack(Request $request, ?int $exceptId = null): array
    {
        return $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'brand'             => ['nullable', 'string', 'max:255'],
            'category'          => ['required', 'string', 'max:100'],
            'category_id'       => ['nullable', 'exists:categories,id'],
            'sugar_per_100g'    => ['required', 'numeric', 'min:0', 'max:100'],
            'calories_per_100g' => ['required', 'numeric', 'min:0'],
            'serving_size_g'    => ['required', 'numeric', 'min:1'],
            'description'       => ['nullable', 'string'],
            'ingredients'       => ['nullable', 'string'],
            'is_active'         => ['boolean'],
        ]);
    }
}
