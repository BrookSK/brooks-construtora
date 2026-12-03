-- Auditoria persistente de alterações de data prevista de pagamento.
-- Alimentada tanto pelas postergações detectadas pelo sync (origem='nibo')
-- quanto pelas alterações manuais no painel (origem='manual').
CREATE TABLE IF NOT EXISTS `finance_postponement_log` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `company`      VARCHAR(40)   NOT NULL,
  `schedule_id`  VARCHAR(100)  NOT NULL,
  `from_date`    DATE          NULL COMMENT 'Data prevista anterior',
  `to_date`      DATE          NOT NULL COMMENT 'Nova data prevista',
  `origem`       ENUM('nibo','manual') NOT NULL DEFAULT 'nibo' COMMENT 'nibo = detectado pelo sync; manual = usuário alterou no painel',
  `note`         TEXT          NULL COMMENT 'Motivo (preenchido apenas em alterações manuais)',
  `created_by`   INT UNSIGNED  NULL,
  `created_by_name` VARCHAR(150) NULL COMMENT 'Nome do usuário (snapshot para não depender de JOIN)',
  `created_at`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `comunicado`   TINYINT(1)    NOT NULL DEFAULT 0 COMMENT '1 = já comunicado à contabilidade',
  `comunicado_em` DATETIME     NULL,
  INDEX `idx_co_sched` (`company`, `schedule_id`),
  INDEX `idx_company_at` (`company`, `created_at`),
  INDEX `idx_comunicado` (`comunicado`, `company`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
