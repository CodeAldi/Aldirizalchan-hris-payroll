<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\User;
use App\Models\Wiraniaga;
use App\Enums\RoleWiraniaga;
use Illuminate\Http\Request;

class WiraniagaController extends Controller
{
    function index() {
        $wiraniaga = Wiraniaga::all();
        return view('wiraniaga.index',[
            'wiraniaga'=> $wiraniaga,
            'jabatan' => RoleWiraniaga::cases(),
        ]);
    }
    function store(Request $request) {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required',
        ]);
        $user = new User();
        $user->name = $request->nama;
        $user->email= $request->email;
        $user->password= bcrypt('1234567890');
        $user->save();
        $wiraniaga = new Wiraniaga();
        $wiraniaga->user_id = $user->id;
        $wiraniaga->nama = $user->name;
        $wiraniaga->jabatan = $request->jabatan;
        $wiraniaga->status = '';
        $wiraniaga->save();
        return back();
    }
    function gaji() {
        $gaji = Gaji::all();
        return view('wiraniaga.gaji',[
            'gaji'=>$gaji
        ]);
    }
}
