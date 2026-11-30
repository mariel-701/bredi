<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('middle_initial', 10)->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_initial');
            $table->string('suffix', 20)->nullable()->after('last_name');
        });

        // Seed initial split names from existing `name`
        $users = DB::table('users')->get();
        foreach ($users as $u) {
            $parts = preg_split('/\s+/', trim($u->name ?? ''));
            if (count($parts) === 1) {
                DB::table('users')->where('id', $u->id)->update([
                    'first_name' => $parts[0] ?? '',
                    'last_name' => '',
                ]);
            } elseif (count($parts) === 2) {
                DB::table('users')->where('id', $u->id)->update([
                    'first_name' => $parts[0],
                    'last_name' => $parts[1],
                ]);
            } elseif (count($parts) > 2) {
                $last = array_pop($parts);
                $first = implode(' ', $parts);
                DB::table('users')->where('id', $u->id)->update([
                    'first_name' => $first,
                    'last_name' => $last,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'middle_initial', 'last_name', 'suffix']);
        });
    }
};
