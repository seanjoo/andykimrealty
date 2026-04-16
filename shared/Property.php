<?php
declare(strict_types=1);

class Property
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getFeatured(int $limit = 4): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM properties WHERE is_featured = 1 ORDER BY created_at DESC LIMIT :limit",
            ['limit' => $limit]
        );
    }

    public function getAll(int $page = 1, int $perPage = 12): array
    {
        $offset = ($page - 1) * $perPage;

        $total = $this->db->fetch("SELECT COUNT(*) as total FROM properties");
        $totalCount = (int) $total['total'];
        $totalPages = (int) ceil($totalCount / $perPage);

        $properties = $this->db->fetchAll(
            "SELECT * FROM properties ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
            ['limit' => $perPage, 'offset' => $offset]
        );

        return [
            'properties' => $properties,
            'total'      => $totalCount,
            'pages'      => $totalPages,
        ];
    }

    public function getById(int $id): array|false
    {
        $property = $this->db->fetch(
            "SELECT * FROM properties WHERE id = :id LIMIT 1",
            ['id' => $id]
        );

        if ($property) {
            $property['images'] = $this->getImages($id);
        }

        return $property;
    }

    public function create(array $data): string
    {
        // Auto-geocode the address
        $coords = $this->geocodeAddress($data);

        return $this->db->insert(
            "INSERT INTO properties (title, price, beds, baths, sqft, description, features, address, city, state, zip_code, image, is_featured, status, latitude, longitude, created_at, updated_at)
             VALUES (:title, :price, :beds, :baths, :sqft, :description, :features, :address, :city, :state, :zip_code, :image, :is_featured, :status, :latitude, :longitude, NOW(), NOW())",
            [
                'title'       => $data['title'],
                'price'       => $data['price'] ?? 0,
                'beds'        => $data['beds'] ?? 0,
                'baths'       => $data['baths'] ?? 0,
                'sqft'        => $data['sqft'] ?? 0,
                'description' => $data['description'] ?? '',
                'features'    => $data['features'] ?? '',
                'address'     => $data['address'] ?? '',
                'city'        => $data['city'] ?? '',
                'state'       => $data['state'] ?? '',
                'zip_code'    => $data['zip_code'] ?? '',
                'image'       => $data['image'] ?? null,
                'is_featured' => $data['is_featured'] ?? 0,
                'status'      => $data['status'] ?? 'active',
                'latitude'    => $coords['lat'],
                'longitude'   => $coords['lng'],
            ]
        );
    }

    public function update(int $id, array $data): int
    {
        $fields = [];
        $params = ['id' => $id];

        // Re-geocode if any address field changed
        $addressFields = ['address', 'city', 'state', 'zip_code'];
        $addressChanged = false;
        foreach ($addressFields as $af) {
            if (array_key_exists($af, $data)) {
                $addressChanged = true;
                break;
            }
        }
        if ($addressChanged) {
            // Merge existing property data for complete address
            $existing = $this->db->fetch("SELECT address, city, state, zip_code FROM properties WHERE id = :id", ['id' => $id]);
            $mergedAddr = array_merge($existing ?: [], $data);
            $coords = $this->geocodeAddress($mergedAddr);
            $data['latitude'] = $coords['lat'];
            $data['longitude'] = $coords['lng'];
        }

        $allowedFields = [
            'title', 'price', 'beds', 'baths', 'sqft',
            'description', 'features', 'address', 'city', 'state',
            'zip_code', 'image', 'is_featured', 'status', 'latitude', 'longitude',
        ];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return 0;
        }

        $fields[] = "updated_at = NOW()";
        $fieldStr = implode(', ', $fields);

        return $this->db->execute(
            "UPDATE properties SET {$fieldStr} WHERE id = :id",
            $params
        );
    }

    public function delete(int $id): int
    {
        $property = $this->getById($id);

        if ($property) {
            if (!empty($property['image'])) {
                Upload::deleteImage(Upload::getUploadPath(basename($property['image']), 'properties'));
            }

            if (!empty($property['images'])) {
                foreach ($property['images'] as $image) {
                    Upload::deleteImage(Upload::getUploadPath(basename($image['image_path']), 'properties'));
                }
            }

            $this->db->execute(
                "DELETE FROM property_images WHERE property_id = :property_id",
                ['property_id' => $id]
            );
        }

        return $this->db->execute(
            "DELETE FROM properties WHERE id = :id",
            ['id' => $id]
        );
    }

    public function addImage(int $propertyId, string $imagePath, int $sortOrder = 0): string
    {
        return $this->db->insert(
            "INSERT INTO property_images (property_id, image_path, sort_order) VALUES (:property_id, :image_path, :sort_order)",
            [
                'property_id' => $propertyId,
                'image_path'  => $imagePath,
                'sort_order'  => $sortOrder,
            ]
        );
    }

    public function deleteImage(int $imageId): int
    {
        $image = $this->db->fetch(
            "SELECT * FROM property_images WHERE id = :id LIMIT 1",
            ['id' => $imageId]
        );

        if ($image) {
            Upload::deleteImage(Upload::getUploadPath(basename($image['image_path']), 'properties'));
        }

        return $this->db->execute(
            "DELETE FROM property_images WHERE id = :id",
            ['id' => $imageId]
        );
    }

    public function getImages(int $propertyId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM property_images WHERE property_id = :property_id ORDER BY sort_order ASC",
            ['property_id' => $propertyId]
        );
    }

    /**
     * Geocode an address using OpenStreetMap Nominatim (free, no API key).
     * Returns ['lat' => float|null, 'lng' => float|null]
     */
    private function geocodeAddress(array $data): array
    {
        $parts = array_filter([
            trim($data['address'] ?? ''),
            trim($data['city'] ?? ''),
            trim($data['state'] ?? ''),
            trim($data['zip_code'] ?? ''),
        ]);

        if (empty($parts)) {
            return ['lat' => null, 'lng' => null];
        }

        $query = urlencode(implode(', ', $parts));
        $url = "https://nominatim.openstreetmap.org/search?format=json&q={$query}&limit=1";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['User-Agent: AndyKimRealty/1.0'],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response === false) {
            return ['lat' => null, 'lng' => null];
        }

        $results = json_decode($response, true);
        if (!empty($results[0]['lat']) && !empty($results[0]['lon'])) {
            return [
                'lat' => (float) $results[0]['lat'],
                'lng' => (float) $results[0]['lon'],
            ];
        }

        // Fallback: try with just city, state, zip
        $fallbackParts = array_filter([
            trim($data['city'] ?? ''),
            trim($data['state'] ?? ''),
            trim($data['zip_code'] ?? ''),
        ]);

        if (empty($fallbackParts)) {
            return ['lat' => null, 'lng' => null];
        }

        $query = urlencode(implode(', ', $fallbackParts));
        $url = "https://nominatim.openstreetmap.org/search?format=json&q={$query}&limit=1";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['User-Agent: AndyKimRealty/1.0'],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response === false) {
            return ['lat' => null, 'lng' => null];
        }

        $results = json_decode($response, true);
        if (!empty($results[0]['lat']) && !empty($results[0]['lon'])) {
            return [
                'lat' => (float) $results[0]['lat'],
                'lng' => (float) $results[0]['lon'],
            ];
        }

        return ['lat' => null, 'lng' => null];
    }
}
