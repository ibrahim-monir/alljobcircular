<?php

return [
    'mysql_dump_binary' => env('BACKUP_MYSQL_DUMP_BINARY', 'mysqldump'),
    'mysql_client_binary' => env('BACKUP_MYSQL_CLIENT_BINARY', 'mysql'),
];
