<?php
declare(strict_types=1);

class Blog
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getAll(int $page = 1, int $perPage = 9, string $status = 'published'): array
    {
        $offset = ($page - 1) * $perPage;

        $total = $this->db->fetch(
            "SELECT COUNT(*) as total FROM blogs WHERE status = :status",
            ['status' => $status]
        );
        $totalCount = (int) $total['total'];
        $totalPages = (int) ceil($totalCount / $perPage);

        $posts = $this->db->fetchAll(
            "SELECT * FROM blogs WHERE status = :status ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
            ['status' => $status, 'limit' => $perPage, 'offset' => $offset]
        );

        return [
            'posts' => $posts,
            'total' => $totalCount,
            'pages' => $totalPages,
        ];
    }

    public function getById(int $id): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM blogs WHERE id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public function getBySlug(string $slug): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM blogs WHERE slug = :slug LIMIT 1",
            ['slug' => $slug]
        );
    }

    public function getRecent(int $limit = 6): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM blogs WHERE status = 'published' ORDER BY created_at DESC LIMIT :limit",
            ['limit' => $limit]
        );
    }

    public function getRelated(int $id, int $limit = 3): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM blogs WHERE status = 'published' AND id != :id ORDER BY created_at DESC LIMIT :limit",
            ['id' => $id, 'limit' => $limit]
        );
    }

    public function getPrevNext(int $id): array
    {
        $prev = $this->db->fetch(
            "SELECT id, title, slug FROM blogs WHERE status = 'published' AND id < :id ORDER BY id DESC LIMIT 1",
            ['id' => $id]
        );

        $next = $this->db->fetch(
            "SELECT id, title, slug FROM blogs WHERE status = 'published' AND id > :id ORDER BY id ASC LIMIT 1",
            ['id' => $id]
        );

        return [
            'prev' => $prev ?: null,
            'next' => $next ?: null,
        ];
    }

    public function create(array $data): string
    {
        $slug = $this->generateSlug($data['title']);

        return $this->db->insert(
            "INSERT INTO blogs (title, slug, content, excerpt, category, image, author, status, created_at, updated_at)
             VALUES (:title, :slug, :content, :excerpt, :category, :image, :author, :status, NOW(), NOW())",
            [
                'title'    => $data['title'],
                'slug'     => $slug,
                'content'  => $data['content'] ?? '',
                'excerpt'  => $data['excerpt'] ?? '',
                'category' => $data['category'] ?? 'Real Estate',
                'image'    => $data['image'] ?? null,
                'author'   => $data['author'] ?? 'Andy Kim',
                'status'   => $data['status'] ?? 'draft',
            ]
        );
    }

    public function update(int $id, array $data): int
    {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['title', 'slug', 'content', 'excerpt', 'category', 'image', 'author', 'status'];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[$field] = $data[$field];
            }
        }

        if (isset($data['title']) && !isset($data['slug'])) {
            $fields[] = "slug = :slug";
            $params['slug'] = $this->generateSlug($data['title'], $id);
        }

        if (empty($fields)) {
            return 0;
        }

        $fields[] = "updated_at = NOW()";
        $fieldStr = implode(', ', $fields);

        return $this->db->execute(
            "UPDATE blogs SET {$fieldStr} WHERE id = :id",
            $params
        );
    }

    public function delete(int $id): int
    {
        $post = $this->getById($id);

        if ($post && !empty($post['image'])) {
            $imagePath = Upload::getUploadPath(basename($post['image']), 'blog');
            Upload::deleteImage($imagePath);
        }

        return $this->db->execute(
            "DELETE FROM blogs WHERE id = :id",
            ['id' => $id]
        );
    }

    public function generateSlug(string $title, ?int $excludeId = null): string
    {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');

        $baseSlug = $slug;
        $counter = 1;

        while (true) {
            $params = ['slug' => $slug];
            $sql = "SELECT id FROM blogs WHERE slug = :slug";

            if ($excludeId !== null) {
                $sql .= " AND id != :exclude_id";
                $params['exclude_id'] = $excludeId;
            }

            $existing = $this->db->fetch($sql, $params);

            if (!$existing) {
                break;
            }

            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
