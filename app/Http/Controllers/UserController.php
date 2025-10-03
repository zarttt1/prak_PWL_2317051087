<?php

namespace App\Http\Controllers;

use app\models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public $userModel;
    public $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function create(){
        $KelasModel = new kelas();
        $kelas = $KelasModel->getKelas();
        $data = [
            'title' => 'create User',
            'kelas' => $kelas,
        ];
        return view('user.create', $data);
    }

    public function store(Request $request){
        $this->userModel->create([
            'nama' => $request -> input('nama'),
            'nim' => $request -> input('nim'),
            'kelas_id' => $request -> input('kelas_id'),
        ]);
    }
    public function index(){
        $data = [
            'title' => 'list user',
            'user' => $this->userModel->getUser(),
        ];
        return view('list.user', $data);
    }
}
