<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('attendances', function (Blueprint $table) {
        $table->string('student_name')->after('id');
        $table->dropColumn('student_id');
    });
}
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
