<?php

namespace App\Database;

use Illuminate\Database\Connectors\SqlServerConnector as BaseConnector;

class SqlServerConnector extends BaseConnector
{
    // Refuerza la conexion a SQL Server con reintentos automaticos del driver.
    protected function getDsn(array $config)
    {
        $dsn = parent::getDsn($config);

        if (! $this->prefersOdbc($config)) {
            $dsn .= ';ConnectRetryCount=3;ConnectRetryInterval=2';
        }

        return $dsn;
    }
}
