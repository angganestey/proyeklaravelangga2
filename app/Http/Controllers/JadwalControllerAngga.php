<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class JadwalControllerAngga extends Controller {
    public function index() {
        $data = DB::table('t_jadwal_angga')->get();
        return view('jadwal_angga', ['jadwal' => $data]);
    }
}