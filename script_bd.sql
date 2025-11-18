CREATE TABLE Palestrante (
    id_palestrante      INT PRIMARY KEY AUTO_INCREMENT,
    nome                VARCHAR(150) NOT NULL,
    formacao            VARCHAR(200),
    empresa             VARCHAR(150),
    bio_resumida        TEXT,
    email               VARCHAR(150) UNIQUE
);

CREATE TABLE Area_Tematica (
    id_area     INT PRIMARY KEY AUTO_INCREMENT,
    nome_area   VARCHAR(100) NOT NULL
);

CREATE TABLE Palestra (
    id_palestra     INT PRIMARY KEY AUTO_INCREMENT,
    titulo          VARCHAR(200) NOT NULL,
    descricao       TEXT,
    horario_inicio  DATETIME NOT NULL,
    duracao_minutos INT NOT NULL,
    
    id_palestrante  INT NOT NULL,
    id_area         INT NOT NULL,

    FOREIGN KEY (id_palestrante) REFERENCES Palestrante(id_palestrante),
    FOREIGN KEY (id_area)        REFERENCES Area_Tematica(id_area)
);

CREATE TABLE Participante (
    id_participante INT PRIMARY KEY AUTO_INCREMENT,
    nome            VARCHAR(150) NOT NULL,
    email           VARCHAR(150) UNIQUE NOT NULL,
    tipo_ingresso   ENUM('Estudante', 'Profissional') NOT NULL,
    data_inscricao  DATE NOT NULL,

    id_palestra     INT NOT NULL,
    cpf_participante CHAR(11) NOT NULL,
    data_registro   DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_palestra) REFERENCES Palestra(id_palestra)
);