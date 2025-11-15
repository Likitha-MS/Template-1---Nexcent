<?php

$databases['default']['default'] = array (
  'database' => 'tnx',
  'username' => 'admin',
  'password' => 'admin',
  'prefix' => '',
  'host' => 'localhost',
  'port' => 3306,
  'isolation_level' => 'READ COMMITTED',
  'driver' => 'mysql',
  'namespace' => 'Drupal\\mysql\\Driver\\Database\\mysql',
  'autoload' => 'core/modules/mysql/src/Driver/Database/mysql/',
);


?>
