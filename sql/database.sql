CREATE DATABASE IF NOT EXISTS recetas_curiosas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE recetas_curiosas;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS culinary_tip;
DROP TABLE IF EXISTS utensil;
DROP TABLE IF EXISTS ingredient;
DROP TABLE IF EXISTS recipe;
DROP TABLE IF EXISTS category;
DROP TABLE IF EXISTS user;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    cuisine_type VARCHAR(80) NOT NULL,
    icon VARCHAR(60) NOT NULL DEFAULT 'fa-utensils',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recipe (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    prep_time INT NOT NULL DEFAULT 30,
    servings INT NOT NULL DEFAULT 4,
    difficulty ENUM('Fácil', 'Media', 'Difícil') NOT NULL DEFAULT 'Media',
    category_id INT NOT NULL,
    user_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_recipe_category
        FOREIGN KEY (category_id) REFERENCES category(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_recipe_user
        FOREIGN KEY (user_id) REFERENCES user(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ingredient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    unit VARCHAR(40) NOT NULL,
    food_group VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE utensil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    material VARCHAR(80) NOT NULL,
    usage_area VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE culinary_tip (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    area VARCHAR(80) NOT NULL,
    level ENUM('Básico', 'Intermedio', 'Avanzado') NOT NULL DEFAULT 'Básico',
    content TEXT NOT NULL,
    user_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tip_user
        FOREIGN KEY (user_id) REFERENCES user(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO user (name, phone, email, password) VALUES
(
    'Luisa Anael Tovar Cortez',
    '7771234567',
    'admin@recetascuriosas.com',
    '$2y$10$F70Q0B/5DTQKtDF7T2c0dub5lubY4L.yx0LyVudt09WoBwtlSMp/i'
),
(
    'Emmanuel de la Peña Hernandez',
    '7779876543',
    'chef@recetascuriosas.com',
    '$2y$10$SfrZWbV27fAPoM93Jyfvre.9W/VNHzoZOU92cTzZvXeJMeED3Edoa'
);

INSERT INTO category (name, description, cuisine_type, icon) VALUES
(
    'Cocina Mexicana Curiosa',
    'Platillos tradicionales con giros creativos, ingredientes regionales y sabores intensos.',
    'Mexicana',
    'fa-pepper-hot'
),
(
    'Platos Fuertes',
    'Recetas principales equilibradas ideales para comidas y cenas especiales.',
    'Internacional',
    'fa-drumstick-bite'
),
(
    'Postres y Repostería',
    'Creaciones dulces artesanales con combinaciones inesperadas de sabores y texturas.',
    'Repostería',
    'fa-cake-candles'
),
(
    'Entradas y Sopas',
    'Acompañamientos ligeros, cremas aromáticas y aperitivos para abrir el apetito.',
    'Fusión',
    'fa-bowl-food'
),
(
    'Bebidas Artesanales',
    'Infusiones, aguas frescas de autor y bebidas calientes con especias naturales.',
    'Mixología sin alcohol',
    'fa-mug-hot'
);

INSERT INTO recipe (title, description, ingredients, instructions, prep_time, servings, difficulty, category_id, user_id) VALUES
(
    'Tacos de Flor de Jamaica Glaseada',
    'Una alternativa sorprendente y llena de sabor: flor de jamaica caramelizada con chile chipotle y cebolla morada sobre tortilla recién hecha.',
    '2 tazas de flor de jamaica hidratada\n1/2 cebolla morada fileteada\n2 dientes de ajo picados\n2 cdas de salsa de chile chipotle\n1 cda de miel de agave\n1 cda de aceite de oliva\nTortillas de maíz y aguacate al gusto',
    '1. Hierve la flor de jamaica 10 minutos, cuela y enjuaga ligeramente para suavizar la acidez.\n2. Sofríe la cebolla morada y el ajo en aceite de oliva durante 4 minutos.\n3. Agrega la flor de jamaica picada, el chipotle y la miel de agave.\n4. Cocina a fuego medio hasta caramelizar (8 minutos).\n5. Sirve en tortillas calientes con rebanadas de aguacate y limón.',
    25,
    4,
    'Fácil',
    1,
    1
),
(
    'Pollo en Salsa de Café y Cacao',
    'Pechugas jugosas bañadas en una reducción aterciopelada de café espresso, cacao amargo y especias cálidas.',
    '4 pechugas de pollo\n1/2 taza de café espresso recién hecho\n1 cda de cacao en polvo sin azúcar\n1 taza de caldo de pollo\n1/2 cebolla blanca picada\n1 pizca de canela y sal de mar\n2 cdas de mantequilla',
    '1. Sella las pechugas salpimentadas en mantequilla 4 minutos por lado y reserva.\n2. En el mismo sartén, acitrona la cebolla hasta transparentar.\n3. Incorpora el café, el caldo de pollo, el cacao y la canela.\n4. Reduce la salsa 10 minutos a fuego bajo hasta espesar ligeramente.\n5. Regresa el pollo al sartén, cocina 6 minutos más y sirve con puré de papa.',
    40,
    4,
    'Media',
    2,
    2
),
(
    'Brownies de Aguacate y Chocolate Amargo',
    'Brownies intensamente húmedos donde el aguacate sustituye a la mantequilla sin dejar rastro de sabor vegetal.',
    '1 aguacate maduro grande\n150 g de chocolate amargo 70%\n2 huevos\n3/4 taza de azúcar mascabado\n1/2 taza de harina de trigo\n1/4 taza de cacao en polvo\n1 cdta de extracto de vainilla\n1 pizca de sal',
    '1. Precalienta el horno a 180 °C y engrasa un molde cuadrado.\n2. Derrite el chocolate a baño María y deja entibiar.\n3. Tritura el aguacate hasta obtener un puré completamente liso.\n4. Mezcla el aguacate con los huevos, el azúcar, la vainilla y el chocolate derretido.\n5. Integra la harina, el cacao y la sal con movimientos envolventes.\n6. Hornea de 22 a 25 minutos, deja enfriar antes de cortar.',
    35,
    8,
    'Fácil',
    3,
    1
),
(
    'Crema Rostizada de Calabaza con Jengibre',
    'Sopa aterciopelada con notas dulces de calabaza horneada, un toque picante de jengibre fresco y pepitas tostadas.',
    '800 g de calabaza de castilla pelada en cubos\n1 zanahoria grande\n1 trozo de jengibre fresco (2 cm)\n1/2 cebolla\n3 tazas de caldo de verduras\n1/2 taza de crema o leche de coco\nPepitas de calabaza tostadas',
    '1. Hornea la calabaza, zanahoria y cebolla con aceite de oliva y sal a 200 °C por 25 minutos.\n2. Licúa las verduras rostizadas con el jengibre rallado y el caldo caliente.\n3. Lleva a una olla a fuego medio, añade la crema y rectifica sazón.\n4. Cocina 5 minutos sin dejar hervir fuerte.\n5. Sirve caliente decorando con pepitas tostadas y un hilo de aceite de oliva.',
    45,
    5,
    'Media',
    4,
    2
),
(
    'Agua Fresca de Pepino, Hierbabuena y Cardamomo',
    'Refrescante bebida aromática que combina frescura cítrica con el perfil exótico del cardamomo molido.',
    '2 pepinos medianos\n1/2 taza de hojas de hierbabuena fresca\nJugo de 4 limones\n3 vainas de cardamomo machacadas\n1.5 litros de agua fría\nAzúcar o miel al gusto\nHielo abundante',
    '1. Infunde las vainas de cardamomo en 1/2 taza de agua caliente por 10 minutos y cuela.\n2. Licúa los pepinos con la hierbabuena, el jugo de limón y 2 tazas de agua.\n3. Cuela sobre una jarra grande y añade el resto del agua y la infusión de cardamomo.\n4. Endulza al gusto, mezcla bien y sirve con mucho hielo.',
    15,
    6,
    'Fácil',
    5,
    1
),
(
    'Risotto de Huitlacoche y Queso Cotija',
    'Fusión italo-mexicana que transforma el hongo de maíz en un risotto cremoso y sofisticado.',
    '1.5 tazas de arroz arborio\n250 g de huitlacoche limpio\n1 litro de caldo de pollo caliente\n1/2 taza de vino blanco seco\n1/2 taza de queso cotija rallado\n1 rama de epazote picado\n1/2 cebolla picada y 2 cdas de mantequilla',
    '1. Sofríe la cebolla con mantequilla hasta transparentar y agrega el arroz arborio para nacararlo 2 minutos.\n2. Vierte el vino blanco y revuelve hasta que se evapore.\n3. Añade el caldo caliente cucharón por cucharón removiendo constantemente.\n4. A mitad de cocción incorpora el huitlacoche salteado con epazote.\n5. Cuando el arroz esté al dente, retira del fuego, integra mantequilla fría y queso cotija.',
    50,
    4,
    'Difícil',
    1,
    2
);

INSERT INTO ingredient (name, unit, food_group, description) VALUES
('Flor de Jamaica', 'tazas', 'Flores y Hierbas', 'Cáliz seco de sabor ácido y afrutado, ideal tanto en bebidas como en guisos glaseados.'),
('Aguacate Hass', 'piezas', 'Frutas y Verduras', 'Fruto cremoso rico en grasas saludables que puede sustituir mantequilla en repostería.'),
('Huitlacoche', 'gramos', 'Hongos y Vegetales', 'Hongo comestible del maíz de sabor terroso y umami, apreciado en la alta cocina mexicana.'),
('Cardamomo Verde', 'vainas', 'Especias y Hierbas', 'Especia aromática con notas cítricas y mentoladas ideal para infusiones y postres.'),
('Cacao Amargo 70%', 'gramos', 'Repostería y Semillas', 'Cacao puro sin azúcar que aporta profundidad tanto en postres como en salsas saladas.'),
('Jengibre Fresco', 'gramos', 'Raíces y Especias', 'Rizoma aromático y ligeramente picante que realza cremas, tés y salteados.');

INSERT INTO utensil (name, material, usage_area, description) VALUES
('Molcajete Tradicional', 'Piedra volcánica', 'Molienda', 'Mortero prehispánico ideal para martajar salsas, especias y chiles liberando aceites esenciales.'),
('Sartén de Hierro Fundido', 'Hierro fundido', 'Cocción', 'Retiene y distribuye el calor de manera uniforme; perfecto para sellar carnes y hornear.'),
('Batidor Globo', 'Acero inoxidable', 'Repostería', 'Incorpora aire en mezclas, salsas y masas ligeras evitando grumos.'),
('Cuchillo de Chef 8"', 'Acero alto carbono', 'Corte', 'Herramienta principal para picar, filetear y trocear verduras y proteínas con precisión.'),
('Termómetro Digital de Cocina', 'Acero y polímero', 'Control Térmico', 'Permite medir la temperatura interna exacta en carnes, chocolates y caramelos.');

INSERT INTO culinary_tip (title, area, level, content, user_id) VALUES
('Suavizar la acidez de la flor de jamaica', 'Técnicas de Cocción', 'Básico', 'Hierve la flor de jamaica 10 minutos, cuela el agua concentrada para bebida y enjuaga brevemente la flor antes de guisarla; así mantiene su textura firme sin resultar demasiado ácida.', 1),
('Usar aguacate en lugar de mantequilla', 'Repostería', 'Básico', 'Procesa el aguacate hasta obtener un puré completamente liso sin grumos antes de integrarlo con chocolate fundido; aporta humedad extra y reduce grasas saturadas.', 1),
('Mantener caliente el caldo para risotto', 'Técnicas de Cocción', 'Intermedio', 'Nunca agregues caldo frío al arroz arborio, ya que corta la cocción e impide que el almidón se libere de forma cremosa. Mantenlo a fuego mínimo en una olla paralela.', 2),
('Sellar proteínas sin que pierdan jugos', 'Sazonado y Cocción', 'Intermedio', 'Seca bien la superficie del pollo o carne con papel absorbente y espera a que el sartén esté bien caliente antes de colocar la pieza; voltea solo cuando se despegue sola.', 2),
('Infusionar especias enteras en bebidas', 'Bebidas Artesanales', 'Avanzado', 'Machaca ligeramente las vainas de cardamomo o pimienta gorda y déjalas reposar 10 minutos en agua a 90 °C en lugar de hervirlas, evitando notas amargas.', 1);
