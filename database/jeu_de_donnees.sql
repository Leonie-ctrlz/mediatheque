SET NAMES utf8mb4;

-- =========================================================
-- Documents
-- =========================================================

INSERT INTO documents (id, reference, type, titre, createur, isbn, duree_minutes, numero, statut) VALUES
(1,  'LIV-000001', 'livre',           'Dune',                                     'Frank Herbert',           '9782266320481', NULL, NULL, 'disponible'),
(2,  'LIV-000002', 'livre',           'Les Misérables',                           'Victor Hugo',             '9782070409228', NULL, NULL, 'disponible'),
(3,  'DVD-000001', 'dvd',             'Le Voyage de Chihiro',                     'Hayao Miyazaki',          NULL,            125,  NULL, 'disponible'),
(4,  'MAG-000001', 'magazine',        'Revue Horizons',                           NULL,                      NULL,            NULL, 12,   'disponible'),
(5,  'LIV-000003', 'livre_numerique', 'Initiation à PHP',                         'A. Chariete',             '1564766215746', NULL, NULL, 'disponible'),
(6,  'LIV-000004', 'livre',           'Germinal',                                 'Émile Zola',              '9782070360024', NULL, NULL, 'disponible'),
(7,  'LIV-000005', 'livre',           'Nana',                                     'Émile Zola',              '9782070360031', NULL, NULL, 'disponible'),
(8,  'LIV-000006', 'livre',           'Bel-Ami',                                  'Guy de Maupassant',       '9782253004110', NULL, NULL, 'disponible'),
(9,  'LIV-000007', 'livre',           'La Peste',                                 'Albert Camus',            '9782070360420', NULL, NULL, 'emprunte'),
(10, 'DVD-000002', 'dvd',             'Mon voisin Totoro',                        'Hayao Miyazaki',          NULL,            86,   NULL, 'disponible'),
(11, 'MAG-000002', 'magazine',        'Programmez !',                             NULL,                      NULL,            NULL, 260,  'disponible'),
(12, 'LIV-000008', 'livre',           'Le <b>gras</b> expliqué aux débutants',    'A. Testeur',              '0000000000000', NULL, NULL, 'disponible'),
(13, 'LIV-000009', 'livre',           'Le Tour du monde en quatre-vingts jours',  'Jules Verne',             '9782253006329', NULL, NULL, 'disponible'),
(14, 'LIV-000010', 'livre',           '1984',                                     'George Orwell',           '9782070368228', NULL, NULL, 'disponible'),
(15, 'LIV-000011', 'livre',           'Le Petit Prince',                          'Antoine de Saint-Exupéry','9782070612758', NULL, NULL, 'disponible'),
(16, 'DVD-000003', 'dvd',             'Princesse Mononoké',                       'Hayao Miyazaki',          NULL,            134,  NULL, 'disponible'),
(17, 'DVD-000004', 'dvd',             'Interstellar',                             'Christopher Nolan',       NULL,            169,  NULL, 'disponible'),
(18, 'DVD-000005', 'dvd',             'Inception',                                'Christopher Nolan',       NULL,            148,  NULL, 'disponible'),
(19, 'MAG-000003', 'magazine',        'Science & Vie',                            NULL,                      NULL,            NULL, 1290, 'disponible'),
(20, 'MAG-000004', 'magazine',        'Linux Magazine',                           NULL,                      NULL,            NULL, 270,  'disponible'),
(21, 'LIV-000012', 'livre',           'L''Étranger',                              'Albert Camus',            '9782070360024', NULL, NULL, 'disponible'),
(22, 'LIV-000013', 'livre',           'Les Fleurs du mal',                        'Charles Baudelaire',      '9782253007104', NULL, NULL, 'disponible'),
(23, 'DVD-000006', 'dvd',             'Le Fabuleux Destin d''Amélie Poulain',     'Jean-Pierre Jeunet',      NULL,            122,  NULL, 'disponible'),
(24, 'MAG-000005', 'magazine',        'Géo',                                      NULL,                      NULL,            NULL, 550,  'disponible'),
(25, 'LIV-000014', 'livre',           'Madame Bovary',                            'Gustave Flaubert',        '9782070413119', NULL, NULL, 'disponible');

-- =========================================================
-- Membres
-- =========================================================

INSERT INTO membres (id, numero_carte, nom, email) VALUES
(1, 'MQV-2026-00001', 'Awa Diallo',     'awa.diallo@exemple.fr'),
(2, 'MQV-2026-00002', 'Malik Benali',   'malik.benali@exemple.fr'),
(3, 'MQV-2026-00003', 'Lina Moreau',    'lina.moreau@exemple.fr'),
(4, 'MQV-2025-00004', 'Yanis Fournier', 'yanis.fournier@exemple.fr'),
(5, 'MQV-2026-00005', 'Sofia Petit',    'sofia.petit@exemple.fr');

-- =========================================================
-- Emprunts
-- =========================================================

INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le, rendu_le) VALUES
(9,  3, '2026-11-18', '2026-12-09', NULL),
(10, 2, '2026-11-01', '2026-11-08', '2026-11-07');