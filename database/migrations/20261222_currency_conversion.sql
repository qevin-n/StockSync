CREATE TABLE IF NOT EXISTS currency_conversion_batches (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    initiated_by INT DEFAULT NULL,
    from_currency VARCHAR(10) NOT NULL,
    to_currency VARCHAR(10) NOT NULL,
    exchange_rate DECIMAL(20,10) NOT NULL,
    rate_source VARCHAR(255) NOT NULL,
    status ENUM('preview', 'completed', 'failed', 'expired')
        NOT NULL DEFAULT 'preview',
    expires_at DATETIME NOT NULL,
    completed_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_currency_batch_business (business_id),
    INDEX idx_currency_batch_status (status),

    CONSTRAINT fk_currency_batch_business
        FOREIGN KEY (business_id) REFERENCES businesses(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_currency_batch_user
        FOREIGN KEY (initiated_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS currency_conversion_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    batch_id BIGINT UNSIGNED NOT NULL,
    table_name VARCHAR(50) NOT NULL,
    record_id BIGINT UNSIGNED NOT NULL,
    column_name VARCHAR(50) NOT NULL,
    original_amount DECIMAL(20,2) NOT NULL,
    converted_amount DECIMAL(20,2) NOT NULL,

    INDEX idx_currency_item_batch (batch_id),
    INDEX idx_currency_item_record (table_name, record_id),

    CONSTRAINT fk_currency_item_batch
        FOREIGN KEY (batch_id)
        REFERENCES currency_conversion_batches(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
