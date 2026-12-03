-- Saldo informado manualmente (o Nibo mostra o saldo das contas com ~24h de atraso).
-- Substitui o saldo do Nibo no card "Tenho hoje" e no cálculo do fluxo, até ser removido.
CREATE TABLE IF NOT EXISTS `finance_saldo_manual` (
  `company`        VARCHAR(40)  NOT NULL,
  `valor`          DECIMAL(15,2) NOT NULL,
  `nibo_valor_ref` DECIMAL(15,2) NULL COMMENT 'Saldo que o Nibo mostrava quando o ajuste foi feito',
  `updated_by`     INT UNSIGNED NULL,
  `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`company`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
