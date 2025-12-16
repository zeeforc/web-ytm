<?php

namespace App\Http\Controllers;

use App\Models\Ppdb;

class PpdbController extends Controller
{
    public function index()
    {
        $ppdbs = cache()->remember('ppdb', now()->addMinutes(10), function () {
            return Ppdb::query()
                ->select(['id', 'ppdb_image'])
                ->orderBy('id', 'asc')   // pertama ditambahkan tampil paling atas
                ->get();
        });

        return view('ppdb', compact('ppdbs'));
    }
}
