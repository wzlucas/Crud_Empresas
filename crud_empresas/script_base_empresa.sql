/*Modelo de base de dados inicial para a implementação do CRUD Empresas*/

/* TABELA tipo_turismo */
CREATE TABLE tipo_turismo (
  id INT AUTO_INCREMENT NOT NULL,
  nome VARCHAR(70) NOT NULL,
  CONSTRAINT pk_tipo_turismo PRIMARY KEY (id)
);

/* INSERTs tipo_turismo */
INSERT INTO tipo_turismo (nome) VALUES ('Parque');
INSERT INTO tipo_turismo (nome) VALUES ('Aquário');
INSERT INTO tipo_turismo (nome) VALUES ('Museu');
INSERT INTO tipo_turismo (nome) VALUES ('Restaurante típico');
INSERT INTO tipo_turismo (nome) VALUES ('Show cultural');

/* TABELA cidades */
CREATE TABLE cidades (
  id INT AUTO_INCREMENT NOT NULL,
  nome VARCHAR(70) NOT NULL,
  CONSTRAINT pk_cidades PRIMARY KEY (id)
);

/* INSERTs cidades */
INSERT INTO cidades (nome) VALUES ('Foz do Iguaçu');
INSERT INTO cidades (nome) VALUES ('Rio de Janeiro');
INSERT INTO cidades (nome) VALUES ('São Paulo');
INSERT INTO cidades (nome) VALUES ('Salvador');
INSERT INTO cidades (nome) VALUES ('Curitiba');

/* TABELA empresas */
CREATE TABLE empresas (
  id INT AUTO_INCREMENT NOT NULL,
  nome VARCHAR(100) NOT NULL,
  descricao TEXT NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  id_tipo INT NOT NULL,
  id_cidade INT NOT NULL,
  CONSTRAINT pk_empresas PRIMARY KEY (id),
  CONSTRAINT fk_tipo FOREIGN KEY (id_tipo) REFERENCES tipo_turismo (id),
  CONSTRAINT fk_cidade FOREIGN KEY (id_cidade) REFERENCES cidades (id)
);

/* INSERTs empresas */
INSERT INTO empresas (nome, descricao, telefone, email, id_tipo, id_cidade) VALUES
('AquaRio', 'Maior aquário marinho da América do Sul', '21 4002-8922', 'contato@aquario.com.br', 2, 2),
('Marco das Três Fronteiras', 'Ponto turístico histórico', '45 3521-1022', 'info@marco3fronteiras.com', 5, 1),
('Cataratas do Iguaçu', 'Um dos maiores conjuntos de quedas d’água do mundo', '45 3576-7000', 'contato@cataratasdoiguacu.com.br', 1, 1),
('Restaurante Porto', 'Culinária típica brasileira', '41 3333-4444', 'contato@restauranteporto.com.br', 4, 5),
('Museu da Imagem e do Som', 'Exposição cultural e artística', '41 2222-3333', 'contato@miscuritiba.com.br', 3, 5);


