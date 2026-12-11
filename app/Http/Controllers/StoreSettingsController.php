<?php
namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class StoreSettingsController extends Controller {
 public function edit(){return view('sales.settings',['setting'=>Setting::first()??new Setting]);}
 public function update(Request $r){$v=$r->validate(['store_name'=>'required|string|max:255','tagline'=>'required|string|max:255','address'=>'nullable|string|max:2000','phone'=>'nullable|string|max:255','email'=>'nullable|email|max:255','receipt_footer'=>'required|string|max:2000','logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048','qris_image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);$s=Setting::first()??new Setting;foreach(['logo','qris_image'] as $k){unset($v[$k]);if($r->hasFile($k)){$v[$k]=$r->file($k)->store('settings','public');}}$s->fill($v)->save();return back()->with('success','Pengaturan tersimpan.');}
}
