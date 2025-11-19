<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{

   
        //private $users =[
        //['username' => 'admin',
        //'password' => 'admin123',
        //'nama' => 'admin',
        //],
          //[
           //'username' => 'user',
          //'password' => 'user123',
          //'nama' => 'nama lengkap',
        //],
     // ];

      public function index() {
       return view('login'); 
    }
      public function admin() {
       return view('admin'); 
    }
      public function pembayaran() {
       return view('pembayaran'); 
    }
      public function pengeluaran() {
       return view('pengeluaran'); 
    }
      public function inventaris() {
       return view('inventaris'); 
    }
         public function siswa() {
       return view('siswa'); 
    }
         public function tambah() {
       return view('tambah'); 
    }
         public function guru() {
       return view('guru'); 
    }
         public function user() {
       return view('Appuser'); 
    }

             public function sejarah() {
       return view('usersejarah'); 
    }
             public function visimisi() {
       return view('uservisimisi'); 
    }
   
             public function siswauser() {
       return view('siswauser'); 
    }
   
   
             public function guruuser() {
       return view('guruuser'); 
    }
   
             public function pembayaranuser() {
       return view('pembayaranuser'); 
    }
   
             public function pengeluaranuser() {
       return view('pengeluaranuser'); 
    }
   
             public function inventarisuser() {
       return view('inventarisuser'); 
    }
   
   
             public function selengkapnyauser() {
       return view('selengkapnyauser'); 
    }
   
      
   
     private function getUser(): array{
      return [
        ['username' => 'admin',
        'password' => '$2y$12$gJ98pnjjp5fpA9M9lNzlpOFv.tTmp5JdlBm1b3tK4GRTHayWJT5pW',
        'nama' => 'admin',
        ],
        [
          'username' => 'user',
          'password' => '$2y$12$ALscyKVYeNoSuDjrtJZd4ujb3zXQfFRld0Rx0hTo7F9KwotMjwOmi',
          'nama' => 'nama lengkap',
        ],
      ];
      
    }

    //login untuk memproses login
    public function login(Request $request){
      $auth = $request->only ('username','password');
      //mengambil nilai user dan password
      foreach($this->getUser()as $user){
        //cek user/password sesuai,lanjut ke halaman dashboard
        if ($user['username'] == $auth['username']
        && Hash::check($auth['password'],$user['password'])
        ){
          Session::put('user',$user);
          return redirect()->route('admin');
      }
    }
    //pesan jika user/password salah
    return back()->withError(['error'=>'username atau Password Salah']);

     }
     public function dashboard(){
      //cek session apakah ada data yang masuk atau tidak
      if (!Session::has('user')){
        return view('login');
      }
      $user = Session::get('user');
      return view('admin', compact('user'));
     }

     //logout dan pindah ke halaman login
     public function logout(){
      Session::forget('user');
      return redirect()->route('login');
     }
     
      public function create()
      {
        return view('tambah');
     }

        }



    
      
