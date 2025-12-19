<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        //update perbaikan search harga beli
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin);
        if (!empty($hargamax)) $data_search = $data_search->where('harga_beli', '<=', $hargamax);
        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new MasterItem();
            $item->categories = collect();
        } else {
            $item = MasterItem::with('categories')->findOrFail($id);
        }

        return view('master_items.form.index', [
            'item' => $item,
            'method' => $method,
            'categories' => Category::all()
        ]);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method === 'new') {
            $data_item = new MasterItem();
            $kode = MasterItem::count() + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }
        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->storeAs('master_items', $imageName, 'public');
            $data_item->image = $imageName;
        }

        $data_item->save();

        if ($request->has('categories')) {
            $data_item->categories()->sync($request->categories);
        } else {
            $data_item->categories()->sync([]);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }
    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }

    public function download()
    {
        return response()->streamDownload(function () {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No',
                'Nama Kategori',
                'Nama Items',
                'Nama Supplier',
                'Harga',
                'Laba',
                'Harga Jual'
            ]);

            $no = 1;

            \App\Models\MasterItem::with('categories')
                ->chunk(100, function ($items) use (&$no, $handle) {

                    foreach ($items as $item) {
                        fputcsv($handle, [
                            $no++,
                            $item->categories
                                ->pluck('nama')   // ganti jika kolom kategori beda
                                ->implode(', '),
                            $item->nama,
                            $item->supplier,
                            $item->harga_beli,
                            $item->laba,
                            $item->harga_jual,
                        ]);
                    }

                });

            fclose($handle);

        }, 'master_items.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

}
