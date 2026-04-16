CREATE TABLE IF NOT EXISTS approval_letters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bank_name VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    letter_date VARCHAR(50),
    file_path VARCHAR(500) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO approval_letters (bank_name, title, description, letter_date, file_path, sort_order) VALUES
    ('Bank of America', 'Bank of America Approval', '$150,000 debt forgiven with complete release of liability for the homeowner.', 'March 2024', 'docs/boa_doc_1.pdf', 1),
    ('Sun Trust', 'Sun Trust Approval', 'Successfully negotiated a full deficiency waiver, saving client over $200,000.', 'January 2024', 'docs/suntrust_doc_2.pdf', 2),
    ('Bank of America', 'Bank of America', 'Secured complete debt forgiveness and $5,000 relocation assistance for client.', 'December 2023', 'docs/boa_doc_33.pdf', 3),
    ('FlagStar', 'FlagStar Bank Approval', 'Negotiated first and second lien settlement with full liability release.', 'October 2023', 'docs/flagstar_doc_4.pdf', 4),
    ('IndyMac', 'IndyMac Bank Approval', 'Completed complex short sale with multiple liens and full debt forgiveness.', 'September 2023', 'docs/Indymac_doc_5.pdf', 5),
    ('PNC', 'PNC Bank Approval', 'Expedited short sale approval in just 45 days with no deficiency balance.', 'August 2023', 'docs/pnc_doc_6.pdf', 6);
