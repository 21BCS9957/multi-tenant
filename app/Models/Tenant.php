<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    // Use default database connection (will use DB_CONNECTION from .env)
    // protected $connection = 'sqlite';

    protected $fillable = [
        'name',
        'tenant_code',
        'isolation_strategy',
        'database_name',
        'database_host',
        'database_username',
        'database_password',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function isSharedDatabase(): bool
    {
        return $this->isolation_strategy === 'shared';
    }

    public function isSeparateDatabase(): bool
    {
        return $this->isolation_strategy === 'separate';
    }

    public function getDatabaseConfig(): array
    {
        if ($this->isSharedDatabase()) {
            return [
                'driver' => 'mysql',
                'host' => config('database.connections.mysql.host'),
                'port' => config('database.connections.mysql.port'),
                'database' => $this->database_name ?? config('database.connections.mysql.database'),
                'username' => config('database.connections.mysql.username'),
                'password' => config('database.connections.mysql.password'),
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
            ];
        }

        return [
            'driver' => 'mysql',
            'host' => $this->database_host ?? config('database.connections.mysql.host'),
            'port' => config('database.connections.mysql.port'),
            'database' => $this->database_name,
            'username' => $this->database_username ?? config('database.connections.mysql.username'),
            'password' => $this->database_password ?? config('database.connections.mysql.password'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
        ];
    }
}
