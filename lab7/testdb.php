<?php
require_once __DIR__ . '/db/conn.php';

if (isset($conn) && $conn) {
    echo "CONNECTED OK";
} else {
    echo "NO CONNECTION";
}
