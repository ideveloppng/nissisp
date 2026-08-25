<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create the Pivot Table
        Schema::create('document_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('group_id')->constrained()->onDelete('cascade');
        });

        // 2. Remove the old single column (if it exists)
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'group_id')) {
                $table->dropForeign(['group_id']);
                $table->dropColumn('group_id');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_group');
    }
};
