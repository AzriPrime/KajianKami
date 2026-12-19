<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController
{
    public function index(): View
    {
        return view('super.categories.index', ['categories' => Category::orderBy('name')->paginate(15)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $input = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $this->ensureUnique($input['name']);
        (new Category())->forceFill([
            'name' => trim($input['name']),
            'slug' => Str::slug($input['name']).'-'.Str::lower(Str::random(6)),
            'is_active' => true,
        ])->save();

        return redirect()->route('super.categories.index')->with('status', 'Kategori dibuat.');
    }

    public function update(Request $request, int $category): RedirectResponse
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($category, $input): void {
            $model = Category::lockForUpdate()->findOrFail($category);
            $this->ensureUnique($input['name'], $model->id);
            $model->forceFill(['name' => trim($input['name']), 'is_active' => $input['is_active']])->save();
        });

        return redirect()->route('super.categories.index')->with('status', 'Kategori diperbarui.');
    }

    private function ensureUnique(string $name, ?int $except = null): void
    {
        $exists = Category::whereRaw('lower(name) = lower(?)', [trim($name)])
            ->when($except, fn ($query) => $query->whereKeyNot($except))
            ->exists();
        if ($exists) {
            throw ValidationException::withMessages(['name' => 'Nama kategori sudah digunakan.']);
        }
    }
}
