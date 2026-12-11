-- Atualização aditiva. Selecione a base TROTIX existente antes de executar.
-- Recuperação por conta: um único pedido vigente, com prazo e vínculo à credencial original.
CREATE TABLE IF NOT EXISTS recuperacoes (
  cliente_id INT UNSIGNED PRIMARY KEY,
  token_hash CHAR(64) UNIQUE,
  assinatura CHAR(64) NOT NULL,
  solicitado_em DATETIME NOT NULL,
  expira_em DATETIME NOT NULL,
  CONSTRAINT fk_recuperacoes_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;
