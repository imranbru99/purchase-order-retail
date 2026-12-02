<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0021_record', function (Blueprint $table) {
            $table->id();
            $table->string('po_number');
            $table->string('vendor_name');
            $table->date('needed_by')->nullable();
            $table->unsignedInteger('line_count')->default(0);
            $table->string('owner_name');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0021_record');
    }
};
