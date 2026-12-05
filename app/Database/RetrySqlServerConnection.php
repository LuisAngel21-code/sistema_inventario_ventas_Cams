<?php

namespace App\Database;

use Closure;
use Illuminate\Database\SqlServerConnection;

class RetrySqlServerConnection extends SqlServerConnection
{
    // Si la conexion a SQL Server se cae, reconecta y repite la consulta una vez.
    public function run($query, $bindings, Closure $callback)
    {
        try {
            return parent::run($query, $bindings, $callback);
        } catch (\Throwable $e) {
            if (! $this->esFalloDeConexion($e)) {
                throw $e;
            }

            usleep(700000);

            try {
                $this->reconnect();
            } catch (\Throwable $ignorado) {
                // Se intenta de nuevo con la conexion anterior.
            }

            return parent::run($query, $bindings, $callback);
        }
    }

    private function esFalloDeConexion(\Throwable $e): bool
    {
        $mensaje = $e->getMessage();

        foreach (['08001', '08003', 'handshakes before login', 'server is not found', 'Communication link failure'] as $patron) {
            if (stripos($mensaje, $patron) !== false) {
                return true;
            }
        }

        return false;
    }
}
