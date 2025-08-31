<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tuition_posts', function (Blueprint $table) {
        $table->enum('status', ['open', 'closed', 'active', 'inactive', 'completed'])->default('open')->change();
    });
}

public function down()
{
    Schema::table('tuition_posts', function (Blueprint $table) {
        $table->enum('status', ['active', 'inactive', 'completed'])->default('active')->change();
    });
}
};
