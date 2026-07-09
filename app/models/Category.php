<?php

class Category extends Model
{
    protected string $table = 'categories';

    public function getAll(string $extra = ''): array
    {
        // Catatan: $extra sebaiknya hanya diisi string statis (misal "WHERE id > 5"),
        // JANGAN pernah masukkan input user langsung ke sini.
        // Kalau butuh filter dinamis, gunakan placeholder + parameter binding.
        $sql = "SELECT * FROM categories {$extra} ORDER BY name ASC";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function find(int $id)
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT *
            FROM categories
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function store(array $data)
    {
        $slug = $this->generateUniqueSlug($data['name']);

        $sql = "INSERT INTO categories (name, slug) VALUES (?, ?)";

        $stmt = $this->db->getConnection()->prepare($sql);

        return $stmt->execute([
            $data['name'],
            $slug
        ]);
    }

    public function update(int $id, array $data): int
    {
        $slug = $this->generateUniqueSlug($data['name'], $id);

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
        try {
            $stmt = $this->db->getConnection()->prepare("
                DELETE FROM categories
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            return $stmt->rowCount();
        } catch (\PDOException $e) {
            // Biasanya kode error 23000 = foreign key constraint violation
            // (masih ada produk yang pakai kategori ini)
            if ($e->getCode() == 23000) {
                throw new \Exception('Kategori tidak bisa dihapus karena masih dipakai oleh produk lain.');
            }
            throw $e;
        }
    }

    private function createSlug(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $baseSlug = $this->createSlug($name);
        $slug = $baseSlug;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT id FROM categories WHERE slug = ?";
        $params = [$slug];

        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }
}