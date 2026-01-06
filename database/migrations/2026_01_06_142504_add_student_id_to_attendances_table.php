<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            // JIKA student_name ADA, HAPUS (biar tidak bentrok)
            if (Schema::hasColumn('attendances', 'student_name')) {
                $table->dropColumn('student_name');
            }

            // TAMBAH student_id
            $table->unsignedBigInteger('student_id')->after('id');

            // FOREIGN KEY
            $table->foreign('student_id')
                ->references('id')
                ->on('students')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropColumn('student_id');
        });
    }
};
