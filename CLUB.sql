-- table pour User(Admin,moderateur,membre)
-- table pour books
-- table pour documents
-- table pour reviews
-- table pour progress
-- table session_attendance


CREATE DATABASE lecture_app;
USE lecture_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role enum('administrateur','moderateur,membre') DEFAULT 'membre' ,
    statut enum('actif','inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL,
    description TEXT,
    cover_path VARCHAR(255),
    -- faire une table d'association avec les dates et rejouter le nombres de page total du livre
    page_total INT NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(255) NOT NULL,
    mime VARCHAR(100),
    size INT,
    uploaded_by INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    note INT CHECK (note >= 0 AND note <= 5) ,
    commentaire TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- maj jour de lecture
    UNIQUE (book_id, user_id),
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    
);

CREATE TABLE progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    pourcentage INT  CHECK (pourcentage >= 0 AND pourcentage <= 100) DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- maj jour de lecture
    UNIQUE (book_id, user_id),
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
   
);

-- session de lecture
CREATE TABLE sessions(
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    date_heure DATETIME NOT NULL,
    lien VARCHAR(255),
    lieu VARCHAR(255),
    description TEXT,
    page_lu INT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- session des gens qui participe a la lecture
CREATE TABLE session_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    user_id INT NOT NULL,
    statut enum ('actif','inactif'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (session_id, user_id),
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
 
CREATE TABLE lecture(
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    page_lu INT,
    date_debut DATE,
    date_fin DATE,
    user_id INT NOT NULL
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
