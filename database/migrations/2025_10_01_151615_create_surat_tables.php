<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            // tracking & pengaju
            $table->string('tracking_code', 20)->unique();
            $table->string('first_name', 60);
            $table->string('middle_name', 60)->nullable();
            $table->string('last_name', 60);
            $table->enum('gender', ['Male','Female']);
            $table->string('email', 140);
            $table->string('hp', 30)->nullable();
            $table->string('instansi', 120)->nullable();

            $table->string('email_approval_token', 64)->nullable()->index();
            $table->timestamp('email_approval_expires_at')->nullable();
            $table->timestamp('email_approval_used_at')->nullable();

            // isi surat
            $table->string('perihal', 160)->nullable();
            $table->enum('jenis', ['Permohonan','Keuangan','Akademik','Umum'])->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->text('isi')->nullable();



            // status alur
            $table->enum('status', [
                'SUBMITTED',          // baru masuk
                'FINANCE_REVIEW',
                'ACADEMIC_REVIEW',
                'ADMINISTRASI_FINAL',
                'REJECTED',
                'COMPLETED',
            ])->default('SUBMITTED');

            

            // optional tujuan awal (kalau mau dipakai)
            $table->enum('tujuan_awal', ['FINANCE','ACADEMIC','ADMINISTRASI'])->nullable();

            $table->timestamps();
        });

        Schema::create('surat_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_id')->constrained('surat')->cascadeOnDelete();
            $table->string('path');            // storage path
            $table->string('original_name');   // nama asli
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable(); // bytes
            $table->timestamps();
        });

        Schema::create('surat_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_id')->constrained('surat')->cascadeOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->foreignId('by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('surat_status_logs');
        Schema::dropIfExists('surat_files');
        Schema::dropIfExists('surat');
    }
};
