<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class KelasControllerAngga extends Controller {
    public function index() {
        $data = DB::table('t_kelas_angga')->get();
        return view('kelas_angga', ['kelas' => $data]);
    }
}