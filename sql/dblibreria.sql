-- =========================================================
--  BookManager - Base de datos dblibreria (versión reducida)
--  Tablas: publicadores, tiendas, titulos
--  Basada en la base de datos de ejemplo "pubs" (en español).
--
--  Uso: crea la base de datos (local: dblibreria / remoto: la que
--  te asigne InfinityFree), selecciónala en phpMyAdmin y luego
--  importa este archivo desde la pestaña "Importar".
-- =========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS titulos;
DROP TABLE IF EXISTS tiendas;
DROP TABLE IF EXISTS publicadores;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------
-- Tabla: publicadores (editoriales)
-- ---------------------------------------------------------
CREATE TABLE publicadores (
    id_pub      CHAR(4)      NOT NULL,
    nombre_pub  VARCHAR(40)  NOT NULL,
    ciudad      VARCHAR(20)  NULL,
    estado      CHAR(2)      NULL,
    pais        VARCHAR(30)  NULL DEFAULT 'USA',
    PRIMARY KEY (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- Tabla: tiendas
-- ---------------------------------------------------------
CREATE TABLE tiendas (
    id_tienda      CHAR(4)      NOT NULL,
    nombre_tienda  VARCHAR(40)  NOT NULL,
    direccion      VARCHAR(40)  NULL,
    ciudad         VARCHAR(20)  NULL,
    estado         CHAR(2)      NULL,
    codigo_postal  CHAR(5)      NULL,
    PRIMARY KEY (id_tienda)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- Tabla: titulos (libros)
-- ---------------------------------------------------------
CREATE TABLE titulos (
    id_titulo          VARCHAR(6)     NOT NULL,
    titulo             VARCHAR(80)    NOT NULL,
    tipo               CHAR(12)       NOT NULL DEFAULT 'UNDECIDED',
    id_pub             CHAR(4)        NULL,
    precio             DECIMAL(10,2)  NULL,
    avance             DECIMAL(10,2)  NULL,
    regalias           INT            NULL,
    ventas_anuales     INT            NULL,
    notas              VARCHAR(200)   NULL,
    fecha_publicacion  DATE           NOT NULL,
    PRIMARY KEY (id_titulo),
    KEY idx_titulos_pub (id_pub),
    CONSTRAINT fk_titulos_publicadores
        FOREIGN KEY (id_pub) REFERENCES publicadores (id_pub)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- Datos: publicadores
-- ---------------------------------------------------------
INSERT INTO publicadores (id_pub, nombre_pub, ciudad, estado, pais) VALUES
('0736', 'New Moon Books',        'Boston',     'MA', 'USA'),
('0877', 'Binnet & Hardley',      'Washington', 'DC', 'USA'),
('1389', 'Algodata Infosystems',  'Berkeley',   'CA', 'USA'),
('1622', 'Five Lakes Publishing', 'Chicago',    'IL', 'USA'),
('1756', 'Ramona Publishers',     'Dallas',     'TX', 'USA'),
('9901', 'GGG&G',                 'München',    NULL, 'Germany'),
('9952', 'Scootney Books',        'New York',   'NY', 'USA'),
('9999', 'Lucerne Publishing',    'Paris',      NULL, 'France');

-- ---------------------------------------------------------
-- Datos: tiendas
-- ---------------------------------------------------------
INSERT INTO tiendas (id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal) VALUES
('6380', 'Eric the Read Books',                  '788 Catamaugus Ave.', 'Seattle',   'WA', '98056'),
('7066', 'Barnum''s',                            '567 Pasadena Ave.',   'Tustin',    'CA', '92789'),
('7067', 'News & Brews',                         '577 First St.',       'Los Gatos', 'CA', '96745'),
('7131', 'Doc-U-Mat: Quality Laundry and Books', '24-A Avogadro Way',   'Remulade',  'WA', '98014'),
('7896', 'Fricative Bookshop',                   '89 Madison St.',      'Fremont',   'CA', '90019'),
('8042', 'Bookbeat',                             '679 Carson St.',      'Portland',  'OR', '89076');

-- ---------------------------------------------------------
-- Datos: titulos
-- ---------------------------------------------------------
INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, regalias, ventas_anuales, notas, fecha_publicacion) VALUES
('BU1032', 'The Busy Executive''s Database Guide',                            'business',     '1389', 19.99,  5000.00, 10,  4095, NULL, '1991-06-12'),
('BU1111', 'Cooking with Computers: Surreptitious Balance Sheets',            'business',     '1389', 11.95,  5000.00, 10,  3876, NULL, '1991-06-09'),
('BU2075', 'You Can Combat Computer Stress!',                                 'business',     '0736',  2.99, 10125.00, 24, 18722, NULL, '1991-06-30'),
('BU7832', 'Straight Talk About Computers',                                   'business',     '1389', 19.99,  5000.00, 10,  4095, NULL, '1991-06-22'),
('MC2222', 'Silicon Valley Gastronomic Treats',                               'mod_cook',     '0877', 19.99,     0.00, 12,  2032, NULL, '1991-06-09'),
('MC3021', 'The Gourmet Microwave',                                           'mod_cook',     '0877',  2.99, 15000.00, 24, 22246, NULL, '1991-06-18'),
('MC3026', 'The Psychology of Computer Cooking',                              'UNDECIDED',    '0877',  NULL,     NULL, NULL,  NULL, NULL, '2000-08-06'),
('PC1035', 'But Is It User Friendly?',                                        'popular_comp', '1389', 22.95,  7000.00, 16,  8780, NULL, '1991-06-30'),
('PC8888', 'Secrets of Silicon Valley',                                       'popular_comp', '1389', 20.00,  8000.00, 10,  4095, NULL, '1994-06-12'),
('PC9999', 'Net Etiquette',                                                   'popular_comp', '1389',  NULL,     NULL, NULL,  NULL, NULL, '2000-08-06'),
('PS1372', 'Computer Phobic AND Non-Phobic Individuals: Behavior Variations', 'psychology',   '0877', 21.59,  7000.00, 10,   375, NULL, '1991-10-21'),
('PS2091', 'Is Anger the Enemy?',                                             'psychology',   '0736', 10.95,  2275.00, 12,  2045, NULL, '1991-06-15'),
('PS2106', 'Life Without Fear',                                               'psychology',   '0736',  7.00,  6000.00, 10,   111, NULL, '1991-10-05'),
('PS3333', 'Prolonged Data Deprivation: Four Case Studies',                   'psychology',   '0736', 19.99,  2000.00, 10,  4072, NULL, '1991-06-12'),
('PS7777', 'Emotional Security: A New Algorithm',                             'psychology',   '0736',  7.99,  4000.00, 10,  3336, NULL, '1991-06-12'),
('TC3218', 'Onions, Leeks, and Garlic: Cooking Secrets of the Mediterranean', 'trad_cook',    '0877', 20.95,  7000.00, 10,   375, NULL, '1991-10-21'),
('TC4203', 'Fifty Years in Buckingham Palace Kitchens',                       'trad_cook',    '0877', 11.95,  4000.00, 14, 15096, NULL, '1991-06-12'),
('TC7777', 'Sushi, Anyone?',                                                  'trad_cook',    '0877', 14.99,  8000.00, 10,  4095, NULL, '1991-06-12');
