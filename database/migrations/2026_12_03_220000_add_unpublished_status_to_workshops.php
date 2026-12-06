<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if ($this->hasUnpublishedStatus()) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `workshops` MODIFY `status` ENUM('draft','published','unpublished','ongoing','completed','cancelled','cancelled]') NOT NULL DEFAULT 'draft'");
            DB::table('workshops')->where('status', 'cancelled]')->update(['status' => 'cancelled']);
            DB::statement("ALTER TABLE `workshops` MODIFY `status` ENUM('draft','published','unpublished','ongoing','completed','cancelled') NOT NULL DEFAULT 'draft'");

            return;
        }

        Schema::table('workshops', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published', 'unpublished', 'ongoing', 'completed', 'cancelled', 'cancelled]'])
                ->default('draft')
                ->change();
        });

        DB::table('workshops')->where('status', 'cancelled]')->update(['status' => 'cancelled']);

        Schema::table('workshops', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published', 'unpublished', 'ongoing', 'completed', 'cancelled'])
                ->default('draft')
                ->change();
        });
    }

    public function down(): void
    {
        if (! $this->hasUnpublishedStatus()) {
            return;
        }

        DB::table('workshops')->where('status', 'unpublished')->update(['status' => 'draft']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `workshops` MODIFY `status` ENUM('draft','published','ongoing','completed','cancelled') NOT NULL DEFAULT 'draft'");

            return;
        }

        Schema::table('workshops', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published', 'ongoing', 'completed', 'cancelled'])
                ->default('draft')
                ->change();
        });
    }

    private function hasUnpublishedStatus(): bool
    {
        if (DB::getDriverName() === 'mysql') {
            $column = DB::selectOne("SHOW COLUMNS FROM `workshops` WHERE `Field` = 'status'");

            return $column !== null && str_contains($column->Type, "'unpublished'");
        }

        if (DB::getDriverName() === 'sqlite') {
            $table = DB::selectOne("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = 'workshops'");

            return $table !== null && str_contains($table->sql, "'unpublished'");
        }

        return false;
    }
};
