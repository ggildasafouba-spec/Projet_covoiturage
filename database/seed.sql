USE covoiturage;

INSERT INTO agencies (name) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Bordeaux'),
('Lille');

-- Mot de passe de tous les comptes : password
INSERT INTO users (firstname, lastname, email, password, phone, role) VALUES
('Admin', 'Test', 'admin@test.com', '$2y$10$e0NRhJx1bYlZ0wZc2zj0N.OeU0FhUTrWyd4InENcy9XUG6u.ZY5Uu', '0600000000', 'ADMIN'),
('Jean', 'Dupont', 'user@test.com', '$2y$10$e0NRhJx1bYlZ0wZc2zj0N.OeU0FhUTrWyd4InENcy9XUG6u.ZY5Uu', '0611111111', 'USER'),
('Sonia', 'Martin', 'sonia@test.com', '$2y$10$e0NRhJx1bYlZ0wZc2zj0N.OeU0FhUTrWyd4InENcy9XUG6u.ZY5Uu', '0622222222', 'USER');

INSERT INTO trips (
    departure_agency_id,
    arrival_agency_id,
    departure_datetime,
    arrival_datetime,
    total_places,
    available_places,
    user_id
) VALUES
(1, 2, '2026-03-25 08:00:00', '2026-03-25 12:00:00', 4, 3, 2),
(2, 3, '2026-03-26 09:00:00', '2026-03-26 13:30:00', 5, 2, 3),
(4, 1, '2026-03-28 07:30:00', '2026-03-28 11:30:00', 3, 1, 2);