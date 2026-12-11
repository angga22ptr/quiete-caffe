<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::table('transactions',function(Blueprint $t){$t->string('payment_method',32)->default('cash')->change();$t->string('payment_reference')->nullable();});Schema::table('settings',fn(Blueprint $t)=>$t->string('qris_image')->nullable());}
 public function down():void {throw new \RuntimeException('Rollback pembayaran tidak aman jika metode baru sudah digunakan.');}
};
