<?php
declare(strict_types=1);

class ApprovalLetter
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getActive(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM approval_letters WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC"
        );
    }

    public function getAll(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM approval_letters ORDER BY sort_order ASC, created_at DESC"
        );
    }

    public function getById(int $id): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM approval_letters WHERE id = :id",
            ['id' => $id]
        );
    }

    public function create(array $data): string
    {
        return $this->db->insert(
            "INSERT INTO approval_letters (bank_name, title, description, letter_date, file_path, sort_order, is_active)
             VALUES (:bank_name, :title, :description, :letter_date, :file_path, :sort_order, :is_active)",
            [
                'bank_name'   => $data['bank_name'],
                'title'       => $data['title'],
                'description' => $data['description'] ?? '',
                'letter_date' => $data['letter_date'] ?? '',
                'file_path'   => $data['file_path'],
                'sort_order'  => (int) ($data['sort_order'] ?? 0),
                'is_active'   => (int) ($data['is_active'] ?? 1),
            ]
        );
    }

    public function update(int $id, array $data): int
    {
        $fields = [];
        $params = ['id' => $id];

        foreach (['bank_name', 'title', 'description', 'letter_date', 'file_path', 'sort_order', 'is_active'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) return 0;

        return $this->db->execute(
            "UPDATE approval_letters SET " . implode(', ', $fields) . " WHERE id = :id",
            $params
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM approval_letters WHERE id = :id",
            ['id' => $id]
        );
    }
}
