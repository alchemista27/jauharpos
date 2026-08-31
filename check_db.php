<?php
$conn = pg_connect("host=localhost port=5432 dbname=jauharpos_db user=jauharpos password=181818");
if (!$conn) {
    echo "Connection failed.\n";
    exit;
}
$result = pg_query($conn, "SELECT username FROM users;");
while ($row = pg_fetch_assoc($result)) {
    echo "User: " . $row['username'] . "\n";
}
