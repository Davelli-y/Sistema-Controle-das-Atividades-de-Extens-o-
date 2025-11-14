-- 01_extensao.sql
CREATE DATABASE IF NOT EXISTS extencao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE extencao;

-- Tabela de usuários (aluno, professor, admin)
CREATE TABLE IF NOT EXISTS usuarios (
  id INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  login VARCHAR(50) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  ra VARCHAR(30) DEFAULT NULL,
  tipo ENUM('aluno','professor','admin') NOT NULL DEFAULT 'aluno',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Projetos
CREATE TABLE IF NOT EXISTS projetos (
  id INT NOT NULL AUTO_INCREMENT,
  titulo VARCHAR(255) NOT NULL,
  tematica TEXT,
  descricao TEXT,
  objetivos TEXT,
  publico_alvo VARCHAR(255),
  carga_horaria_total INT DEFAULT 0,
  criado_por INT DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (criado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Relacionamento projeto <-> professor (N:N)
CREATE TABLE IF NOT EXISTS projetos_responsaveis (
  id_projeto INT NOT NULL,
  id_professor INT NOT NULL,
  PRIMARY KEY (id_projeto, id_professor),
  FOREIGN KEY (id_projeto) REFERENCES projetos(id) ON DELETE CASCADE,
  FOREIGN KEY (id_professor) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Iniciativas vinculadas a projetos
CREATE TABLE IF NOT EXISTS iniciativas (
  id INT NOT NULL AUTO_INCREMENT,
  id_projeto INT NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  carga_horaria INT DEFAULT 0,
  data_inicio_prev DATE DEFAULT NULL,
  data_fim_prev DATE DEFAULT NULL,
  data_inicio_efet DATE DEFAULT NULL,
  data_fim_efet DATE DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (id_projeto) REFERENCES projetos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inscrições de alunos em iniciativas (aluno <-> iniciativa)
CREATE TABLE IF NOT EXISTS estudantes_iniciativas (
  id INT NOT NULL AUTO_INCREMENT,
  id_estudante INT NOT NULL,
  id_iniciativa INT NOT NULL,
  inscrito_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_aluno_iniciativa (id_estudante, id_iniciativa),
  FOREIGN KEY (id_estudante) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (id_iniciativa) REFERENCES iniciativas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Comprovantes de participação/enviado pelos alunos
CREATE TABLE IF NOT EXISTS comprovantes (
  id INT NOT NULL AUTO_INCREMENT,
  id_inscricao INT NOT NULL,
  nome_arquivo VARCHAR(255) NOT NULL,
  path_arquivo VARCHAR(255) NOT NULL,
  mime VARCHAR(100) DEFAULT NULL,
  tamanho INT DEFAULT 0,
  status ENUM('pendente','validado','rejeitado') NOT NULL DEFAULT 'pendente',
  id_professor_validou INT DEFAULT NULL,
  observacao TEXT DEFAULT NULL,
  data_submissao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_validacao DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (id_inscricao) REFERENCES estudantes_iniciativas(id) ON DELETE CASCADE,
  FOREIGN KEY (id_professor_validou) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Índices úteis
CREATE INDEX idx_iniciativas_projeto ON iniciativas(id_projeto);
CREATE INDEX idx_estudantes_iniciativas_aluno ON estudantes_iniciativas(id_estudante);
CREATE INDEX idx_comprovantes_inscricao ON comprovantes(id_inscricao);

-- Exemplo: instruções para inserir um professor e um aluno de teste.
-- Substitua os hashes abaixo com os gerados por password_hash() no PHP antes de importar, ou remova essas linhas e crie usuários via interface.

-- INSERT INTO usuarios (nome, login, senha, tipo) VALUES ('Prof Teste', 'prof', '$2y$10$EXEMPLO_HASH_PROF', 'professor');
-- INSERT INTO usuarios (nome, login, senha, ra, tipo) VALUES ('Aluno Teste', 'aluno', '$2y$10$EXEMPLO_HASH_ALUNO', '20251234', 'aluno');
