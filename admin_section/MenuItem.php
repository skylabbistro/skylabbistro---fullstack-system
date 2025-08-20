<?php
class MenuItem
{
    private $conn;
    private $projectRoot;

    // Image upload configuration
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
        $stmt = $this->conn->query('SELECT * FROM menu_item ORDER BY Menu_Item_ID ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM menu_item WHERE Menu_Item_ID=?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getLast()
    {
        $stmt = $this->conn->query('SELECT * FROM menu_item ORDER BY Menu_Item_ID DESC LIMIT 1');
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function add($data)
    {
        $stmt = $this->conn->prepare('INSERT INTO menu_item (Dish_Name, Category, Price, Description, Image_Path) VALUES (?, ?, ?, ?, ?)');
        $ok = $stmt->execute([
            $data['dish'],
            $data['category'],
            $data['price'],
            $data['description'] ?? '',
            $data['image_path'] ?? null
        ]);
        if ($ok) {
            return (int) $this->conn->lastInsertId();
        }
        return 0;
    }
    public function update($id, $data)
    {
        // Conditionally update Image_Path only if provided
        if (isset($data['image_path']) && $data['image_path'] !== null) {
            $stmt = $this->conn->prepare('UPDATE menu_item SET Dish_Name=?, Category=?, Price=?, Description=?, Image_Path=? WHERE Menu_Item_ID=?');
            return $stmt->execute([
                $data['dish'],
                $data['category'],
                $data['price'],
                $data['description'] ?? '',
                $data['image_path'],
                $id
            ]);
        } else {
            $stmt = $this->conn->prepare('UPDATE menu_item SET Dish_Name=?, Category=?, Price=?, Description=? WHERE Menu_Item_ID=?');
            return $stmt->execute([
                $data['dish'],
                $data['category'],
                $data['price'],
                $data['description'] ?? '',
                $id
            ]);
        }
    }
    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM menu_item WHERE Menu_Item_ID=?');
        return $stmt->execute([$id]);
    }

    /**
     * Handles image upload for a menu item and returns the relative web path or null
     */
    public function uploadImage(?array $file, string $dishName): ?string
    {
        if (!$file || empty($file['name'])) {
            return null;
        }
        $uploadDir = $this->projectRoot . '/uploads/menu_items/';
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
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($dishName ?: 'item'));
        $filename = $safeName . '_' . time() . '.' . $extension;
        $target = $uploadDir . $filename;
        if (is_uploaded_file($file['tmp_name']) && move_uploaded_file($file['tmp_name'], $target)) {
            return 'uploads/menu_items/' . $filename;
        }
        return null;
    }
}
