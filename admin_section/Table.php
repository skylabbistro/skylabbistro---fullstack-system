<?php
class TableManager
{
    private $conn;
    private $projectRoot;

    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    private const MAX_FILE_BYTES = 5242880; // 5MB

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->projectRoot = dirname(__DIR__);
    }

    public function getAll()
    {
        $stmt = $this->conn->query('SELECT * FROM table_info ORDER BY Table_ID ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM table_info WHERE Table_ID=?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getLast()
    {
        $stmt = $this->conn->query('SELECT * FROM table_info ORDER BY Table_ID DESC LIMIT 1');
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function add(array $data): int
    {
        $stmt = $this->conn->prepare('INSERT INTO table_info (Capacity, Status, Image_Path) VALUES (?, ?, ?)');
        $ok = $stmt->execute([
            $data['capacity'],
            $data['status'] ?? null,
            $data['image_path'] ?? null,
        ]);
        return $ok ? (int)$this->conn->lastInsertId() : 0;
    }

    public function update(int $id, array $data): bool
    {
        if (array_key_exists('image_path', $data) && $data['image_path'] !== null) {
            $stmt = $this->conn->prepare('UPDATE table_info SET Capacity=?, Status=?, Image_Path=? WHERE Table_ID=?');
            return $stmt->execute([
                $data['capacity'],
                $data['status'] ?? null,
                $data['image_path'],
                $id,
            ]);
        }
        $stmt = $this->conn->prepare('UPDATE table_info SET Capacity=?, Status=? WHERE Table_ID=?');
        return $stmt->execute([
            $data['capacity'],
            $data['status'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM table_info WHERE Table_ID=?');
        return $stmt->execute([$id]);
    }

    public function uploadImage(?array $file, string $label): ?string
    {
        if (!$file || empty($file['name'])) {
            return null;
        }
        $uploadDir = $this->projectRoot . '/uploads/tables/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return null;
        }
        if (!isset($file['tmp_name']) || !is_file($file['tmp_name'])) {
            return null;
        }
        $mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : null;
        if ($mime && !in_array($mime, self::ALLOWED_MIME_TYPES, true)) {
            return null;
        }
        if (!empty($file['size']) && $file['size'] > self::MAX_FILE_BYTES) {
            return null;
        }

        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($label ?: 'table'));
        $filename = $safeName . '_' . time() . '.' . $extension;
        $target = $uploadDir . $filename;

        if (is_uploaded_file($file['tmp_name']) && move_uploaded_file($file['tmp_name'], $target)) {
            return 'uploads/tables/' . $filename;
        }
        return null;
    }
}


