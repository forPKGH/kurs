<?php

$local = __DIR__ . '/db.local.php';
if (is_file($local)) {
    return require $local;
}

return [
    'class' => \yii\db\Connection::class,
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=inventory_db',
    'username' => getenv('DB_USERNAME') ?: 'inventory_user',
    'password' => getenv('DB_PASSWORD') ?: '',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
