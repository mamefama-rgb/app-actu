<?php
require_once __DIR__ . '/../config/Database.php';


class Article
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnexion();
    }

    public function getAll(): array
    {
        $sql = "SELECT a.*, c.libelle AS categorieLibelle
                FROM Article a
                LEFT JOIN Categorie c ON a.categorie = c.id
                ORDER BY a.dateCreation DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getByCategorie(int $idCategorie): array
    {
        $sql = "SELECT a.*, c.libelle AS categorieLibelle
                FROM Article a
                LEFT JOIN Categorie c ON a.categorie = c.id
                WHERE a.categorie = :id
                ORDER BY a.dateCreation DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $idCategorie]);
        return $stmt->fetchAll();
    }
}
