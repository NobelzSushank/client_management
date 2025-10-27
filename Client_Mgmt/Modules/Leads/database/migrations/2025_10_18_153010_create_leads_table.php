<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Clients\Enums\SalutationEnum;
use Modules\Leads\Enums\LeadStatusEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->foreignUuid('staff_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('pc_suffix', SalutationEnum::getAllValues());
            $table->string('pc_firstname');
            $table->string('pc_lastname');
            $table->string('company');
            $table->string('email');
            $table->string('phone_no');
            $table->string('website')->nullable();
            $table->string('source')->nullable();
            $table->enum('status', LeadStatusEnum::getAllValues());
            $table->longText('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
