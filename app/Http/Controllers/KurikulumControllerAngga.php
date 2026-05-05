<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class KurikulumControllerAngga extends Controller {
    public function index() {
        $data = DB::table('t_kurikulum_angga')->get();
        return view('kurikulum_angga', ['kurikulum' => $data]);
    }
}