<?php

class Country
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Save country to database
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO countries (name, capital, population, region, flag)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['name'],
            $data['capital'],
            $data['population'],
            $data['region'],
            $data['flag']
        ]);

        return $this->pdo->lastInsertId();
    }

    // Get all countries
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM countries ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get one country by ID
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM countries WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}