<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.form');
    }

    public function store(Request $request)
    {
        Category::create($request->only('kode','nama'));
        return redirect()->route('categories.index');
    }

    public function show($id)
    {
        $category = Category::with('masterItems')->findOrFail($id);
        return view('categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.form', compact('category'));
    }

    public function update(Request $request, $id)
    {
        Category::findOrFail($id)->update($request->only('kode','nama'));
        return redirect()->route('categories.index');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->route('categories.index');
    }
    public function printPdf($id)
    {
        $category = Category::with('masterItems')->findOrFail($id);

        $pdf = Pdf::loadView('categories.print', [
            'category' => $category,
            'printed_at' => now()
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'Kategori_'.$category->kode.'_'.now()->format('Ymd_His').'.pdf'
        );
    }
}
