<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ProfileController extends Controller {
 public function edit(){return view('sales.profile',['user'=>auth()->user()]);}
 public function update(Request $r){$u=auth()->user();$v=$r->validate(['name'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('users')->ignore($u->id)],'current_password'=>'required|current_password','password'=>'nullable|string|min:8|max:72|confirmed']);unset($v['current_password']);if(empty($v['password']))unset($v['password']);else $u->remember_token=null;if($u->email!==$v['email'])$u->email_verified_at=null;$u->update($v);return back()->with('success','Profil diperbarui.');}
}
