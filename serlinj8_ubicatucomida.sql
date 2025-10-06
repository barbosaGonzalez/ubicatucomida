-- phpMyAdmin SQL Dump
-- version 4.0.10.7
-- http://www.phpmyadmin.net
--
-- Servidor: localhost
-- Tiempo de generación: 18-10-2015 a las 02:46:43
-- Versión del servidor: 5.1.62-rel13.3-log
-- Versión de PHP: 5.4.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `serlinj8_ubicatucomida`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE IF NOT EXISTS `carrito` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `platillo` varchar(255) NOT NULL,
  `ingredientes` varchar(255) NOT NULL,
  `calorias` double(4,2) NOT NULL,
  `precio` double(4,2) NOT NULL,
  `id_usuario` int(10) NOT NULL,
  `id_restaurante` int(10) NOT NULL,
  `cuantas_personas` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ci_sesion`
--

CREATE TABLE IF NOT EXISTS `ci_sesion` (
  `id` varchar(40) NOT NULL DEFAULT '0',
  `ip_address` varchar(16) NOT NULL DEFAULT '0',
  `user_agent` varchar(120) NOT NULL,
  `timestamp` int(10) unsigned NOT NULL DEFAULT '0',
  `data` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `ci_sesion`
--

INSERT INTO `ci_sesion` (`id`, `ip_address`, `user_agent`, `timestamp`, `data`) VALUES
('0032ca23dfca96c1bc4ee52586f9cfed856093ff', '66.249.73.152', '', 1444832722, '__ci_last_regenerate|i:1444832722;'),
('01c9679c6d6690ed19cb685e03864fd5d11650f8', '66.249.65.250', '', 1445096118, '__ci_last_regenerate|i:1445096118;'),
('05db09f9c0eb123e810f12d0399c8c2cf2368f07', '201.164.238.19', '', 1444777889, '__ci_last_regenerate|i:1444777817;'),
('0756631856371e08db202238a8159cc2f9fb3e42', '201.138.100.194', '', 1444627445, '__ci_last_regenerate|i:1444627445;'),
('0825d8dc29d1290332e2e4113ab33abe50b00d0d', '201.164.238.19', '', 1444766974, '__ci_last_regenerate|i:1444766819;'),
('08995be42206f494df7de63091a00593b11e6043', '177.231.204.62', '', 1444425315, '__ci_last_regenerate|i:1444425215;'),
('0a78c34c0c5a36910a60d1a92392083ab1d749ab', '66.249.65.215', '', 1444577219, '__ci_last_regenerate|i:1444577219;'),
('0d44103457060c3b1dc3f39df14d87a0202284e5', '66.249.73.152', '', 1445005133, '__ci_last_regenerate|i:1445005133;'),
('0e50035b017e9bf9a51c276c1f66fdf499b3f655', '66.249.65.250', '', 1444431337, '__ci_last_regenerate|i:1444431337;'),
('0f0b11bdd0d5dc7ffaf4c27d09b9dd3a97edc355', '66.249.65.131', '', 1444690347, '__ci_last_regenerate|i:1444690347;'),
('0f72aadb16e97b16349335f48cb225516f05fe6c', '177.246.202.232', '', 1444831777, '__ci_last_regenerate|i:1444831777;'),
('11a68fcf45054449a82c293f5c2f98b76aaf3c04', '189.182.117.36', '', 1444779081, '__ci_last_regenerate|i:1444778790;idUser|s:1:"1";nivel|s:1:"3";nick|s:8:"ejimenez";nombre_completo|s:23:"Eduardo Jiménez Osorio";direccion|s:19:"Matamoros 73 Centro";foto|s:11:"profile.jpg";'),
('124d23bdc435e7014fe8f0e83cd18ede4ac42661', '187.139.80.21', '', 1444588247, '__ci_last_regenerate|i:1444588247;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('14cb095ff256589b284f69d723d5fedeaac35c62', '177.246.178.184', '', 1444680819, '__ci_last_regenerate|i:1444680819;'),
('175fca753db88cb624f05e99699402b4fdf43bce', '187.204.120.202', '', 1444703166, '__ci_last_regenerate|i:1444703166;'),
('17e592fff239955d0332ec1c6e0c0dbde604de73', '66.249.65.243', '', 1444514609, '__ci_last_regenerate|i:1444514609;'),
('1889f085978b2f1c0198c5f91b633f8fe93fea46', '177.246.178.184', '', 1444848890, '__ci_last_regenerate|i:1444848888;'),
('19985254f80d952485efbf5f5b08ed5b59ef21bd', '201.138.100.194', '', 1444709074, '__ci_last_regenerate|i:1444709074;'),
('1a332f35a291d70633f272b75bf18cbe46ebd0e5', '201.138.100.194', '', 1445119924, '__ci_last_regenerate|i:1445119924;'),
('1b166bd85aa8ac1a87197e59872233baa46e6b66', '66.249.65.250', '', 1444752499, '__ci_last_regenerate|i:1444752498;'),
('1bbf77b0b875a32d9d2fcf93d138dc4f680c0153', '66.249.65.131', '', 1444615793, '__ci_last_regenerate|i:1444615793;'),
('1c331a2d8c2c95ddc475910fef7968a8d721694f', '201.138.100.194', '', 1445060497, '__ci_last_regenerate|i:1445060496;'),
('1e3b737f56850949f9ccc36b25714518f4573ba3', '177.246.178.184', '', 1444916772, '__ci_last_regenerate|i:1444916491;'),
('1eced204401e0b8e810487e953ce3ba5d2bdd149', '189.182.117.36', '', 1444779328, '__ci_last_regenerate|i:1444779121;idUser|s:1:"1";nivel|s:1:"3";nick|s:8:"ejimenez";nombre_completo|s:23:"Eduardo Jiménez Osorio";direccion|s:19:"Matamoros 73 Centro";foto|s:11:"profile.jpg";'),
('1f1bf2ddd71f8021fd9676921bf261daa15ec104', '66.249.65.243', '', 1444521011, '__ci_last_regenerate|i:1444521011;'),
('20bac7339d2d5be3467cd72967e8323756e704b5', '177.246.178.184', '', 1444670490, '__ci_last_regenerate|i:1444670407;'),
('249e2306d6d7c8d705b0a11667740b8a1490e8df', '66.102.7.253', '', 1444658025, '__ci_last_regenerate|i:1444657849;'),
('2514cc4f15ef0fd9dba34ab6fc731c029d85ed48', '189.182.15.225', '', 1444520556, '__ci_last_regenerate|i:1444520531;idUser|s:1:"3";nivel|s:1:"3";nick|s:8:"marineri";nombre_completo|s:25:"Maria Guadalupe Neri Ceja";direccion|s:30:"Gutierre Tibon #71 La Estancia";foto|s:11:"profile.jpg";'),
('25b28b6071ab2375a01512c37ed674cc96ed21b3', '183.206.166.17', '', 1445112368, '__ci_last_regenerate|i:1445112367;'),
('260cde8fdf0e4ac225384f3950917299d1e9d6f9', '66.249.65.250', '', 1444909098, '__ci_last_regenerate|i:1444909098;'),
('27922490659995c9893a24b49fc7aedac0cd718e', '201.164.234.203', '', 1444420537, '__ci_last_regenerate|i:1444420514;'),
('27f2d4fe0c199a27be7b2bb15e37b32d036f8edb', '66.249.65.250', '', 1444752499, '__ci_last_regenerate|i:1444752499;'),
('29c8c658d7fc527a2996f7ad605298d593bf742c', '159.16.237.82', '', 1444787682, '__ci_last_regenerate|i:1444787682;'),
('2d163f81e236bd25c6021e713d0e650eacfa9c57', '177.246.178.184', '', 1444415258, '__ci_last_regenerate|i:1444415258;'),
('2fdd311ea5f20967b3e8c7ca0e462e4854c8961c', '66.249.65.243', '', 1444498322, '__ci_last_regenerate|i:1444498322;'),
('2ff34d5a5a907398165964942669075c28db6ddb', '148.213.41.166', '', 1444759472, '__ci_last_regenerate|i:1444759251;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('306522d2f54220e5d3f52bb585c61202033a6b49', '54.197.127.55', '', 1444692013, '__ci_last_regenerate|i:1444692013;'),
('307ed0338225c326b8128accae22b76a3264bdab', '66.249.65.243', '', 1444431146, '__ci_last_regenerate|i:1444431146;'),
('34a9a255cf689ca7be6161eb0b74ddda2ce5955b', '66.249.65.208', '', 1444453927, '__ci_last_regenerate|i:1444453927;'),
('36661a284725ab9ca94efd0b0759762bb89419a7', '201.164.234.203', '', 1444582281, '__ci_last_regenerate|i:1444582281;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('389078686d2dbb375f02de323529c40770813d27', '189.182.117.36', '', 1444670806, '__ci_last_regenerate|i:1444670806;'),
('38b17f86db89ac50c578db179e7500bd7a3edc9f', '201.138.100.194', '', 1444795977, '__ci_last_regenerate|i:1444795977;'),
('391c72b522e07ab08c35a596bbe75104e2cbd61c', '66.249.65.222', '', 1444792148, '__ci_last_regenerate|i:1444792148;'),
('3bbfdfabc8e8ae1daa35a603809de43760d41704', '177.246.178.184', '', 1444777584, '__ci_last_regenerate|i:1444777456;'),
('3ed662270671c7c8f4e097ea6c5dba51f0876bc4', '66.249.65.243', '', 1445070123, '__ci_last_regenerate|i:1445070123;'),
('3ef035b87c6406c887faa37f40f3f39e73a59424', '201.138.100.194', '', 1444943084, '__ci_last_regenerate|i:1444943084;'),
('3fbec2ad0ee81afa65cc404178becc1b5965d9d8', '187.148.46.244', '', 1445053374, '__ci_last_regenerate|i:1445053374;'),
('42b2dd1cb0b4f7ec59a8d24e280fcfdec9b11b14', '148.213.165.72', '', 1444747071, '__ci_last_regenerate|i:1444746825;idUser|s:1:"3";nivel|s:1:"3";nick|s:8:"marineri";nombre_completo|s:25:"Maria Guadalupe Neri Ceja";direccion|s:30:"Gutierre Tibon #71 La Estancia";foto|s:11:"profile.jpg";'),
('42e295984fd10f4df0e269c47403eab0531a89cf', '187.204.75.168', '', 1444619280, '__ci_last_regenerate|i:1444619147;'),
('433f65dfe56dd21762ae7b9477be3a9f39cd2720', '66.249.73.152', '', 1444832722, '__ci_last_regenerate|i:1444832722;'),
('442012f1a1a20003188d82537903b79daf795939', '201.138.100.194', '', 1444942680, '__ci_last_regenerate|i:1444942680;'),
('4781a5672b33c76d370e6c4be7b34974b895f16e', '66.249.65.250', '', 1444573838, '__ci_last_regenerate|i:1444573838;'),
('4b328123d527bcebbb2e12edd7c96cd38ccb395e', '189.164.95.55', '', 1444785429, '__ci_last_regenerate|i:1444785429;'),
('4b6e1b959d75b302feb8027f61ba371b2dfabe07', '201.138.100.194', '', 1444942078, '__ci_last_regenerate|i:1444942078;'),
('4c3da78e1df56534495924158d26ff4d98bd0b25', '177.246.178.184', '', 1444418351, '__ci_last_regenerate|i:1444418351;'),
('4eff5fa6b966fad129ddfd8207d4ef1e2409c2d5', '201.138.100.194', '', 1444596688, '__ci_last_regenerate|i:1444596456;'),
('4f0ee7362ca07d3d2d967030571fe1b8f22bf4bf', '148.213.165.48', '', 1444412085, '__ci_last_regenerate|i:1444412068;'),
('4fd8d9ed84b56f3a6789d712a181d7e468c0f06a', '66.102.7.246', '', 1444485451, '__ci_last_regenerate|i:1444485241;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('502a27c2917d9d1e228f4b33e003a501971f20a7', '177.246.178.184', '', 1444487177, '__ci_last_regenerate|i:1444487177;'),
('502d732082cd3d4d521b11a66381798a1cb7a514', '107.189.60.78', '', 1444561097, '__ci_last_regenerate|i:1444561096;'),
('506f1917e611a6a5e8b12ae39a48c34a0d621d3a', '66.249.65.243', '', 1444468939, '__ci_last_regenerate|i:1444468939;'),
('50d1de4acc5fff327db5c72b35c6f3193ca3e974', '66.249.65.243', '', 1445005783, '__ci_last_regenerate|i:1445005783;'),
('5160b8b554c14dadff7c170ef4df5cbec5080ecd', '201.138.100.194', '', 1444424631, '__ci_last_regenerate|i:1444424631;'),
('5230a1bcf9278e446e953dbd2bdeb17d9cc71983', '112.94.145.190', '', 1444581678, '__ci_last_regenerate|i:1444581678;'),
('5272aec1851ccda664a5cbe138f8643a250fb02a', '66.249.65.250', '', 1444465272, '__ci_last_regenerate|i:1444465272;'),
('57b7c119f46db06f95d2d9de4932d1190561937b', '177.246.178.184', '', 1444847514, '__ci_last_regenerate|i:1444847514;'),
('57c6bafb2cc2a5906bfbf8832cd04ad80877f91a', '187.204.105.222', '', 1444499747, '__ci_last_regenerate|i:1444499747;'),
('57de1641b3f76976721ec33a43074cf8045b14ff', '207.46.13.30', '', 1444960328, '__ci_last_regenerate|i:1444960328;'),
('585cd61b25078da0860d697e66f4d6b3e4e333a3', '177.231.204.62', '', 1444626786, '__ci_last_regenerate|i:1444626786;'),
('5aefb0755a108ab9094aad3dc164251ca64907ec', '66.249.65.208', '', 1444653402, '__ci_last_regenerate|i:1444653402;'),
('5b0abe1dafc8ac87d49074b3297793af0c57f0c6', '66.249.65.131', '', 1444498322, '__ci_last_regenerate|i:1444498321;'),
('5b12f3204b2c184b980d4c22f02691e81d8bdbf5', '189.182.117.36', '', 1444671286, '__ci_last_regenerate|i:1444671235;'),
('5bbd48429b1d995aafd8b5c0ad0503ede5210c1d', '201.138.100.194', '', 1444974404, '__ci_last_regenerate|i:1444974404;'),
('5c3d6b5a7ae25ed5e499d965d9e8d4044a6c0a3c', '66.249.65.243', '', 1444418107, '__ci_last_regenerate|i:1444418107;'),
('5c49c41e97051aed940c828ec1166197bf387077', '66.249.65.243', '', 1444963933, '__ci_last_regenerate|i:1444963933;'),
('5e0d97ec75df32e7e83a62286bbbf350110e97db', '177.246.202.232', '', 1444873802, '__ci_last_regenerate|i:1444873802;'),
('5f3bf363bf0314e355a7317b9deea8c6a1a34e9f', '66.249.65.208', '', 1444653402, '__ci_last_regenerate|i:1444653402;'),
('60dfd0c4eb9d52b0116167ab9e7bdd0cbb3f031c', '52.0.89.236', '', 1444584148, '__ci_last_regenerate|i:1444584148;'),
('626e8cb476921253a7f923abe8674fd2c935c3f4', '189.182.117.36', '', 1444858267, '__ci_last_regenerate|i:1444857997;'),
('64a64df130e2821f246b880671d8aa807c63771b', '201.138.100.194', '', 1444626458, '__ci_last_regenerate|i:1444626458;'),
('6501cc5843f2c934d0b89fba11963da13232e3fb', '177.246.178.184', '', 1444778054, '__ci_last_regenerate|i:1444778054;'),
('651a0a5d58322e398720b5990fb0d14d545efdae', '201.164.234.203', '', 1444420993, '__ci_last_regenerate|i:1444420990;'),
('6779de43560fceb4ebdfd92e6d20d08e5d7be99a', '177.246.177.208', '', 1444847547, '__ci_last_regenerate|i:1444847547;'),
('6784489342024e731aed582fef38b72432e24ff6', '66.102.7.134', '', 1444482597, '__ci_last_regenerate|i:1444482442;'),
('67de22284e42159db55af6dd0395d41b2f4b468a', '187.148.85.225', '', 1444767239, '__ci_last_regenerate|i:1444767207;'),
('67f591b486c46a60d35c5088c37be80a479b1bfd', '201.164.234.203', '', 1444574612, '__ci_last_regenerate|i:1444574421;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('6a30abd3a006c6606606f0a7fb693c415b824c6b', '187.148.46.244', '', 1445054420, '__ci_last_regenerate|i:1445054408;'),
('6de0011eaa45dcc2d268a88728191d8a598dcb8f', '66.102.6.135', '', 1444941378, '__ci_last_regenerate|i:1444941378;'),
('6e4d4cba6178e00cfe08f41e4a656964b4e7dacf', '201.138.100.194', '', 1444624827, '__ci_last_regenerate|i:1444624827;'),
('6e6fdeb4c296385dccc3154b9b490a84e87c8203', '148.213.181.120', '', 1444661821, '__ci_last_regenerate|i:1444661802;'),
('6ec6377f7f6b5c4380273370ac47ddbde62052b5', '187.148.46.244', '', 1445051722, '__ci_last_regenerate|i:1445051722;'),
('6f5b81c771463b16e12bb815d97cd687acb01aff', '201.138.100.194', '', 1444542756, '__ci_last_regenerate|i:1444542756;'),
('7238c4911752357f4af509b459c613b7e2c56046', '66.249.65.243', '', 1445029964, '__ci_last_regenerate|i:1445029964;'),
('743d4b64277dcce7b07f7a91efac6dd82419455d', '201.164.234.203', '', 1444419306, '__ci_last_regenerate|i:1444419078;'),
('7599f616f1bb41b3e8257e260fcc099feb7d1231', '66.249.84.104', '', 1444533291, '__ci_last_regenerate|i:1444533265;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('75cb337e7fb69836c5714ad1faf8345f805d4d01', '54.197.127.55', '', 1444692015, '__ci_last_regenerate|i:1444692015;'),
('796a2c38ff60f585170e0204b94d39062ba6ef11', '201.164.238.19', '', 1444678683, '__ci_last_regenerate|i:1444678683;'),
('7bf1554ec319a16d311d892a89f06de178d5e9dd', '66.249.73.152', '', 1444943329, '__ci_last_regenerate|i:1444943329;'),
('7f4ca0c34d519fc6796c73ef32c30cbebc40d8d5', '66.249.73.144', '', 1444943329, '__ci_last_regenerate|i:1444943329;'),
('8049c5009b9b09bb2818ef2bc1402755adca52ef', '187.204.120.202', '', 1444703071, '__ci_last_regenerate|i:1444702969;'),
('817074b0b91ed9b4b383152413034ceed17c3bff', '66.249.65.243', '', 1444812712, '__ci_last_regenerate|i:1444812712;'),
('8253a3024a3fa3bbd20c90f62c57982ea7d4db34', '66.102.7.253', '', 1444622500, '__ci_last_regenerate|i:1444622453;'),
('836dd749b1d5bbca343bf9791fe07c07c844345e', '66.249.73.160', '', 1444910434, '__ci_last_regenerate|i:1444910434;'),
('83952ff792905d17b4c4b86c2d18c1ec9203b45e', '66.249.65.250', '', 1444615793, '__ci_last_regenerate|i:1444615793;'),
('879497c2f03658b0529b1e749c36cb919bba81d1', '177.231.204.62', '', 1444457446, '__ci_last_regenerate|i:1444457406;'),
('889244b168929e52e303bbda62d58abd16413d49', '66.249.65.243', '', 1444963933, '__ci_last_regenerate|i:1444963933;'),
('892c29bdf08f6723be763c7319159b2452300835', '66.249.65.131', '', 1444580416, '__ci_last_regenerate|i:1444580416;'),
('8a2815efb0e665cf5e6eed2abea62f1966d2bc0d', '66.249.65.131', '', 1444677309, '__ci_last_regenerate|i:1444677309;'),
('8acaa42ebb5007fca6b86866e13b4aebc698b5a9', '201.164.238.19', '', 1444766468, '__ci_last_regenerate|i:1444766349;'),
('8be30111e969cf9a519b414b284fc56ca351e5d3', '66.249.65.208', '', 1444567610, '__ci_last_regenerate|i:1444567610;'),
('8d04bcb72f064bc32403d61fcb325e89b3be4518', '66.249.74.11', '', 1444748421, '__ci_last_regenerate|i:1444748420;'),
('8e02b7dee6a0db496ffd6023e22461166dd12266', '66.102.7.134', '', 1444486615, '__ci_last_regenerate|i:1444486615;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('9020f9b583a0724c132b5d78454e99a18da083ed', '201.164.234.203', '', 1444418908, '__ci_last_regenerate|i:1444418727;'),
('9277029cc630dd814540c745846972073228170b', '201.138.100.194', '', 1444595524, '__ci_last_regenerate|i:1444595524;'),
('93512d3268b808bc6ec339e1ad2ed7e41dfbd249', '198.199.66.93', '', 1445136124, '__ci_last_regenerate|i:1445136123;'),
('95bdb2f7dd5831c544bfb1283a7e21649f622379', '201.164.234.203', '', 1444582820, '__ci_last_regenerate|i:1444582820;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('98c783fdcc2e46b9819f52b689e03ddfe21b9a0e', '177.246.178.184', '', 1444679636, '__ci_last_regenerate|i:1444679636;'),
('9989054283b5a7869c4b975ddfc6ebbd32a2144d', '66.249.65.131', '', 1444521011, '__ci_last_regenerate|i:1444521011;'),
('99c3182a670534b8c3fb86cd0907ec7f7a584ee9', '201.164.238.19', '', 1444765447, '__ci_last_regenerate|i:1444765372;'),
('9b16eb300c0933bf826de0a985f20a6f6826786c', '177.246.201.251', '', 1444884197, '__ci_last_regenerate|i:1444884197;'),
('9cdd859f731a8970d1536acdb15fd138209e3bdb', '189.182.117.36', '', 1444859319, '__ci_last_regenerate|i:1444859319;'),
('9d1fd61130d2d3c3b5eaad96f0672c1680866990', '54.197.127.55', '', 1444692015, '__ci_last_regenerate|i:1444692015;'),
('a10a4a5b28024fddc091d0b1d17f40f9e2bc4f63', '66.102.7.246', '', 1444482841, '__ci_last_regenerate|i:1444482802;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('a12582308eac5ad0deb78f6c6de4ae471add4e84', '66.249.65.243', '', 1444812712, '__ci_last_regenerate|i:1444812712;'),
('a17c9bd568884f759b619a340138e2ea2842ab90', '66.102.7.246', '', 1444659577, '__ci_last_regenerate|i:1444659577;'),
('a262b8ef2002e3399b3bf07d86d2fefa1f844de9', '66.249.65.243', '', 1445006638, '__ci_last_regenerate|i:1445006638;'),
('a32cd4c4d3b6d70d155eb1281004ba17cc3fb7f5', '66.249.65.250', '', 1444909098, '__ci_last_regenerate|i:1444909098;'),
('a5013fcad95cbbad5b78364841121cd8e1f08c1f', '14.167.244.47', '', 1444703353, '__ci_last_regenerate|i:1444703353;'),
('a577149bf5b706100fd92c7fcc3e9b25029191c3', '177.246.178.184', '', 1444671526, '__ci_last_regenerate|i:1444671526;'),
('a9d8b067c05b1b06a2731fcc3cfa0c618b007021', '201.164.234.203', '', 1444419747, '__ci_last_regenerate|i:1444419683;'),
('b02cb4f59a4c900d224d63af716bce407bb951a1', '201.138.100.194', '', 1445031555, '__ci_last_regenerate|i:1445031555;'),
('b0a922b8d61014123e66d52d0a6db066eee8bcab', '201.138.100.194', '', 1444596288, '__ci_last_regenerate|i:1444596075;'),
('b281472afc32a8040d8a37d75b7089f4a6e6021a', '187.139.80.21', '', 1444610991, '__ci_last_regenerate|i:1444610991;'),
('b2b3dbfec17bb8197b6b65948a4165f0bad0c748', '189.182.15.225', '', 1444514008, '__ci_last_regenerate|i:1444514008;'),
('b356b6e84aa9a1fbd7013702a0e3e30ff3a38d2b', '189.182.117.36', '', 1444670660, '__ci_last_regenerate|i:1444670378;'),
('b364436c1a43cfc9f350bf6f7a50ff3c6acb7685', '66.249.65.250', '', 1444863648, '__ci_last_regenerate|i:1444863648;'),
('b43ae7eefe978af312931ae523f5cf0f68fa0625', '177.246.178.184', '', 1444670021, '__ci_last_regenerate|i:1444669809;'),
('b7414712e827573281a5e64a89a60739e08f3ccd', '14.167.244.47', '', 1444703353, '__ci_last_regenerate|i:1444703353;'),
('b79a0407d8eeb34ef6a4f45515971873d49b6351', '66.249.65.131', '', 1444792157, '__ci_last_regenerate|i:1444792157;'),
('b9efc194cf115145c53f2b1839c6c873e31d7582', '66.249.65.131', '', 1444654063, '__ci_last_regenerate|i:1444654063;'),
('baaac116399fff93985a12bc5fff1be0b66d83b6', '66.249.65.215', '', 1444453927, '__ci_last_regenerate|i:1444453926;'),
('baf651d83a0b4682d2d79ba05f584551a581657d', '177.246.202.232', '', 1444833936, '__ci_last_regenerate|i:1444833936;'),
('bb4a1e89bdaa78b1886040e1ee6e192b26b81857', '66.249.73.160', '', 1444910434, '__ci_last_regenerate|i:1444910434;'),
('bb5f3c2ecf81c92616434ee49b61bcc8d41c9882', '201.164.234.203', '', 1444577813, '__ci_last_regenerate|i:1444577813;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('bcac3d714bba7c1e11146ebfcf165d41e029b620', '66.102.6.135', '', 1445022873, '__ci_last_regenerate|i:1445022873;'),
('bee62185fd897855dc3dd1ca306330c117de5573', '187.204.120.202', '', 1444702895, '__ci_last_regenerate|i:1444702895;'),
('bfa712c37b70c4243729887b8eda741454768743', '66.249.65.131', '', 1444573838, '__ci_last_regenerate|i:1444573838;'),
('c424ab3f04db3dfd3c06ffbd0725a2b64214682a', '189.182.117.36', '', 1444778594, '__ci_last_regenerate|i:1444778347;'),
('c49d2e5ac7e8662a15b53912339daa7c8451993c', '218.107.22.138', '', 1444962143, '__ci_last_regenerate|i:1444962143;'),
('c735438db8feaca4ffeb3d1c1ccfce17449a9921', '177.246.178.184', '', 1444417990, '__ci_last_regenerate|i:1444417990;'),
('c77473f186dc526559ae6aeffb33634d0deb4a15', '148.213.181.120', '', 1444658009, '__ci_last_regenerate|i:1444657991;'),
('c7f6dbe988fac787dba61b71d09c01c0e95da179', '66.249.65.250', '', 1444514609, '__ci_last_regenerate|i:1444514609;'),
('c83ccad74cc18ea637b836978a3218e37826b90d', '177.246.178.184', '', 1444771708, '__ci_last_regenerate|i:1444771708;'),
('c8c5c5c506609043840cc711691013ec53f6f0aa', '66.102.7.253', '', 1444416605, '__ci_last_regenerate|i:1444416605;'),
('c8e88f56782bdac5503db01d9580e4e33032497c', '187.148.46.244', '', 1445051750, '__ci_last_regenerate|i:1445051750;'),
('ca80135624fef5b6495d2d3cdeeed5e37892b9b3', '66.249.65.215', '', 1444567610, '__ci_last_regenerate|i:1444567610;'),
('caa43dfd96572450f511d398d622bf18b7251274', '201.164.234.203', '', 1444576929, '__ci_last_regenerate|i:1444576929;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('cb26ff4610e371a0868374fd9073f3868a8214a5', '148.213.41.166', '', 1444759804, '__ci_last_regenerate|i:1444759686;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('cf421b1d326e75757cfd6d564a58a938cb2df75e', '201.164.238.19', '', 1444775965, '__ci_last_regenerate|i:1444775815;'),
('d04608d9dbe1c602863fc921257411146dbf3790', '66.249.65.243', '', 1444465272, '__ci_last_regenerate|i:1444465272;'),
('d077e8fababc2c5b72f247219adc742646dc73ae', '66.249.65.250', '', 1444418107, '__ci_last_regenerate|i:1444418107;'),
('d17b641723233b8349abc645fd308791d4300b66', '187.204.118.167', '', 1444600762, '__ci_last_regenerate|i:1444600751;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('d1bee0cccfd3ca6f33dc8ba2f8206a4c18069ab4', '177.246.178.184', '', 1444772045, '__ci_last_regenerate|i:1444772045;'),
('d29f3e972bf654f6c54eb98b4bb79f25e29b17c5', '201.164.238.19', '', 1444766000, '__ci_last_regenerate|i:1444765967;'),
('d354a08b621bb70f78e6108ea6a65a8cd4d1ed1c', '201.138.100.194', '', 1444709385, '__ci_last_regenerate|i:1444709385;'),
('d395dc81ddca5015e682ea625ff5b3b9f1130612', '66.249.65.250', '', 1444936543, '__ci_last_regenerate|i:1444936543;'),
('d623f95821282a5254150f7f5908de3b591d0bbf', '66.249.65.250', '', 1444656223, '__ci_last_regenerate|i:1444656223;'),
('d63899b1fb0fd7824679cb97d1617607c8346336', '177.246.178.184', '', 1444669326, '__ci_last_regenerate|i:1444669164;'),
('d6b7f18af17134265a75af8a1aad5ca28238678f', '201.138.100.194', '', 1444708757, '__ci_last_regenerate|i:1444708757;'),
('dbbcf071e1682e51c405c12d03b431260528d37e', '177.246.178.184', '', 1444418705, '__ci_last_regenerate|i:1444418705;'),
('dc965d079f512614ea2fcf5542dce19f9bdd3968', '201.164.234.203', '', 1444420250, '__ci_last_regenerate|i:1444420021;'),
('dd4ca9fd7594f569cd1c0796977a514573cfae07', '189.164.95.55', '', 1444785429, '__ci_last_regenerate|i:1444785429;'),
('ddd14ebe2e276731caf8718d0ffc6f31a6671c3c', '201.138.100.194', '', 1444971663, '__ci_last_regenerate|i:1444971663;'),
('dec912bcb6109373915847852518727da6538b65', '66.249.65.131', '', 1444858137, '__ci_last_regenerate|i:1444858137;'),
('dfa56c81e5436d5684202541b5be73ad95a19652', '177.231.204.62', '', 1444578350, '__ci_last_regenerate|i:1444578206;idUser|s:1:"2";nivel|s:1:"3";nick|s:16:"barbosa_gonzalez";nombre_completo|s:22:"Edsel Barbosa Gonzalez";direccion|s:44:"Gral. Candido Aguilar #324 Villa de San Jose";foto|s:20:"barbosa_gonzalez.jpg";'),
('e0f14e07e46c87960fcc8607bea57ff0cc1b0628', '136.243.48.85', '', 1445008815, '__ci_last_regenerate|i:1445008815;'),
('e0fe1f877b2ea293b16a8265a149a1584b002aa6', '66.249.65.215', '', 1444792148, '__ci_last_regenerate|i:1444792147;'),
('e20def2dd7d1c09a1dad3f20ee2f41262c3ade12', '187.210.230.27', '', 1444694391, '__ci_last_regenerate|i:1444694391;'),
('e23aa2853bc66514c57e47c5a95d1e602a01ef61', '66.249.65.131', '', 1444431323, '__ci_last_regenerate|i:1444431323;'),
('e28f04ba1dc2b20483437c3390edf09fe6425ad6', '66.249.65.250', '', 1444863649, '__ci_last_regenerate|i:1444863649;'),
('e2977d52daa1749fa8145ef55aa8ed2beed5503d', '201.164.238.19', '', 1444681502, '__ci_last_regenerate|i:1444681448;'),
('e85630368d447f38a74899fb6a8d6fa971c7d1a2', '177.246.178.184', '', 1444680014, '__ci_last_regenerate|i:1444680014;'),
('e88e3ddf5ba590285ab9c67c824b049ff5ad334f', '66.102.7.134', '', 1444941378, '__ci_last_regenerate|i:1444941378;'),
('ebdddcac534f96190d1cd2038135d14f25d41930', '177.246.177.208', '', 1444845174, '__ci_last_regenerate|i:1444845083;'),
('ec3ca894fdc3f3145fb62540738b9ae0fa7f3116', '177.246.178.184', '', 1444846174, '__ci_last_regenerate|i:1444846174;'),
('ef9f607ff8bf994a4346ee2cbd81007081daf465', '187.204.118.167', '', 1444616798, '__ci_last_regenerate|i:1444616798;'),
('f2597ad5006a9fd980c8c07b845ec1e16f0513af', '148.213.165.72', '', 1444745492, '__ci_last_regenerate|i:1444745466;idUser|s:1:"3";nivel|s:1:"3";nick|s:8:"marineri";nombre_completo|s:25:"Maria Guadalupe Neri Ceja";direccion|s:30:"Gutierre Tibon #71 La Estancia";foto|s:11:"profile.jpg";'),
('f2616992651b5fe91678fc6960a2382c0be12e17', '148.213.180.134', '', 1444659793, '__ci_last_regenerate|i:1444659749;'),
('f3d4e98dce507554c57f42174d19b0813b78b342', '66.249.65.131', '', 1444677309, '__ci_last_regenerate|i:1444677308;'),
('f3ff2e8e55e96fca3079dedfdf4c6b6234518f71', '187.210.230.27', '', 1444694153, '__ci_last_regenerate|i:1444694061;'),
('f79e0a0550a4261d14cac878d42416891a019a07', '189.182.117.36', '', 1444778042, '__ci_last_regenerate|i:1444777951;'),
('f90b58b501d99fb5fdbf722ee9236d01d9abe740', '66.249.65.250', '', 1444858136, '__ci_last_regenerate|i:1444858136;'),
('fb20e91d59c219a9744b0e6b428ee2c5117ad53e', '66.249.73.160', '', 1445005133, '__ci_last_regenerate|i:1445005133;'),
('fccd9ae9725373c317f69da38f9eb4ecf90e52e9', '177.231.204.62', '', 1444533441, '__ci_last_regenerate|i:1444533360;'),
('fe0edf0c02c6188820b417266c641c21e343367e', '66.249.65.131', '', 1444863762, '__ci_last_regenerate|i:1444863762;'),
('fe9bc3346d8eb09e5642056fea832eb56baa03c7', '201.138.100.194', '', 1444456429, '__ci_last_regenerate|i:1444456395;'),
('ff86318f72806741fa39c663e505ecf4837562ab', '66.249.74.11', '', 1444748421, '__ci_last_regenerate|i:1444748421;');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `complementos`
--

CREATE TABLE IF NOT EXISTS `complementos` (
  `id_complemento` int(10) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `precio` decimal(4,2) NOT NULL,
  `id_restaurante` int(10) NOT NULL,
  PRIMARY KEY (`id_complemento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineapedido`
--

CREATE TABLE IF NOT EXISTS `lineapedido` (
  `id_linea` int(10) NOT NULL AUTO_INCREMENT,
  `id_pedido` int(10) NOT NULL,
  `id_platillo` int(10) NOT NULL,
  `cantidad` int(2) NOT NULL,
  `costo` double(4,2) NOT NULL,
  PRIMARY KEY (`id_linea`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `menus`
--

CREATE TABLE IF NOT EXISTS `menus` (
  `id_menu` int(10) NOT NULL AUTO_INCREMENT,
  `id_platillo` int(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido`
--

CREATE TABLE IF NOT EXISTS `pedido` (
  `id_pedido` int(10) NOT NULL AUTO_INCREMENT,
  `id_restaurante` int(10) NOT NULL,
  `id_usuario` int(10) NOT NULL,
  `id_platillo` int(10) NOT NULL,
  `estatus` int(10) NOT NULL,
  `total` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id_pedido`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=19 ;

--
-- Volcado de datos para la tabla `pedido`
--

INSERT INTO `pedido` (`id_pedido`, `id_restaurante`, `id_usuario`, `id_platillo`, `estatus`, `total`) VALUES
(1, 44, 27, 10, 1, '99.99'),
(2, 51, 5, 32, 1, '99.99'),
(3, 51, 5, 31, 1, '25.00'),
(4, 51, 5, 31, 1, '25.00'),
(5, 51, 5, 31, 1, '25.00'),
(6, 51, 5, 31, 1, '25.00'),
(7, 51, 5, 31, 1, '25.00'),
(8, 51, 5, 32, 1, '99.99'),
(9, 51, 2, 34, 1, '45.00'),
(10, 51, 2, 32, 1, '99.99'),
(11, 51, 2, 31, 1, '25.00'),
(12, 51, 2, 31, 1, '25.00'),
(13, 51, 2, 31, 1, '25.00'),
(14, 51, 2, 31, 1, '25.00'),
(15, 51, 2, 31, 1, '25.00'),
(16, 51, 2, 31, 1, '25.00'),
(17, 51, 2, 31, 1, '25.00'),
(18, 44, 4, 11, 1, '80.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platillos`
--

CREATE TABLE IF NOT EXISTS `platillos` (
  `id_platillo` int(10) NOT NULL AUTO_INCREMENT,
  `id_restaurante` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(4,2) NOT NULL,
  `ingredientes` varchar(250) NOT NULL,
  `num_personas` int(2) NOT NULL,
  `calorias` decimal(4,2) NOT NULL,
  `estatus` int(2) NOT NULL,
  PRIMARY KEY (`id_platillo`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=42 ;

--
-- Volcado de datos para la tabla `platillos`
--

INSERT INTO `platillos` (`id_platillo`, `id_restaurante`, `nombre`, `precio`, `ingredientes`, `num_personas`, `calorias`, `estatus`) VALUES
(1, 1, 'BBQ', '30.00', 'tocino, tomate, agua', 2, '50.00', 1),
(2, 2, 'Salsa roja', '99.99', 'cebolla, jamon, queso', 4, '99.99', 1),
(10, 44, 'Pizza Mexicana', '99.99', 'chorizo, salami, champiñones, jalapeño', 5, '99.99', 1),
(11, 44, 'Pizza Pepperoni', '80.00', 'Pepperoni', 3, '99.99', 1),
(12, 44, 'Pizza Hawaiana', '99.99', 'Piña, Jamón, Queso', 4, '99.99', 1),
(13, 45, 'Tacos al pastor', '6.00', 'tortilla, carne al pastor, cilantro, cebolla', 1, '15.00', 1),
(14, 45, 'Tacos de adobada', '6.00', 'tortilla, carne adobada, cilantro, cebolla', 1, '15.00', 1),
(15, 45, 'tacos de lengua', '6.00', 'tortilla, carne de lengua, cilantro, cebolla', 1, '15.00', 1),
(16, 46, 'tacos de adobada', '10.00', 'tortilla, carne adobada, cilantro, cebolla', 1, '15.00', 1),
(17, 46, 'tacos de asada', '10.00', 'tortilla, carne asada, cilantro, cebolla', 1, '15.00', 1),
(18, 46, 'tacos de salchicha', '10.00', 'tortilla, sachicha, cilantro, cebolla', 1, '15.00', 1),
(19, 47, 'Yakimeshi', '99.99', 'arroz, pollo, calabaza, cebollin, zanahoria', 2, '99.99', 1),
(20, 47, 'Sushi', '70.00', 'arroz, camaron, queso philadelphia, zanahoria', 1, '56.00', 1),
(21, 47, 'tallarines', '99.99', 'arroz, tallarines', 2, '99.99', 1),
(22, 48, 'Teriyaki', '99.99', 'carne, pescado, pollo o vegetales a la plancha, a la parrilla o fritos en sartén glaseado con salsa de soja endulzada.', 4, '99.99', 1),
(23, 48, 'Gyoza', '78.00', 'raviolis chinos, rellenos normalmente de cerdo y verduras.', 2, '73.00', 1),
(24, 48, 'Takoyaki', '89.00', 'un ravioli esférico básicamente compuesto de pulpo y rebozado.', 1, '99.99', 1),
(25, 53, 'papas a la francesa', '25.00', 'papas, sal', 1, '23.00', 1),
(26, 53, 'Pan frances', '30.00', 'pan, huevo', 1, '31.00', 1),
(27, 53, 'panini', '59.00', 'pan, queso, huevo', 2, '99.99', 1),
(28, 50, 'Ceviche', '90.00', 'pescado, jitomate, cebolla, limon, chile verde', 3, '99.99', 1),
(29, 50, 'Camarones a la diabla', '99.99', 'camarones, chipotle, catsup', 1, '99.99', 1),
(30, 50, 'Camarones al mojo de ajo', '80.00', 'camarones, ajo, sal', 1, '99.99', 1),
(31, 51, 'Crepa de chocolate', '25.00', 'chocolate, crepa, harina', 1, '99.99', 1),
(32, 51, 'Ensalada Imperial', '99.99', 'Lechuga, pollo, jitomate, cebolla', 1, '99.99', 1),
(33, 51, 'Pizzeta', '99.99', 'harina, huevos, jamon', 1, '99.99', 1),
(34, 51, 'El mate', '45.00', 'mate, sal, pimienta molida', 1, '99.99', 1),
(35, 51, 'Las minutas', '99.99', 'milanesas, churrascos, bifes, escalopes, tallarines, ravioles y ñoquis', 1, '99.99', 1),
(36, 52, 'Las empanadas', '15.00', 'harina, huevo, jamon, jalapeño', 1, '56.00', 1),
(37, 51, 'Pollo a la orange', '30.00', 'moztasa, cebollo', 2, '50.00', 1),
(38, 51, 'Pollo a la orange', '30.00', 'moztasa, cebollo', 2, '50.00', 1),
(39, 51, 'Cerveza blanca', '50.00', 'cerveza, cebada', 1, '50.00', 1),
(40, 57, 'carne seca', '23.50', 'carne, seca, roja', 2, '99.00', 1),
(41, 49, 'oiopi', '12.12', 'ajo, brocolo', 12, '11.00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE IF NOT EXISTS `reportes` (
  `id_reporte` int(10) NOT NULL AUTO_INCREMENT,
  `id_pedido` int(10) NOT NULL,
  PRIMARY KEY (`id_reporte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `restaurantes`
--

CREATE TABLE IF NOT EXISTS `restaurantes` (
  `id_restaurante` int(10) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `domicilio` varchar(100) NOT NULL,
  `telefono` varchar(13) NOT NULL,
  `encargado` varchar(50) NOT NULL,
  `imagen` varchar(120) NOT NULL,
  `descripcion` text NOT NULL,
  `horarios` varchar(100) NOT NULL,
  `tipo_lugar` varchar(50) NOT NULL,
  `zona` varchar(25) NOT NULL,
  `servicios` varchar(50) NOT NULL,
  `precios_rango` varchar(50) NOT NULL,
  `genero` varchar(50) NOT NULL,
  PRIMARY KEY (`id_restaurante`,`nombre`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=54 ;

--
-- Volcado de datos para la tabla `restaurantes`
--

INSERT INTO `restaurantes` (`id_restaurante`, `id_usuario`, `nombre`, `domicilio`, `telefono`, `encargado`, `imagen`, `descripcion`, `horarios`, `tipo_lugar`, `zona`, `servicios`, `precios_rango`, `genero`) VALUES
(43, 87, 'Little Caesars', 'Avenida Constitución no. 1650, Lomas Verdes', '(312)323-4177', 'Manuel Antonio  Fernández  Ortubey', 'Little_Caesars.jpg', 'Little Caesars ha preparado deliciosas pizzas de alta calidad a un excelente precio por más de 50 años, lo que ha dado como resultado la preferencia de nuestros clientes.\r\n\r\nNuestra principal creencia como marca es la calidad, pero Little Caesars también representa pasión, diversión y sobre todo, familia.\r\n\r\nHoy, Little Caesars continúa innovando para proveer más calidad para más personas en más lugares. Y sobre todo, Little Caesars usa sólo los ingredientes más finos y frescos en cada una de sus sucursales.', '11:00 - 22:00', 'Pizzería', 'Zona A', 'Pago con tarjéta de crédito/débito,Estacionamiento', '100-150', 'Americana'),
(44, 88, 'Adobe Pizza', 'Ignacio Sandoval #1652', '(312)139-8040', 'Eloisa Beatriz  Jiménez  Gómez', 'Adobe_Pizza.jpg', 'El mejor sabor con la pura buena onda. Ven a disfrutar con tus compas de una pizza propia y con los sabores más frescos.\r\n\r\nNo es una pizza cualquiera, es pizza con pura buena onda.', '09:00:00 - 22:00', 'Pizzería', 'Zona D', 'Pago con tarjéta de crédito/débito,Estacionamiento', '200-250', 'Italiana'),
(46, 90, 'Tacos El Capi', 'Avenida benito juarez 989', '(312)308-5710', 'Julio César  Ruiz Norman', 'Tacos_El_Capi.jpg', 'Ricos Tacos', '09:00:00 - 21:00', 'Taquería', 'Zona C', 'Servicio a domicilio', '100-150', 'Mexicana'),
(47, 91, 'Sushi Jashi', 'Felipe Sevilla del Rio 192', '(313)417-1763', 'Noel Hugo Díaz Baz', 'Sushi_Jashi.jpg', 'Comida Japonesa', '11:00 - 22:00', 'Fast food', 'Zona A', 'Pago con tarjéta de crédito/débito,Estacionamiento', '200-250', 'Japonesa'),
(48, 92, 'Sushi Tokihoshi', 'Blvd. Camino Real No. 351-10', '(312)316-0754', 'Guillermo Miguel Yáñez Cuevas', 'Sushi_Tokihoshi.jpg', 'Comida Rapida', '09:00:00 - 23:00', 'Fast food', 'Zona C', 'Pago con tarjéta de crédito/débito,Servicio a domi', '200-250', 'Japonesa'),
(49, 5, 'La Casa De Piedra', 'Tercer Anillo Periférico 28010 Colima', '(312)100-6021', 'Jose Luis Andrade Espinoza', 'La_Casa_De_Piedra.jpg', 'Las mejores carnes asadas del estado de colima, con cortes especiales para su paladar y un excelente vino.', '10:00 - 12:00', 'Taquería', 'Zona A', 'Vallet parking,Estacionamiento,Zona de fumadores,S', '400-450', 'Argentina'),
(50, 94, 'Mariscos Silva', 'Matamoros 256', '(312)314-9782', 'Omar Tobías Botero Corrado', 'default.jpg', 'Los mejores mariscos de colima, contamos con servicio a domicilio y una variedad de platillos del mar', '10:00 - 19:00', 'Fast food', 'Zona D', 'Estacionamiento', '300-350', 'Pescados'),
(51, 95, 'Casa Vittore', 'Felipe Sevilla del Río 144', '(312)746-9213', 'Silvia Delfina Sabat Cortinas', 'Casa_Vittore.jpg', 'Lugar relajante para convivir con tus amigos, un café de diferentes sabores, variedad de platillos para que pases un rato espectacular.', '09:00:00 - 22:00', 'Cafetería', 'Zona A', 'Ninguno', '100-150', 'Americana'),
(52, 96, 'La Argentina', 'Fco. Javier Mina', '(312)984-8123', 'Enrique Javier Torrens Laureles', 'default.jpg', 'Sientete como en argentina, la variedad de platillos y un excelente sabor a las tierras argentinas, con un buen vino argentino ', '09:00:00 - 21:45:00', 'Fast food', 'Zona D', 'Estacionamiento,Zona de fumadores', '200-250', 'Argentina'),
(53, 93, 'Casa Francesa', 'Lagunas #223', '(312)123-7348', 'Luciana Celeste Ríos Camacho', 'default.jpg', 'La comida francesa mas deliciosa en colima que puedes probar', '09:00:00 - 21:45:00', 'Fast food', 'Zona A', 'Estacionamiento,Zona de fumadores', '50-100', 'Francesa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int(12) NOT NULL AUTO_INCREMENT,
  `nivel` int(1) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `appat` varchar(30) NOT NULL,
  `apmat` varchar(30) NOT NULL,
  `nick` varchar(20) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `estatus` int(1) NOT NULL,
  `domicilio` varchar(100) NOT NULL,
  `colonia` varchar(40) NOT NULL,
  `ciudad` varchar(40) NOT NULL,
  `telefono` varchar(13) NOT NULL,
  `num_tarjeta` varchar(20) NOT NULL,
  `foto` varchar(120) NOT NULL,
  `fecha_creacion` datetime NOT NULL,
  PRIMARY KEY (`id_usuario`,`nick`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nivel`, `nombre`, `appat`, `apmat`, `nick`, `correo`, `password`, `estatus`, `domicilio`, `colonia`, `ciudad`, `telefono`, `num_tarjeta`, `foto`, `fecha_creacion`) VALUES
(1, 3, 'Eduardo', 'Jiménez', 'Osorio', 'ejimenez', 'lalojimenez2102@gmail.com', '02e7045df7ee523e730cb7fe43119161', 2, 'Matamoros 73', 'Centro', 'Villa de Álvarez', '(312)121-9218', '0000-0000-0000-0000', 'profile.jpg', '2015-10-07 17:58:35'),
(2, 3, 'Edsel', 'Barbosa', 'Gonzalez', 'barbosa_gonzalez', 'barbosa_gonzalez@outlook.com', 'd6ab9ed61802f3bc4cfaaacbe19cd1c3', 2, 'Gral. Candido Aguilar #324', 'Villa de San Jose', 'Villa de Alvarez', '(312)128-2869', '0000-0000-0000-0000', 'barbosa_gonzalez.jpg', '2015-10-07 18:02:15'),
(3, 3, 'Maria Guadalupe', 'Neri', 'Ceja', 'marineri', 'mneri@ucol.mx', 'eadb54af8accea913c738d046485b2d2', 2, 'Gutierre Tibon #71', 'La Estancia', 'Colima', '(312)152-5325', '0000-0000-0000-0000', 'profile.jpg', '2015-10-07 23:20:43');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
