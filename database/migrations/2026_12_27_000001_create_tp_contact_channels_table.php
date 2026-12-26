<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tp_contact_channels', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('name');
            $table->string('type', 30)->default('phone'); // phone, zalo, messenger, email, link
            $table->string('value'); // phone number, email, or URL
            $table->string('avatar')->nullable(); // uploaded avatar/icon path
            $table->string('icon_class', 80)->nullable(); // FontAwesome class fallback
            $table->string('bg_color', 20)->default('#dc2626');
            $table->boolean('pulse')->default(false);
            $table->boolean('open_new_tab')->default(true);
            $table->integer('stt')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->index(['status', 'stt']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tp_contact_channels');
    }
};
