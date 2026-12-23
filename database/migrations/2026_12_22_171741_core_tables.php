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
        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->index();
            $table->string('description', 255)->nullable();
            $table->boolean('active')->default(1);
            $table->timestamps();
        });

        Schema::create('order_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->index();
            $table->string('description', 255)->nullable();
            $table->string('color', 7)->nullable();
            $table->boolean('active')->default(1);
        });

        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->index();
            $table->string('color', 7)->nullable();
            $table->boolean('active')->default(1);
        });


        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('description', 255)->nullable();
            $table->enum('priority', ['low', 'medium', 'high'])->default('low');
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('sector_id')->constrained('sectors')->restrictOnDelete();
            $table->foreignId('order_type_id')->constrained('order_types')->restrictOnDelete();
            $table->foreignId('order_status_id')->constrained('order_statuses')->restrictOnDelete();
            $table->foreignId('parent_order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('status_change_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_change_reason', 255)->nullable();
            $table->dateTime('status_change_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->string('description', 255)->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('order_approvals', function(Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_approvals');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('order_statuses');
        Schema::dropIfExists('order_types');
        Schema::dropIfExists('sectors');
    }
};
