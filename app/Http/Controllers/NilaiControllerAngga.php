<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class NilaiControllerAngga extends Controller {
    public function index() {
        $data = DB::table('t_nilai_angga')->get();
        return view('nilai_angga', ['nilai' => $data]);
    }
}