<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    // Hanya untuk SQL tetap, tanpa input pengguna.
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // Inti prepared statement: SQL dan nilai dikirim terpisah.
    private function run($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param(str_repeat("s", count($params)), ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    private function fetchAll($sql, array $params = [])
    {
        return $this->run($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function fetchOne($sql, array $params = [])
    {
        return $this->fetchAll($sql, $params)[0] ?? null;
    }

    private function execute($sql, array $params)
    {
        $this->run($sql, $params);
        return true;
    }

    /* ---------- USERS ---------- */
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email FROM users ORDER BY id DESC");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute("INSERT INTO users (nama, email) VALUES (?, ?)", [$nama, $email]);
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", [$id]);
    }

    public function getUser($id)
    {
        return $this->fetchOne("SELECT id, nama, email FROM users WHERE id = ?", [$id]);
    }

    public function updateUser($id, $nama, $email)
    {
        return $this->execute("UPDATE users SET nama = ?, email = ? WHERE id = ?", [$nama, $email, $id]);
    }

    public function countUsers()
    {
        return (int)$this->fetchOne("SELECT COUNT(*) AS total FROM users")["total"];
    }

    /* ---------- ADMIN ---------- */
    public function getAdminByUsername($username)
    {
        return $this->fetchOne(
            "SELECT id, username, password_hash FROM admins WHERE username = ?", [$username]
        );
    }

    /* ---------- ARTIKEL ---------- */
    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, k.nama AS kategori
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikel($id)
    {
        return $this->fetchOne("SELECT * FROM artikel WHERE id = ?", [$id]);
    }

    public function insertArtikel(array $d)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            [$d["judul"], $d["kategori_id"], $d["status"], implode(",", $d["tag"]), $d["isi"]]
        );
    }

    public function updateArtikel($id, array $d)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            [$d["judul"], $d["kategori_id"], $d["status"], implode(",", $d["tag"]), $d["isi"], $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", [$id]);
    }

    /* ---------- KATEGORI ---------- */
    public function getAllKategori()
    {
        return $this->fetchAll("SELECT id, nama FROM kategori ORDER BY nama");
    }

    public function getKategori($id)
    {
        return $this->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", [$id]);
    }

    public function insertKategori($nama)
    {
        return $this->execute("INSERT INTO kategori (nama) VALUES (?)", [$nama]);
    }

    public function updateKategori($id, $nama)
    {
        return $this->execute("UPDATE kategori SET nama = ? WHERE id = ?", [$nama, $id]);
    }

    public function deleteKategori($id)
    {
        return $this->execute("DELETE FROM kategori WHERE id = ?", [$id]);
    }

    public function close()
    {
        $this->conn->close();
    }
}
