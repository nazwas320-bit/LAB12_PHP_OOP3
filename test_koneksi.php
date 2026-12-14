
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "Koneksi database berhasil.";

    $db->close();

} catch (RuntimeException $e) {

    echo $e->getMessage();

}

?>
