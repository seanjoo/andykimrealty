<?php
declare(strict_types=1);

class Contact
{
    private Database $db;
    private string $notificationEmail;
    private string $mailMode;
    private string $emailLogPath;

    public function __construct(
        Database $db,
        string $notificationEmail = 'soldbyandy@gmail.com',
        string $mailMode = 'send',
        string $emailLogPath = ''
    ) {
        $this->db = $db;
        $this->notificationEmail = $notificationEmail;
        $this->mailMode = $mailMode;
        $this->emailLogPath = $emailLogPath ?: dirname(__DIR__) . '/uploads/email_log.txt';
    }

    public function saveContact(array $data): string
    {
        $id = $this->db->insert(
            "INSERT INTO contact_form (name, email, phone, inquiry_type, message, submission_date)
             VALUES (:name, :email, :phone, :inquiry_type, :message, NOW())",
            [
                'name'         => $data['name'] ?? '',
                'email'        => $data['email'] ?? '',
                'phone'        => $data['phone'] ?? '',
                'inquiry_type' => $data['inquiry_type'] ?? 'General',
                'message'      => $data['message'] ?? '',
            ]
        );

        $subject = 'New Contact Form Submission';
        $body = $this->formatContactEmail($data);
        $this->sendNotification($this->notificationEmail, $subject, $body);

        return $id;
    }

    public function saveBuyerInquiry(array $data): string
    {
        $id = $this->db->insert(
            "INSERT INTO buyer_inquiries (buyer_name, buyer_email, preferred_location, budget, house_type, submission_date)
             VALUES (:buyer_name, :buyer_email, :preferred_location, :budget, :house_type, NOW())",
            [
                'buyer_name'         => $data['buyer_name'] ?? $data['name'] ?? '',
                'buyer_email'        => $data['buyer_email'] ?? $data['email'] ?? '',
                'preferred_location' => $data['preferred_location'] ?? '',
                'budget'             => $data['budget'] ?? '',
                'house_type'         => $data['house_type'] ?? '',
            ]
        );

        $subject = 'New Buyer Inquiry';
        $body = $this->formatBuyerEmail($data);
        $this->sendNotification($this->notificationEmail, $subject, $body);

        return $id;
    }

    public function saveSellerInquiry(array $data): string
    {
        $id = $this->db->insert(
            "INSERT INTO seller_inquiries (seller_name, seller_email, property_address, submission_date)
             VALUES (:seller_name, :seller_email, :property_address, NOW())",
            [
                'seller_name'      => $data['seller_name'] ?? $data['name'] ?? '',
                'seller_email'     => $data['seller_email'] ?? $data['email'] ?? '',
                'property_address' => $data['property_address'] ?? $data['address'] ?? '',
            ]
        );

        $subject = 'New Seller Inquiry';
        $body = $this->formatSellerEmail($data);
        $this->sendNotification($this->notificationEmail, $subject, $body);

        return $id;
    }

    public function getContacts(int $page = 1, int $perPage = 20): array
    {
        return $this->paginate('contact_form', $page, $perPage);
    }

    public function getBuyerInquiries(int $page = 1, int $perPage = 20): array
    {
        return $this->paginate('buyer_inquiries', $page, $perPage);
    }

    public function getSellerInquiries(int $page = 1, int $perPage = 20): array
    {
        return $this->paginate('seller_inquiries', $page, $perPage);
    }

    public function deleteContact(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM contact_form WHERE id = :id",
            ['id' => $id]
        );
    }

    public function sendNotification(string $to, string $subject, string $body): bool
    {
        if ($this->mailMode === 'log') {
            return $this->logEmail($to, $subject, $body);
        }

        $headers = [
            'From: noreply@andykimrealty.com',
            'Reply-To: noreply@andykimrealty.com',
            'Content-Type: text/plain; charset=UTF-8',
            'X-Mailer: PHP/' . phpversion(),
        ];

        return mail($to, $subject, $body, implode("\r\n", $headers), '-f noreply@andykimrealty.com');
    }

    private function resolveLogPath(): string
    {
        $logPath = $this->emailLogPath;
        $logDir = dirname($logPath);

        // Try primary path first
        if (is_dir($logDir) && is_writable($logDir)) {
            return $logPath;
        }

        // Try to create the directory
        if (!is_dir($logDir) && @mkdir($logDir, 0755, true)) {
            return $logPath;
        }

        // Fall back to /tmp
        return '/tmp/email_log.txt';
    }

    private function logEmail(string $to, string $subject, string $body): bool
    {
        $logPath = $this->resolveLogPath();

        $entry = str_repeat('=', 60) . "\n";
        $entry .= "Date: " . date('Y-m-d H:i:s') . "\n";
        $entry .= "To: {$to}\n";
        $entry .= "Subject: {$subject}\n";
        $entry .= str_repeat('-', 60) . "\n";
        $entry .= $body . "\n\n";

        return @file_put_contents($logPath, $entry, FILE_APPEND | LOCK_EX) !== false;
    }

    public function getEmailLog(): string
    {
        // Check primary path, then /tmp fallback
        $logPath = $this->resolveLogPath();
        if (file_exists($logPath)) {
            return file_get_contents($logPath);
        }
        return 'No emails logged yet.';
    }

    private function paginate(string $table, int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;

        $total = $this->db->fetch("SELECT COUNT(*) as total FROM {$table}");
        $totalCount = (int) $total['total'];
        $totalPages = (int) ceil($totalCount / $perPage);

        $rows = $this->db->fetchAll(
            "SELECT * FROM {$table} ORDER BY submission_date DESC LIMIT :limit OFFSET :offset",
            ['limit' => $perPage, 'offset' => $offset]
        );

        return [
            'items' => $rows,
            'total' => $totalCount,
            'pages' => $totalPages,
        ];
    }

    private function formatContactEmail(array $data): string
    {
        $date = date('F j, Y g:i A');

        return <<<EMAIL
        ============================================
          NEW CONTACT FORM SUBMISSION
          {$date}
        ============================================

        Name:    {$data['name']}
        Email:   {$data['email']}
        Phone:   {$data['phone']}

        Message:
        {$data['message']}

        ============================================
        This is an automated notification from your website.
        EMAIL;
    }

    private function formatBuyerEmail(array $data): string
    {
        $date = date('F j, Y g:i A');
        // Buyer inquiry email

        return <<<EMAIL
        ============================================
          NEW BUYER INQUIRY
          {$date}
        ============================================

        Name:          {$data['buyer_name']}
        Email:         {$data['buyer_email']}

        Location:      {$data['preferred_location']}
        Budget:        {$data['budget']}
        House Type:    {$data['house_type']}

        Message:
        {$data['message']}

        ============================================
        This is an automated notification from your website.
        EMAIL;
    }

    private function formatSellerEmail(array $data): string
    {
        $date = date('F j, Y g:i A');

        return <<<EMAIL
        ============================================
          NEW SELLER INQUIRY
          {$date}
        ============================================

        Name:          {$data['seller_name']}
        Email:         {$data['seller_email']}

        Property Address: {$data['property_address']}

        Message:
        {$data['message']}

        ============================================
        This is an automated notification from your website.
        EMAIL;
    }
}
