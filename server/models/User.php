<?php
class User
{
    private $conn;
    private $table = 'users';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function login($email, $password)
    {
    // Login logic here
    }

    public function getUser($id)
    {
    // Get user logic here
    }
}
?>
