<?php
// Database connection for localhost
 
 $dbconn = pg_connect("host=slp-pgprod01.postgres.database.azure.com port=5432 dbname=moodle user=pgadminprod password=(p75qw9K->3Q");

if (!$dbconn) {
    die("Error in connection: " . pg_last_error());
}
?>
