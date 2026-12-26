insert into categorie (nom)
values('Aromatique'),("Plante d'intérieur"),('Arbre fruitier'),('Succulente'),('Plante ornementale'),('Plante aquatique');
insert into client (nom , ville , telephone , email ) 
values ('Youssef Alami' , 'Casablanca' , '0661234501' ,'youssef.alami@gmail.com'),
('Salma Bennani', 'Rabat', '0661234502' ,'salma.bennani@gmail.com'),
('Karim Tazi' , 'Marrakech' , '0661234503' , 'karim.tazi@gmail.com'),
('Nadia El Fassi','Fès', '0661234504' ,'nadia.elfassi@gmail.com'),
('Omar Chraibi', 'Casablanca' , '0661234505' ,'omar.chraibi@gmail.com'),
('Imane Berrada' , 'Tanger' , '0661234506' , 'imane.berrada@gmail.com'),
('Hamza Idrissi' , 'Rabat' , '0661234507' , 'hamza.idrissi@gmail.com'), 
('Leila Ouazzani' , 'Agadir' , '0661234508' , 'leila.ouazzani@gmail.com');
INSERT INTO fournisseur (nom , ville , telephone)
values
 ('Pépinière Atlas' , 'Pépinière Atlas' ,'0524112233'),
('Jardins du Souss' , 'Agadir' ,'0528445566'),
('Flora Maroc' , 'Casablanca' ,'0522778899') ,
("Serres de l'Oriental" , 'Oujda' ,'0536001122');
INSERT INTO plante (nom, categorie, prix, stock, seuil_alerte, image_plant) VALUES
('Menthe Poivrée', 1, 20.00, 3, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/72/Pfefferminze_natur_peppermint.jpg/500px-Pfefferminze_natur_peppermint.jpg'),
('Basilic Grand Vert', 1, 19.00, 23, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/9/97/Ocimum_basilicum_8zz.jpg/500px-Ocimum_basilicum_8zz.jpg'),
('Romarin Officinal', 1, 15.50, 53, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a3/Rosemary_in_bloom.JPG/500px-Rosemary_in_bloom.JPG'),
('Sauge Officinale', 1, 30.00, 0, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/7f/%28MHNT%29_Salvia_officinalis_flowers.jpg/500px-%28MHNT%29_Salvia_officinalis_flowers.jpg'),
('Monstera Deliciosa', 2, 69.50, 30, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2e/Monstera_deliciosa2.jpg/500px-Monstera_deliciosa2.jpg'),
('Ficus Elastica', 2, 112.00, 44, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/16/Ficus_elastica_leaves_02.JPG/500px-Ficus_elastica_leaves_02.JPG'),
('Calathea Orbifolia', 2, 257.00, 2, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/fa/Calathea_orbifolia_2.jpg/500px-Calathea_orbifolia_2.jpg'),
('Pothos Doré', 2, 141.50, 13, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/62/Money_Plant_%28Epipremnum_aureum%29_4.jpg/500px-Money_Plant_%28Epipremnum_aureum%29_4.jpg'),
('Olivier Picholine Marocaine', 3, 390.00, 44, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2d/Olea_europaea_cuspidata-africana_Cape_Town.JPG/500px-Olea_europaea_cuspidata-africana_Cape_Town.JPG'),
('Citronnier Quatre Saisons', 3, 338.50, 16, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e4/P1030323.JPG/500px-P1030323.JPG'),
('Grenadier Sefri', 3, 415.00, 1, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/6a/Pomegranate_Juice_%282019%29.jpg/500px-Pomegranate_Juice_%282019%29.jpg'),
('Figuier Commun', 3, 350.50, 50, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2e/Ficus_carica_L%2C_1771.jpg/500px-Ficus_carica_L%2C_1771.jpg'),
('Aloe Vera', 4, 92.00, 63, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/ca/ALOE_VERA_EN_FLEUR_-_4.jpg/500px-ALOE_VERA_EN_FLEUR_-_4.jpg'),
('Arbre de Jade', 4, 35.50, 20, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/5a/Crassula_ovata_700.jpg/500px-Crassula_ovata_700.jpg'),
('Echeveria Elegans', 4, 81.00, 4, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/5d/Echeveria_elegans_-_1.png/500px-Echeveria_elegans_-_1.png'),
('Figuier de Barbarie', 4, 26.00, 44, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/d4/Dikenli_%C4%B0ncir_%28Opuntia_ficus-indica%29_Gaziantep_Turkey.IMG_1104.jpg/500px-Dikenli_%C4%B0ncir_%28Opuntia_ficus-indica%29_Gaziantep_Turkey.IMG_1104.jpg'),
('Lavande Officinale', 5, 80.00, 44, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/40/Lavandula_angustifolia_-_K%C3%B6hler%E2%80%93s_Medizinal-Pflanzen-087.jpg/500px-Lavandula_angustifolia_-_K%C3%B6hler%E2%80%93s_Medizinal-Pflanzen-087.jpg'),
('Jasmin Blanc', 5, 165.50, 4, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/6e/Jasminum_officinale_-_Bot._Mag._31%2C_1787.jpg/500px-Jasminum_officinale_-_Bot._Mag._31%2C_1787.jpg'),
('Bougainvillier Violet', 5, 71.00, 54, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/ae/Starr_030418-0061_Bougainvillea_spectabilis.jpg/500px-Starr_030418-0061_Bougainvillea_spectabilis.jpg'),
('laurier rose', 5, 112.00, 44, 5, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/cc/Nerium_oleander_flowers_leaves.jpg/500px-Nerium_oleander_flowers_leaves.jpg');
INSERT INTO commande  ( date_commande , status_commande , client_id )
values
( '2026-11-02' , 'livree' , 1  ) ,
('2026-11-05' , 'livree' , 2)  , 
('2026-11-08' , 'annulee' , 3) , 
( '2026-11-12' , 'livree' , 4) , 
('2026-11-15' , 'en_attente' , 5 ) , 
('2026-11-20' , 'livree' , 1) , 
('2026-11-25' , 'livree' , 6) , 
('2026-12-01' , 'en_attente' , 7 ) , 
('2026-12-05' , 'livree' , 3 ), 
('2026-12-10' , 'annulee' , 2); 
INSERT INTO plante_fournisseur (plante_id , fournisseur_id , prix_achat )
values (1 , 1 , 12.00 ) ,
(1,3,10.00) ,
(2,3 ,11.00) , 
(3 , 1 , 9.00) , 
(4 ,1 , 18.00 ) , 
( 4 , 2 , 16.00 ) , 
( 5 , 3 , 40.00 ) , 
(5 , 4 ,45.00 ) , 
(6 ,3 , 70.00) ,
(7 , 3 , 160.00) , 
(8,4, 85.00) , 
(9,1 , 250.00) , 
(9,2 , 230.00) ,
(9,4 , 260.00), 
(10 , 2 , 210.00),
(11 , 1 , 270.00),
(12 ,2 , 220.00),
(13 , 2 , 55.00), 
(14 , 4 , 20.00),
(15 , 4 ,  48.00),
(16 ,2 ,14.00) ,
 (16 ,1 ,15.00) ,
 (17 ,1 , 45.00) , 
 (18 ,3 ,100.00),
 (19,4,42.00),
 (20 , 3 ,68.00);

 INSERT INTO plante_commande (plante_id , commande_id , quantite , prix_unitaire)
 values 
 (1,1,3,20.00),
 (5,1,1,69.50),
 (9,2,1,390.00),
 (3,2,4,15.50) ,
 (7,3,1,257.00),
 (13,4,2,92.00),
 (14,4,3,35.50),
 (2,4,5,19.00),
 (17,5,2,80.00),
 (1,6,2,20.00),
 (6,6,1,112.00),
 (10,7,1,338.50),
 (16,7,6,26.00),
 (18,8,1,165.50),
 (19,8,2,71.00),
 (12,9,1,350.50),
 (1,9,4,20.00),
 (4,9,2,30.00),
 (8,10,1,141.50),
 (11,10,1,415.00); 



 
