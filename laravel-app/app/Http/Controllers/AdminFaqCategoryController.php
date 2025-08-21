<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use Illuminate\Http\Request;

class AdminFaqCategoryController extends Controller
{
    public function index()
    {
        $categories = FaqCategory::orderBy('name')->paginate(15);
        return view('admin.faq_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.faq_categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:faq_categories,name',
        ]);

        FaqCategory::create($data);
        return redirect()->route('admin.faq-categories.index')->with('status', 'Categorie toegevoegd');
    }

    public function edit(FaqCategory $faq_category)
    {
        return view('admin.faq_categories.edit', ['category' => $faq_category]);
    }

    public function update(Request $request, FaqCategory $faq_category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:faq_categories,name,'.$faq_category->id,
        ]);

        $faq_category->update($data);
        return redirect()->route('admin.faq-categories.index')->with('status', 'Categorie bijgewerkt');
    }

    public function destroy(FaqCategory $faq_category)
    {
        $faq_category->delete();
        return back()->with('status', 'Categorie verwijderd');
    }
}
