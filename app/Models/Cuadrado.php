<?php
// app/Models/Cuadrado.php
class Cuadrado {
    public static function all(): array {
        $pdo = Database::getConnection();
        $st = $pdo->query("SELECT * FROM cuadrados ORDER BY id_cuadrado DESC");
        return $st->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::getConnection();
        $st = $pdo->prepare("SELECT * FROM cuadrados WHERE id_cuadrado = ?");
        $st->execute([$id]);
        $r = $st->fetch(); 
        return $r ?: null;
    }

    public static function create(array $d): int {
        $area = $d['lado'] * $d['lado'];
        $perimetro = 4 * $d['lado'];

        $pdo = Database::getConnection();
        $st = $pdo->prepare("INSERT INTO cuadrados (lado, area, perimetro, fecha, detalle) VALUES (?, ?, ?, ?, ?)");
        $st->execute([$d['lado'], $area, $perimetro, $d['fecha'], $d['detalle']]);
        return (int)$pdo->lastInsertId();
    }

    public static function updateById(int $id, array $d): bool {
        $area = $d['lado'] * $d['lado'];
        $perimetro = 4 * $d['lado'];

        $pdo = Database::getConnection();
        $st = $pdo->prepare("UPDATE cuadrados SET lado=?, area=?, perimetro=?, fecha=?, detalle=? WHERE id_cuadrado=?");
        return $st->execute([$d['lado'], $area, $perimetro, $d['fecha'], $d['detalle'], $id]);
    }

    public static function deleteById(int $id): bool {
        $pdo = Database::getConnection();
        $st = $pdo->prepare("DELETE FROM cuadrados WHERE id_cuadrado=?");
        return $st->execute([$id]);
    }
}