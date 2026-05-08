<?php
// db/db_connect.php
// Database Connection Config
$database_url = getenv('DATABASE_URL');

if ($database_url) {
    // Production (Fly.io)
    $dbopts = parse_url($database_url);
    $host = $dbopts["host"];
    $port = $dbopts["port"] ?? "5432";
    $user = $dbopts["user"];
    $pw = $dbopts["pass"];
    $db = ltrim($dbopts["path"], '/');
} else {
    // Local Development
    $host = "localhost";
    $port = "5432";
    $db = "ahhuh_db"; 
    $user = "postgres";
    $pw = "";
}

$connection_string = "host=$host port=$port dbname=$db user=$user password=$pw";

$dbconn = pg_connect($connection_string);

if (!$dbconn) {
    // For local development, we'll swallow errors to avoid crashing the UI
    // error_log("Error: Unable to open database\n");
}

function insert_lead($name, $email, $phone, $date, $type, $message, $page_source = 'home') {
    global $dbconn;
    if (!$dbconn) return false;

    $query = "INSERT INTO leads (name, email, phone, event_date, event_type, message, page_source) 
              VALUES ($1, $2, $3, $4, $5, $6, $7)";
    
    $result = pg_query_params($dbconn, $query, array($name, $email, $phone, $date, $type, $message, $page_source));
    
    return $result ? true : false;
}
?>
