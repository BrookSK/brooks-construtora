-- Janela de semanas em que cada custo previsto é orçado (NULL = todas as semanas da obra).
-- Fora da janela o orçado da semana é 0; o saldo acumulado continua passando para as semanas seguintes.
ALTER TABLE `painel_obras_custos_previstos`
  ADD COLUMN `semana_inicio` SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT 'Primeira semana da obra em que o custo é distribuído' AFTER `valor_previsto`,
  ADD COLUMN `semana_fim`    SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT 'Última semana da obra em que o custo é distribuído' AFTER `semana_inicio`;
