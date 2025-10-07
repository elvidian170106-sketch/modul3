<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller{
    public function form() {
        return view('form');
    }

    public function proses(Request $request) {
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');

        return view('hasil', compact('nama', 'umur', 'alamat'));
    }
    public function daftartamu() {

        return view('daftartamu');
    }

    public function hasiltamu(Request $request) {
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');
        $durasi = $request->input('durasi');

        return view ('hasiltamu', compact('nama', 'umur', 'alamat', 'durasi'
    ));
    }
}


