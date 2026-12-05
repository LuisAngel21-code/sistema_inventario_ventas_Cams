<?php

namespace App\Providers;

use App\Database\RetrySqlServerConnection;
use App\Database\SqlServerConnector;
use Illuminate\Database\Connection;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // HU-11/HU-12: conexion a SQL Server con reintentos ante caidas de red.
        $this->app->bind('db.connector.sqlsrv', fn () => new SqlServerConnector());

        Connection::resolverFor('sqlsrv', function ($connection, $database, $prefix, $config) {
            return new RetrySqlServerConnection($connection, $database, $prefix, $config);
        });
    }

    public function boot(): void
    {
        //
    }
}
