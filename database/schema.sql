CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  perfil ENUM('admin','atendente','producao','caixa') NOT NULL DEFAULT 'atendente',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  ultimo_login DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(160) NOT NULL,
  telefone VARCHAR(40) NULL,
  email VARCHAR(160) NULL,
  documento VARCHAR(40) NULL,
  endereco TEXT NULL,
  observacoes TEXT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_clientes_nome (nome),
  INDEX idx_clientes_telefone (telefone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS servicos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(160) NOT NULL,
  categoria VARCHAR(100) NULL,
  preco_base DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  prazo_dias INT NOT NULL DEFAULT 2,
  descricao TEXT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_servicos_nome (nome),
  INDEX idx_servicos_nome (nome),
  INDEX idx_servicos_categoria (categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ordens_servico (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero VARCHAR(40) NOT NULL UNIQUE,
  cliente_id INT NOT NULL,
  usuario_id INT NULL,
  data_entrada DATE NOT NULL,
  previsao_entrega DATE NULL,
  data_entrega DATETIME NULL,
  tipo_entrega ENUM('retirada','entrega') NOT NULL DEFAULT 'retirada',
  status ENUM('recebida','analise','lavagem','secagem','passadoria','pronta','entregue','cancelada') NOT NULL DEFAULT 'recebida',
  subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  desconto DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  acrescimo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  valor_pago DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status_pagamento ENUM('aberto','parcial','pago') NOT NULL DEFAULT 'aberto',
  observacoes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_os_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  CONSTRAINT fk_os_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_os_status (status),
  INDEX idx_os_previsao (previsao_entrega),
  INDEX idx_os_pagamento (status_pagamento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ordem_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ordem_id INT NOT NULL,
  servico_id INT NOT NULL,
  peca VARCHAR(160) NOT NULL,
  cor_marca VARCHAR(160) NULL,
  quantidade INT NOT NULL DEFAULT 1,
  valor_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  observacoes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_item_os FOREIGN KEY (ordem_id) REFERENCES ordens_servico(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_servico FOREIGN KEY (servico_id) REFERENCES servicos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pagamentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ordem_id INT NOT NULL,
  usuario_id INT NULL,
  valor DECIMAL(10,2) NOT NULL,
  forma_pagamento VARCHAR(60) NOT NULL,
  data_pagamento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  observacoes TEXT NULL,
  CONSTRAINT fk_pag_os FOREIGN KEY (ordem_id) REFERENCES ordens_servico(id) ON DELETE CASCADE,
  CONSTRAINT fk_pag_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_pag_data (data_pagamento),
  INDEX idx_pag_forma (forma_pagamento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS os_movimentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ordem_id INT NOT NULL,
  usuario_id INT NULL,
  status VARCHAR(40) NOT NULL,
  observacao TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mov_os FOREIGN KEY (ordem_id) REFERENCES ordens_servico(id) ON DELETE CASCADE,
  CONSTRAINT fk_mov_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS configuracoes (
  chave VARCHAR(80) PRIMARY KEY,
  valor TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

