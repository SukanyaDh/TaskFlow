<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Users ─────────────────────────────────────────────────────────────
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('avatar')->nullable();
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // ── Password Reset Tokens ─────────────────────────────────────────────
        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        // ── Sessions ──────────────────────────────────────────────────────────
        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        // ── Cache ─────────────────────────────────────────────────────────────
        if (!Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->integer('expiration');
            });
        }

        if (!Schema::hasTable('cache_locks')) {
            Schema::create('cache_locks', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->string('owner');
                $table->integer('expiration');
            });
        }

        // ── Jobs ──────────────────────────────────────────────────────────────
        if (!Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->string('queue')->index();
                $table->longText('payload');
                $table->unsignedTinyInteger('attempts');
                $table->unsignedInteger('reserved_at')->nullable();
                $table->unsignedInteger('available_at');
                $table->unsignedInteger('created_at');
            });
        }

        if (!Schema::hasTable('job_batches')) {
            Schema::create('job_batches', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->integer('total_jobs');
                $table->integer('pending_jobs');
                $table->integer('failed_jobs');
                $table->longText('failed_job_ids');
                $table->mediumText('options')->nullable();
                $table->integer('cancelled_at')->nullable();
                $table->integer('created_at');
                $table->integer('finished_at')->nullable();
            });
        }

        if (!Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }

        // ── Spatie Permission Tables ───────────────────────────────────────────
        $teams = config('permission.teams', false);
        $tableNames = config('permission.table_names', [
            'roles'                  => 'roles',
            'permissions'            => 'permissions',
            'model_has_permissions'  => 'model_has_permissions',
            'model_has_roles'        => 'model_has_roles',
            'role_has_permissions'   => 'role_has_permissions',
        ]);
        $columnNames = config('permission.column_names', [
            'role_morph_key'       => 'role_id',
            'permission_morph_key' => 'permission_id',
            'model_morph_key'      => 'model_id',
            'team_foreign_key'     => 'team_id',
        ]);
        $pivotRole       = $columnNames['role_morph_key']       ?? 'role_id';
        $pivotPermission = $columnNames['permission_morph_key'] ?? 'permission_id';
        $pivotModel      = $columnNames['model_morph_key']      ?? 'model_id';
        $teamForeignKey  = $columnNames['team_foreign_key']     ?? 'team_id';

        if (!Schema::hasTable($tableNames['permissions'])) {
            Schema::create($tableNames['permissions'], function (Blueprint $table) use ($teams, $teamForeignKey) {
                $table->bigIncrements('id');
                if ($teams) {
                    $table->unsignedBigInteger($teamForeignKey)->nullable();
                    $table->index($teamForeignKey, 'permissions_team_foreign_key_index');
                }
                $table->string('name');
                $table->string('guard_name');
                $table->timestamps();
                if ($teams) {
                    $table->unique([$teamForeignKey, 'name', 'guard_name']);
                } else {
                    $table->unique(['name', 'guard_name']);
                }
            });
        }

        if (!Schema::hasTable($tableNames['roles'])) {
            Schema::create($tableNames['roles'], function (Blueprint $table) use ($teams, $teamForeignKey) {
                $table->bigIncrements('id');
                if ($teams) {
                    $table->unsignedBigInteger($teamForeignKey)->nullable();
                    $table->index($teamForeignKey, 'roles_team_foreign_key_index');
                }
                $table->string('name');
                $table->string('guard_name');
                $table->timestamps();
                if ($teams) {
                    $table->unique([$teamForeignKey, 'name', 'guard_name']);
                } else {
                    $table->unique(['name', 'guard_name']);
                }
            });
        }

        if (!Schema::hasTable($tableNames['model_has_permissions'])) {
            Schema::create($tableNames['model_has_permissions'], function (Blueprint $table) use (
                $tableNames, $pivotPermission, $pivotModel, $teams, $teamForeignKey
            ) {
                $table->unsignedBigInteger($pivotPermission);
                $table->string('model_type');
                $table->unsignedBigInteger($pivotModel);
                if ($teams) {
                    $table->unsignedBigInteger($teamForeignKey)->nullable();
                    $table->index($teamForeignKey, 'model_has_permissions_team_foreign_key_index');
                }
                $table->foreign($pivotPermission)
                      ->references('id')
                      ->on($tableNames['permissions'])
                      ->onDelete('cascade');
                if ($teams) {
                    $table->primary([$teamForeignKey, $pivotPermission, $pivotModel, 'model_type'],
                        'model_has_permissions_permission_model_type_primary');
                } else {
                    $table->primary([$pivotPermission, $pivotModel, 'model_type'],
                        'model_has_permissions_permission_model_type_primary');
                }
                $table->index([$pivotModel, 'model_type'], 'model_has_permissions_model_id_model_type_index');
            });
        }

        if (!Schema::hasTable($tableNames['model_has_roles'])) {
            Schema::create($tableNames['model_has_roles'], function (Blueprint $table) use (
                $tableNames, $pivotRole, $pivotModel, $teams, $teamForeignKey
            ) {
                $table->unsignedBigInteger($pivotRole);
                $table->string('model_type');
                $table->unsignedBigInteger($pivotModel);
                if ($teams) {
                    $table->unsignedBigInteger($teamForeignKey)->nullable();
                    $table->index($teamForeignKey, 'model_has_roles_team_foreign_key_index');
                }
                $table->foreign($pivotRole)
                      ->references('id')
                      ->on($tableNames['roles'])
                      ->onDelete('cascade');
                if ($teams) {
                    $table->primary([$teamForeignKey, $pivotRole, $pivotModel, 'model_type'],
                        'model_has_roles_role_model_type_primary');
                } else {
                    $table->primary([$pivotRole, $pivotModel, 'model_type'],
                        'model_has_roles_role_model_type_primary');
                }
                $table->index([$pivotModel, 'model_type'], 'model_has_roles_model_id_model_type_index');
            });
        }

        if (!Schema::hasTable($tableNames['role_has_permissions'])) {
            Schema::create($tableNames['role_has_permissions'], function (Blueprint $table) use (
                $tableNames, $pivotRole, $pivotPermission
            ) {
                $table->unsignedBigInteger($pivotPermission);
                $table->unsignedBigInteger($pivotRole);
                $table->foreign($pivotPermission)
                      ->references('id')
                      ->on($tableNames['permissions'])
                      ->onDelete('cascade');
                $table->foreign($pivotRole)
                      ->references('id')
                      ->on($tableNames['roles'])
                      ->onDelete('cascade');
                $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
            });

            app('cache')
                ->store(config('permission.cache.store') !== 'default' ? config('permission.cache.store') : null)
                ->forget(config('permission.cache.key', 'spatie.permission.cache'));
        }
    }

    public function down(): void
    {
        $tableNames = config('permission.table_names', [
            'roles'                 => 'roles',
            'permissions'           => 'permissions',
            'model_has_permissions' => 'model_has_permissions',
            'model_has_roles'       => 'model_has_roles',
            'role_has_permissions'  => 'role_has_permissions',
        ]);

        Schema::dropIfExists($tableNames['role_has_permissions']);
        Schema::dropIfExists($tableNames['model_has_roles']);
        Schema::dropIfExists($tableNames['model_has_permissions']);
        Schema::dropIfExists($tableNames['roles']);
        Schema::dropIfExists($tableNames['permissions']);
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
