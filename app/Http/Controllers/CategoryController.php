<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:income,expense'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        auth()->user()->categories()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'color' => $validated['color'] ?: ($validated['type'] === 'income' ? '#0D9488' : '#F43F5E'),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        try {
            $category->delete();
        } catch (QueryException) {
            return back()->with('error', 'Kategori ini masih dipakai transaksi dan tidak bisa dihapus.');
        }

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}