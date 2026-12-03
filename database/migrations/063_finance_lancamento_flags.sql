-- Aprovação interna de pagamento por lançamento.
-- Aprovação ≠ pagamento realizado; representa autorização interna.
CREATE TABLE IF NOT EXISTS `finance_lancamento_flags` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `company`      VARCHAR(40)   NOT NULL,
  `schedule_id`  VARCHAR(100)  NOT NULL,
  `flag_type`    ENUM('approved')  NOT NULL DEFAULT 'approved',
  `note`         TEXT          NULL,
  `created_by`   INT UNSIGNED  NULL,
  `created_by_name` VARCHAR(150) NULL,
  `created_at`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `removed_at`   DATETIME      NULL COMMENT 'NULL = ativa; preenchida = removida (soft-delete)',
  `removed_by`   INT UNSIGNED  NULL,
  `removed_by_name` VARCHAR(150) NULL,
  UNIQUE KEY `uq_flag` (`company`, `schedule_id`, `flag_type`, `removed_at`),
  INDEX `idx_company` (`company`),
  INDEX `idx_co_sched` (`company`, `schedule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
