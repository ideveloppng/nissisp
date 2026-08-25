<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create Groups Table
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Group 1, Group 2, etc.
            $table->timestamps();
        });

        // 2. Seed the 4 Groups immediately
        DB::table('groups')->insert([
            ['name' => 'Group 1'],
            ['name' => 'Group 2'],
            ['name' => 'Group 3'],
            ['name' => 'Group 4'],
        ]);

        // 3. Add group_id to Users
        Schema::table('users', function (Blueprint $table) {
            // Nullable because Admins might not belong to a specific rank group
            $table->foreignId('group_id')->nullable()->constrained()->after('role');
        });

        // 4. Add group_id to Documents (Which group owns this file?)
        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('group_id')->nullable()->constrained()->after('uploaded_by');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) { $table->dropForeign(['group_id']); $table->dropColumn('group_id'); });
        Schema::table('users', function (Blueprint $table) { $table->dropForeign(['group_id']); $table->dropColumn('group_id'); });
        Schema::dropIfExists('groups');
    }
};
