<?php

namespace App\Libraries;

use Illuminate\Database\Capsule\Manager as Capsule;
use Nabz\Models\DB as EloquentDB;

class Eloquent
{
    protected static ?Capsule $capsule = null;

    public static function boot(?array $connection = null): Capsule
    {
        if ($connection !== null) {
            return self::$capsule = self::createCapsule($connection);
        }

        if (self::$capsule instanceof EloquentDB) {
            return self::$capsule;
        }

        // Boot through the nabcellent/codeigniter4-eloquent package
        // (Nabz\Models\DB), which wires the Illuminate Eloquent Capsule to the
        // CI4 Database configuration (SQLite included).
        return self::$capsule = new EloquentDB();
    }

    public static function createCapsule(?array $connection = null): Capsule
    {
        $capsule = new Capsule();

        if ($connection === null) {
            $databaseConfig = config('Database');
            $group          = (string) ($databaseConfig->defaultGroup ?? 'default');
            $connection     = (array) ($databaseConfig->{$group} ?? $databaseConfig->default);
        }

        $driver = self::driver((string) ($connection['DBDriver'] ?? $connection['driver'] ?? 'MySQLi'));
        $capsule->addConnection(self::buildConnectionConfig($driver, (array) $connection), 'default');
        $capsule->setEventDispatcher(new \Illuminate\Events\Dispatcher(new \Illuminate\Container\Container()));
        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        return $capsule;
    }

    public static function capsule(): ?Capsule
    {
        return self::$capsule;
    }

    protected static function buildConnectionConfig(string $driver, array $connection): array
    {
        $config = [
            'driver'              => $driver,
            'database'            => (string) ($connection['database'] ?? ''),
            'prefix'              => (string) ($connection['DBPrefix'] ?? $connection['prefix'] ?? ''),
            'foreign_key_constraints' => (bool) ($connection['foreignKeys'] ?? $connection['foreign_key_constraints'] ?? false),
        ];

        if ($driver === 'sqlite') {
            // SQLite connection: database path (":memory:" works for isolated tests).
            $config['database'] = (string) ($connection['database'] ?? '');
            $config['prefix']   = (string) ($connection['DBPrefix'] ?? $connection['prefix'] ?? '');
        }

        if (in_array($driver, ['mysql', 'pgsql', 'sqlsrv', 'oci'], true)) {
            $config['host']     = (string) ($connection['hostname'] ?? $connection['host'] ?? '127.0.0.1');
            $config['port']     = (int) ($connection['port'] ?? 3306);
            $config['database'] = (string) ($connection['database'] ?? '');
            $config['username'] = (string) ($connection['username'] ?? '');
            $config['password'] = (string) ($connection['password'] ?? '');

            if ($driver === 'pgsql') {
                $config['charset'] = (string) ($connection['charset'] ?? 'utf8');
            } elseif ($driver === 'mysql') {
                $config['charset']    = (string) ($connection['charset'] ?? 'utf8mb4');
                $config['collation'] = (string) ($connection['DBCollat'] ?? $connection['collation'] ?? 'utf8mb4_unicode_ci');
            } elseif ($driver === 'oci') {
                // Oracle connection (optional driver).
                $config['service'] = (string) ($connection['service'] ?? 'XE');
            }
        }

        return $config;
    }

    protected static function driver(string $driver): string
    {
        return match (strtolower(trim($driver))) {
            'sqlite', 'sqlite3' => 'sqlite',
            'postgres', 'postgresql' => 'pgsql',
            'sqlsrv', 'sqlserver' => 'sqlsrv',
            'oci', 'oracle' => 'oci',
            default => 'mysql',
        };
    }
}
