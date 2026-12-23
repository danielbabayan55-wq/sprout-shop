<?php 

class AuthModel extends Database
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function findByEmail(string $email):?array
    {

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(["email"=> $email]);
       return $stmt->fetch() ?: null;

    }

    public function login(string $email, string $password): ?array
{
    $user = $this->findByEmail($email);

    if (!$user || !password_verify($password, $user['password'])) {
        return null;
    }

    return $user;
}

    public function register(string $name, string $email, string $passwordHash):void
    {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $passwordHash]);
    }
}