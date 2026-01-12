<?php

$db_conn = new MySQLi('localhost', 'approd', 'A_WLSe43EbVGB6$_%rF6', 'artpractical_prod');

// Evaluate the connection
if ($db_conn->connect_error)
{
    echo "Not connected: error: " . $db_conn->connect_error;
    exit();
}
else {
    echo 'Worked!';
}
