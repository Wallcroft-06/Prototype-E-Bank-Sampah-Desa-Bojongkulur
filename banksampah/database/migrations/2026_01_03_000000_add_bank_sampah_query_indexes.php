<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private function addIndex(string $table, string $name, string $columns): void
    {
        if (DB::getDriverName() !== 'mysql') return;
        $exists = DB::selectOne(
            'SELECT COUNT(*) AS total FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
            [$table, $name]
        );
        if ((int) $exists->total === 0) {
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$name}` ({$columns})");
        }
    }

    public function up(): void
    {
        $this->addIndex('users', 'users_role_rw_idx', '`role`, `rw`');
        $this->addIndex('setoran', 'setoran_dibuat_idx', '`dibuat`');
        $this->addIndex('ajuan_jemput', 'ajuan_jemput_status_id_idx', '`status`, `id`');
        $this->addIndex('penarikan', 'penarikan_status_id_idx', '`status`, `id`');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') return;
        foreach ([
            'users' => 'users_role_rw_idx',
            'setoran' => 'setoran_dibuat_idx',
            'ajuan_jemput' => 'ajuan_jemput_status_id_idx',
            'penarikan' => 'penarikan_status_id_idx',
        ] as $table => $index) {
            $exists = DB::selectOne(
                'SELECT COUNT(*) AS total FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
                [$table, $index]
            );
            if ((int) $exists->total > 0) DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
        }
    }
};
