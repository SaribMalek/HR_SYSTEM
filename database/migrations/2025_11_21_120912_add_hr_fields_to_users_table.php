<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->unique()->nullable()->after('id');
            $table->string('pin_code')->nullable()->after('password');
            $table->string('qr_code')->unique()->nullable()->after('pin_code');
            $table->foreignId('role_id')->nullable()->constrained()->after('qr_code');
            $table->foreignId('department_id')->nullable()->constrained()->after('role_id');
            $table->string('position')->nullable()->after('department_id');
            $table->date('joining_date')->nullable()->after('position');
            $table->decimal('salary', 10, 2)->nullable()->after('joining_date');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->after('salary');
            $table->string('phone')->nullable()->after('status');
            $table->text('address')->nullable()->after('phone');
            $table->string('profile_photo')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'employee_id', 'pin_code', 'qr_code', 'role_id', 'department_id',
                'position', 'joining_date', 'salary', 'status', 'phone', 'address', 'profile_photo'
            ]);
        });
    }
};
