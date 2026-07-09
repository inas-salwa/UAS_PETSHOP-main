<?php

class Category extends Model
{
    protected string $table = 'categories';

    public function getAll(string $extra = ''): array
    {
        $sql = "SELECT * FROM categories {$extra} ORDER BY name ASC";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT *
            FROM categories
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function store($data)
    {
        $slug = $this->createSlug($data['name']);

        $sql = "INSERT INTO categories (name, slug) VALUES (?, ?)";

        $stmt = $this->db->getConnection()->prepare($sql);

        return $stmt->execute([
            $data['name'],
            $slug
        ]);
    }

    public function update(int $id, array $data): int
    {
    $slug = $this->createSlug($data['name']);

    $sql = "UPDATE categories SET name = ?, slug = ? WHERE id = ?";

    $stmt = $this->db->getConnection()->prepare($sql);

    $stmt->execute([
        $data['name'],
        $slug,
        $id
    ]);

    return $stmt->rowCount();
    }

    public function delete(int $id): int
    {
        $stmt = $this->db->getConnection()->prepare("
            DELETE FROM categories
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->rowCount();
    }

    private function createSlug($text)
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }
}