<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('concerns',function(Blueprint $t){$t->id();$t->string('reference_no')->unique();$t->string('resident_name');$t->string('contact_number')->nullable();$t->string('barangay');$t->string('category');$t->text('description');$t->string('location')->nullable();$t->enum('priority',['Low','Medium','High','Urgent'])->default('Medium');$t->enum('status',['Pending','In Review','Resolved','Rejected'])->default('Pending');$t->string('assigned_to')->nullable();$t->text('remarks')->nullable();$t->timestamps();});}
 public function down():void {Schema::dropIfExists('concerns');}
};
