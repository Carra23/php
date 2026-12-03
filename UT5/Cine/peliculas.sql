CREATE TABLE `peliculas` (
  `id_pelicula` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `director` varchar(255) NOT NULL,
  `año` int(4) NOT NULL
);

INSERT INTO `peliculas` (`id_pelicula`, `titulo`, `director`, `año`) VALUES
(1, 'El padrino', 'Francis Ford Coppola', 1972),
(2, 'Pulp Fiction', 'Quentin Tarantino', 1994),
(3, 'Titanic', 'James Cameron', 1997),
(4, 'Matrix', 'Lana y Lilly Wachowski', 1999),
(5, 'El viaje de Chihiro', 'Hayao Miyazaki', 2001),
(6, 'El señor de los anillos: La comunidad del anillo', 'Peter Jackson', 2001),
(7, 'Amélie', 'Jean-Pierre Jeunet', 2001),
(8, 'Origen', 'Christopher Nolan', 2010),
(9, 'Parásitos', 'Bong Joon-ho', 2019),
(10, 'Casablanca', 'Michael Curtiz', 1942);