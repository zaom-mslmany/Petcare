<?php  
  
use Illuminate\Database\Migrations\Migration;  
use Illuminate\Database\Schema\Blueprint;  
use Illuminate\Support\Facades\Schema;  
  
return new class extends Migration  
{  
    public function up(): void  
    {  
        Schema::table('appointments', function (Blueprint $table) {  
            $table->string('owner_name');  
            $table->string('owner_phone');  
            $table->string('owner_email')->nullable();  
        });  
    }  
  
    public function down(): void  
    {  
        Schema::table('appointments', function (Blueprint $table) {  
            $table->dropColumn([  
                'owner_name',  
                'owner_phone',  
                'owner_email'  
            ]);  
        });  
    }  
};