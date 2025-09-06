-- Tabla editoriales
CREATE TABLE editoriales (
    ideditorial INT AUTO_INCREMENT PRIMARY KEY,
    editorial VARCHAR(100) NOT NULL,
    nacionalidad VARCHAR(50) NOT NULL
) ENGINE = INNODB;

-- Tabla categorias
CREATE TABLE categorias (
    idcategoria INT AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(100) NOT NULL
) ENGINE = INNODB;

-- Tabla subcategorias
CREATE TABLE subcategorias (
    idsubcategoria INT AUTO_INCREMENT PRIMARY KEY,
    subcategoria VARCHAR(100) NOT NULL,
    idcategoria INT NOT NULL,
    CONSTRAINT fk_subcategoria_categoria FOREIGN KEY (idcategoria) REFERENCES categorias(idcategoria)
) ENGINE = INNODB;

-- Tabla recursos (principal)
CREATE TABLE recursos (
    idrecurso INT AUTO_INCREMENT PRIMARY KEY,
    idsubcategoria INT NOT NULL,
    ideditorial INT NOT NULL,
    tipo ENUM('Físico', 'Digital') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    apublicacion YEAR NOT NULL,
    isbn VARCHAR(20) NULL,
    numpaginas INT NULL,
    rutaportada VARCHAR(200) NULL,
    rutarecurso VARCHAR(200) NULL,
    estado ENUM('Bueno', 'Regular', 'Malo') NOT NULL,
    creado DATETIME DEFAULT CURRENT_TIMESTAMP,
    modificado DATETIME NULL,
    CONSTRAINT fk_recurso_subcategoria FOREIGN KEY (idsubcategoria) REFERENCES subcategorias(idsubcategoria),
    CONSTRAINT fk_recurso_editorial FOREIGN KEY (ideditorial) REFERENCES editoriales(ideditorial)
) ENGINE = INNODB;

-- Insertar editoriales
INSERT INTO editoriales (editorial, nacionalidad) VALUES
('Pearson', 'Estados Unidos'),
('McGraw-Hill', 'Estados Unidos'),
('Santillana', 'España'),
('Editorial Norma', 'Colombia'),
('Fondo de Cultura Económica', 'México'),
('Editorial Planeta', 'España');

-- Insertar categorías
INSERT INTO categorias (categoria) VALUES
('Matemáticas'),
('Comunicación'),
('Computación');

-- Insertar subcategorías
INSERT INTO subcategorias (subcategoria, idcategoria) VALUES
('Razonamiento Lógico Matemático', 1),
('Álgebra', 1),
('Trigonométria', 1),
('Razonamiento verbal', 2),
('Composición', 2),
('Redacción', 2),
('Base de datos', 3),
('Sistemas operativos', 3),
('Lenguajes de programación', 3);