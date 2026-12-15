<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('Active')->index();
            $table->timestamps();
        });

        Schema::create('source_of_funds', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('Active')->index();
            $table->timestamps();
        });

        Schema::create('classifications', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('Active')->index();
            $table->timestamps();
        });

        Schema::create('beneficiary_applications', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->string('gender', 50);
            $table->date('birthdate');
            $table->string('contact_number', 30);
            $table->string('email')->nullable();
            $table->string('barangay')->index();
            $table->string('address', 500);
            $table->foreignId('classification_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->unsignedInteger('household_size')->default(1);
            $table->string('employment_status')->nullable();
            $table->string('civil_status')->nullable();
            $table->text('reason_for_assistance');
            $table->string('supporting_document')->nullable();
            $table->string('status')->default('Pending')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('master_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_application_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('full_name')->index();
            $table->string('barangay')->index();
            $table->foreignId('classification_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->unsignedInteger('household_size')->default(1);
            $table->string('employment_status')->nullable();
            $table->decimal('socio_economic_score', 8, 2)->nullable();
            $table->decimal('ai_priority_score', 8, 2)->nullable();
            $table->string('approval_status')->default('Approved')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('allotments', function (Blueprint $table) {
            $table->id();
            $table->string('project_name')->index();
            $table->text('description')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('source_of_fund_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('budget', 14, 2);
            $table->unsignedInteger('number_of_beneficiaries');
            $table->string('status')->default('Active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('allotment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('master_list_id')->constrained()->cascadeOnDelete();
            $table->foreignId('beneficiary_application_id')->constrained()->cascadeOnDelete();
            $table->decimal('share_amount', 12, 2)->default(0);
            $table->decimal('priority_score', 8, 2)->nullable();
            $table->string('status')->default('Endorsed')->index();
            $table->timestamps();
            $table->unique(['allotment_id', 'master_list_id']);
        });

        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')->constrained()->cascadeOnDelete();
            $table->foreignId('allotment_id')->constrained()->cascadeOnDelete();
            $table->string('release_status')->default('Pending')->index();
            $table->decimal('released_amount', 12, 2)->default(0);
            $table->timestamp('released_at')->nullable();
            $table->foreignId('released_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action')->index();
            $table->text('description');
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('database_name');
            $table->unsignedBigInteger('file_size')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('backups');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('distributions');
        Schema::dropIfExists('beneficiaries');
        Schema::dropIfExists('allotments');
        Schema::dropIfExists('master_lists');
        Schema::dropIfExists('beneficiary_applications');
        Schema::dropIfExists('classifications');
        Schema::dropIfExists('source_of_funds');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('roles');
    }
};
