-- Substituição interna da data prevista de pagamento de um lançamento Nibo.
-- Não altera o snapshot nem o Nibo; é aplicada pelo FinanceController sobre o payload antes de retorná-lo à UI.
CREATE TABLE IF NOT EXISTS `finance_lancamento_overrides` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `company`      VARCHAR(40)   NOT NULL,
  `schedule_id`  VARCHAR(100)  NOT NULL,
  `forecast_override` DATE     NOT NULL COMMENT 'Nova data prevista de pagamento (interna)',
  `note`         TEXT          NULL COMMENT 'Motivo/observação',
  `created_by`   INT UNSIGNED  NULL,
  `created_at`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME      NULL     ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_co_sched` (`company`, `schedule_id`),
  INDEX `idx_company` (`company`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
