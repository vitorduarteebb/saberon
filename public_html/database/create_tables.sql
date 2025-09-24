-- Criar tabelas para o sistema Saber ON

USE saberon;

-- Tabela de cursos
CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    categoria VARCHAR(100),
    carga_horaria INT,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de provas
CREATE TABLE IF NOT EXISTS provas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT,
    nome VARCHAR(255) NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    tempo_limite INT DEFAULT 30,
    tentativas_permitidas INT DEFAULT 3,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

-- Tabela de perguntas
CREATE TABLE IF NOT EXISTS perguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prova_id INT NOT NULL,
    texto TEXT NOT NULL,
    tipo ENUM('multipla', 'verdadeiro_falso', 'dissertativa') DEFAULT 'multipla',
    pontos INT DEFAULT 10,
    tempo_limite INT DEFAULT 30,
    ordem INT DEFAULT 1,
    feedback TEXT,
    randomizar_opcoes BOOLEAN DEFAULT TRUE,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (prova_id) REFERENCES provas(id) ON DELETE CASCADE
);

-- Tabela de opções das perguntas
CREATE TABLE IF NOT EXISTS opcoes_pergunta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pergunta_id INT NOT NULL,
    texto TEXT NOT NULL,
    correta BOOLEAN DEFAULT FALSE,
    ordem INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pergunta_id) REFERENCES perguntas(id) ON DELETE CASCADE
);

-- Tabela de certificados
CREATE TABLE IF NOT EXISTS certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    template_path VARCHAR(500),
    ativo BOOLEAN DEFAULT TRUE,
    disponivel_em ENUM('sempre', '1semana', '2semanas', '3semanas', '1mes', '2meses', '75percent', '80percent', '85percent', '90percent', '95percent', 'prova') DEFAULT 'prova',
    prova_id INT,
    emissao_unica BOOLEAN DEFAULT TRUE,
    imprimir_verso BOOLEAN DEFAULT FALSE,
    ministrado_por VARCHAR(255),
    carga_horaria VARCHAR(100),
    conteudo_programatico TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (prova_id) REFERENCES provas(id) ON DELETE SET NULL
);

-- Tabela de certificados emitidos
CREATE TABLE IF NOT EXISTS certificados_emitidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    certificado_id INT NOT NULL,
    user_id INT NOT NULL,
    data_emissao DATETIME DEFAULT CURRENT_TIMESTAMP,
    hash_verificacao VARCHAR(255),
    status ENUM('ativo', 'revogado') DEFAULT 'ativo',
    FOREIGN KEY (certificado_id) REFERENCES certificados(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabela de provas realizadas
CREATE TABLE IF NOT EXISTS provas_realizadas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prova_id INT NOT NULL,
    user_id INT NOT NULL,
    data_inicio DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_fim DATETIME,
    pontuacao DECIMAL(5,2),
    aprovado BOOLEAN DEFAULT FALSE,
    tentativa INT DEFAULT 1,
    status ENUM('em_andamento', 'concluida', 'abandonada') DEFAULT 'em_andamento',
    FOREIGN KEY (prova_id) REFERENCES provas(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabela de respostas das provas
CREATE TABLE IF NOT EXISTS respostas_prova (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prova_realizada_id INT NOT NULL,
    pergunta_id INT NOT NULL,
    opcao_id INT,
    resposta_texto TEXT,
    correta BOOLEAN DEFAULT FALSE,
    pontos DECIMAL(5,2) DEFAULT 0,
    tempo_resposta INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prova_realizada_id) REFERENCES provas_realizadas(id) ON DELETE CASCADE,
    FOREIGN KEY (pergunta_id) REFERENCES perguntas(id) ON DELETE CASCADE,
    FOREIGN KEY (opcao_id) REFERENCES opcoes_pergunta(id) ON DELETE SET NULL
);

-- Tabela de bounces de email
CREATE TABLE IF NOT EXISTS email_bounces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    tipo VARCHAR(100),
    status VARCHAR(100),
    erro TEXT,
    data_bounce DATETIME DEFAULT CURRENT_TIMESTAMP,
    processado BOOLEAN DEFAULT FALSE
);

-- Inserir alguns dados de exemplo (opcional)
INSERT INTO cursos (nome, descricao, categoria, carga_horaria) VALUES
('Elaboração de Planos e Metas', 'Curso completo sobre planejamento estratégico e definição de metas', 'GESTÃO', 20),
('Marketing Pessoal', 'Estratégias para desenvolver sua marca pessoal', 'DESENVOLVIMENTO PESSOAL', 15),
('Liderança de Equipes', 'Como liderar equipes de alta performance', 'LIDERANÇA', 25);

INSERT INTO provas (curso_id, nome, titulo, descricao) VALUES
(1, 'Avaliação Final - Elaboração de Planos e Metas', 'Avaliação Final - Curso Elaboração de Planos e Metas', 'Prova final do curso de elaboração de planos e metas'),
(2, 'Avaliação Final - Marketing Pessoal', 'Avaliação Final - Marketing Pessoal', 'Prova final do curso de marketing pessoal'),
(3, 'Avaliação Final - Liderança', 'Avaliação Final - Liderança de Equipes', 'Prova final do curso de liderança');

INSERT INTO certificados (curso_id, nome, descricao, prova_id) VALUES
(1, 'Certificado de Elaboração de Planos e Metas', 'Certificado de conclusão do curso de elaboração de planos e metas', 1),
(2, 'Certificado de Marketing Pessoal', 'Certificado de conclusão do curso de marketing pessoal', 2),
(3, 'Certificado de Liderança', 'Certificado de conclusão do curso de liderança', 3);

-- Tabela para vitrines
CREATE TABLE IF NOT EXISTS vitrines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    status ENUM('published', 'draft', 'unlisted', 'hidden') DEFAULT 'draft',
    ordem INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela para produtos das vitrines
CREATE TABLE IF NOT EXISTS vitrine_produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vitrine_id INT NOT NULL,
    produto_id INT,
    produto_nome VARCHAR(255) NOT NULL,
    produto_tipo VARCHAR(100),
    conteudos_count INT DEFAULT 0,
    status ENUM('published', 'draft', 'unlisted', 'hidden') DEFAULT 'published',
    ordem INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vitrine_id) REFERENCES vitrines(id) ON DELETE CASCADE
);

-- Inserir dados de exemplo para vitrines
INSERT INTO vitrines (nome, status, ordem) VALUES
('BÔNUS: Pílulas de Conhecimento', 'published', 1),
('ACESSO RÁPIDO: Meus Cursos', 'unlisted', 2);

INSERT INTO vitrine_produtos (vitrine_id, produto_nome, produto_tipo, conteudos_count, status, ordem) VALUES
(1, 'Pílulas de Conhecimento', 'Séries', 70, 'published', 1),
(2, 'Conteúdo Exclusivo do Afiliado - Nós EAD', 'Cursos', 35, 'unlisted', 1);

-- Tabela para configurações de exibição dos produtos
CREATE TABLE IF NOT EXISTS produto_configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    miniatura_url VARCHAR(500),
    cor_destaque VARCHAR(7) DEFAULT '#ff6b9d',
    ocultar_barra_secoes BOOLEAN DEFAULT FALSE,
    exibir_progresso BOOLEAN DEFAULT TRUE,
    exibir_indices BOOLEAN DEFAULT TRUE,
    exibir_modulos_reduzida BOOLEAN DEFAULT FALSE,
    marcar_como_visto BOOLEAN DEFAULT FALSE,
    ativar_visto BOOLEAN DEFAULT FALSE,
    ocultar_apos_progresso BOOLEAN DEFAULT FALSE,
    tempo_progresso INT DEFAULT 30,
    navegacao VARCHAR(50) DEFAULT 'tipo',
    exibir_titulo BOOLEAN DEFAULT TRUE,
    proximo_produto_texto VARCHAR(255),
    proximo_produto_id INT,
    plural_conteudos VARCHAR(50) DEFAULT 'aulas',
    singular_conteudos VARCHAR(50) DEFAULT 'aula',
    modo_teatro BOOLEAN DEFAULT FALSE,
    video_destaque BOOLEAN DEFAULT FALSE,
    layout VARCHAR(50) DEFAULT '',
    formato VARCHAR(50) DEFAULT '',
    carrossel_modulos BOOLEAN DEFAULT FALSE,
    exibir_titulos BOOLEAN DEFAULT TRUE,
    formato_miniatura VARCHAR(50) DEFAULT 'automatico',
    ativar_banner BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES vitrine_produtos(id) ON DELETE CASCADE
);