<?php
class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    private function getConfig()
    {
        include __DIR__ . "/../config.php";
        $this->host     = $config['host'];
        $this->user     = $config['username'];
        $this->password = $config['password'];
        $this->db_name  = $config['db_name'];
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function get($table, $where = null)
    {
        $sql = "SELECT * FROM " . $table;
        if ($where) {
            $sql .= " WHERE " . $where;
        }
        $result = $this->conn->query($sql);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function insert($table, $data)
    {
        $columns = implode(", ", array_keys($data));
        $values  = implode("', '", array_map([$this->conn, 'real_escape_string'], array_values($data)));
        $sql     = "INSERT INTO {$table} ({$columns}) VALUES ('{$values}')";
        return $this->conn->query($sql);
    }

    public function update($table, $data, $where)
    {
        $update_value = [];
        foreach ($data as $key => $val) {
            $escaped = $this->conn->real_escape_string($val);
            $update_value[] = "{$key}='{$escaped}'";
        }
        $update_str = implode(", ", $update_value);
        $sql = "UPDATE {$table} SET {$update_str} WHERE {$where}";
        return $this->conn->query($sql);
    }

    public function delete($table, $filter)
    {
        $sql = "DELETE FROM {$table} WHERE {$filter}";
        return $this->conn->query($sql);
    }

    // Method Baru Praktikum 11: Mencari user berdasarkan email
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // Method Baru Praktikum 11: Registrasi user baru
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }
}
