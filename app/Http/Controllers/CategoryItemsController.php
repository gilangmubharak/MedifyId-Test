<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CategoryItemsController extends Controller
{
    public function index()
    {
        return view('category_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $dataSearch = CategoryItem::query();

        if (!empty($kode)) $dataSearch = $dataSearch->where('kode', 'LIKE', '%' . $kode . '%');
        if (!empty($nama)) $dataSearch = $dataSearch->where('nama', 'LIKE', '%' . $nama . '%');

        $dataSearch = $dataSearch->select('kode', 'nama')->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $dataSearch
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $category = null;
        } else {
            $category = CategoryItem::find($id);
        }

        return view('category_items.form.index', [
            'category' => $category,
            'method' => $method
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'kode' => 'required|string|max:255|unique:category_items,kode,' . ($id ?: 'NULL') . ',id,deleted_at,NULL',
            'nama' => 'required|string|max:255'
        ]);

        if ($method == 'new') {
            $dataCategory = new CategoryItem;
        } else {
            $dataCategory = CategoryItem::find($id);
        }

        $dataCategory->kode = $request->kode;
        $dataCategory->nama = $request->nama;
        $dataCategory->save();

        return redirect('kategori-items');
    }

    public function singleView($kode)
    {
        $category = CategoryItem::where('kode', $kode)->with('masterItems')->firstOrFail();

        return view('category_items.single.index', [
            'data' => $category
        ]);
    }

    public function delete($id)
    {
        $category = CategoryItem::find($id);
        $category->masterItems()->detach();
        $category->delete();

        return redirect('kategori-items');
    }

    public function printPdf($kode)
    {
        $category = CategoryItem::where('kode', $kode)->with('masterItems')->firstOrFail();

        $pdf = Pdf::loadView('category_items.single.pdf', [
            'data' => $category,
            'printed_at' => now()->format('d-m-Y H:i:s')
        ])->setPaper('a4', 'portrait');

        return $pdf->download('kategori-items-' . $category->kode . '.pdf');
    }
}
