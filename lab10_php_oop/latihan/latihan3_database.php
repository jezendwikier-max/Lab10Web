<?php
require_once __DIR__ . '/../class/Database.php';
header("Content-Type: text/plain; charset=utf-8");

try {
    $db = new Database();
    echo "Koneksi berhasil.\n";

    $email = "uji" . time() . "@example.com";
    echo $db->insertUser("User Uji O'Brien", $email) ? "Insert berhasil.\n" : "Insert gagal.\n";

    $users = $db->getAllUsers();
    print_r($users);

    foreach ($users as $u) {
        if ($u["email"] === $email) {
            echo $db->deleteUser($u["id"]) ? "Delete berhasil.\n" : "Delete gagal.\n";
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Operasi database gagal.\n";
}
