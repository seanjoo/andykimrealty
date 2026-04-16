<?php
declare(strict_types=1);

class Newsletter
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function subscribe(string $email): bool
    {
        $email = strtolower(trim($email));

        $existing = $this->db->fetch(
            "SELECT id, status FROM newsletter WHERE email = :email LIMIT 1",
            ['email' => $email]
        );

        if ($existing) {
            if ($existing['status'] === 'unsubscribed') {
                $this->db->execute(
                    "UPDATE newsletter SET status = 'active', updated_at = NOW() WHERE id = :id",
                    ['id' => $existing['id']]
                );
                return true;
            }
            return false; // already subscribed
        }

        $this->db->insert(
            "INSERT INTO newsletter (email, status, created_at, updated_at) VALUES (:email, 'active', NOW(), NOW())",
            ['email' => $email]
        );

        return true;
    }

    public function unsubscribe(string $email): int
    {
        $email = strtolower(trim($email));

        return $this->db->execute(
            "UPDATE newsletter SET status = 'unsubscribed', updated_at = NOW() WHERE email = :email",
            ['email' => $email]
        );
    }

    public function getAll(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;

        $total = $this->db->fetch("SELECT COUNT(*) as total FROM newsletter");
        $totalCount = (int) $total['total'];
        $totalPages = (int) ceil($totalCount / $perPage);

        $subscribers = $this->db->fetchAll(
            "SELECT * FROM newsletter ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
            ['limit' => $perPage, 'offset' => $offset]
        );

        return [
            'subscribers' => $subscribers,
            'total'       => $totalCount,
            'pages'       => $totalPages,
        ];
    }

    public function getActive(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM newsletter WHERE status = 'active' ORDER BY created_at DESC"
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM newsletter WHERE id = :id",
            ['id' => $id]
        );
    }

    public function exportCsv(): string
    {
        $subscribers = $this->getActive();

        $output = "email,subscribed_date\n";

        foreach ($subscribers as $subscriber) {
            $email = str_replace('"', '""', $subscriber['email']);
            $date = $subscriber['created_at'] ?? '';
            $output .= "\"{$email}\",\"{$date}\"\n";
        }

        return $output;
    }
}
