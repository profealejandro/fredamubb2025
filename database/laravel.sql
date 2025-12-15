-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2025 a las 20:21:05
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `laravel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `criterios`
--

CREATE TABLE `criterios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `importancia` decimal(4,2) NOT NULL,
  `ponderacion` decimal(5,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `criterios`
--

INSERT INTO `criterios` (`id`, `nombre`, `importancia`, `ponderacion`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Accesibilidad', 5.00, 9.44, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(2, 'Actualidad', 4.60, 9.63, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(3, 'Completitud', 4.80, 7.78, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(4, 'Comprensibilidad', 4.70, 8.89, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(5, 'Confidencialidad', 5.00, 4.33, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(6, 'Conformidad', 4.20, 9.04, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(7, 'Consistencia', 4.30, 8.88, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(8, 'Credibilidad', 5.00, 4.33, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(9, 'Disponibilidad', 4.90, 8.55, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(10, 'Eficiencia', 4.10, 6.92, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(11, 'Exactitud', 4.00, 7.27, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(12, 'Portabilidad', 4.70, 2.02, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(13, 'Precisión', 5.00, 3.96, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(14, 'Recuperabilidad', 4.70, 3.81, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(15, 'Trazabilidad', 4.90, 3.17, NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formularios`
--

CREATE TABLE `formularios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `municipalidad_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `formularios`
--

INSERT INTO `formularios` (`id`, `municipalidad_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(2, 2, '2025-12-15 19:10:07', '2025-12-15 19:10:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formulario_criterio`
--

CREATE TABLE `formulario_criterio` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `formulario_id` bigint(20) UNSIGNED NOT NULL,
  `criterio_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `formulario_criterio`
--

INSERT INTO `formulario_criterio` (`id`, `formulario_id`, `criterio_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2025-12-15 19:10:07', '2025-12-15 19:10:07'),
(2, 2, 2, '2025-12-15 19:10:07', '2025-12-15 19:10:07'),
(3, 2, 3, '2025-12-15 19:10:07', '2025-12-15 19:10:07'),
(4, 2, 4, '2025-12-15 19:10:07', '2025-12-15 19:10:07'),
(5, 2, 5, '2025-12-15 19:10:07', '2025-12-15 19:10:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formulario_pregunta`
--

CREATE TABLE `formulario_pregunta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `formulario_id` bigint(20) UNSIGNED NOT NULL,
  `pregunta_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(14, '2014_10_12_000000_create_users_table', 1),
(15, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(16, '2014_10_12_100000_create_password_resets_table', 1),
(17, '2019_08_19_000000_create_failed_jobs_table', 1),
(18, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(19, '2023_10_17_031259_create_municipalidads_table', 1),
(20, '2023_10_17_034146_create_formularios_table', 1),
(21, '2023_10_17_034753_create_formulario_pregunta_table', 1),
(22, '2023_10_18_214545_create_resultados_table', 1),
(23, '2025_12_15_053651_add_user_email_to_resultados_table', 1),
(24, '2025_12_15_074506_create_criterios_table', 1),
(25, '2025_12_15_074508_create_preguntas_table', 1),
(26, '2025_12_15_074650_create_formulario_criterio_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipalidads`
--

CREATE TABLE `municipalidads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `municipalidads`
--

INSERT INTO `municipalidads` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Bulnes', '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(2, 'Chillán', '2025-12-15 18:21:42', '2025-12-15 18:21:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas`
--

CREATE TABLE `preguntas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `criterio_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` enum('principal','subpregunta') NOT NULL,
  `enunciado` text NOT NULL,
  `opciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`opciones`)),
  `orden` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `preguntas`
--

INSERT INTO `preguntas` (`id`, `criterio_id`, `parent_id`, `tipo`, `enunciado`, `opciones`, `orden`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'principal', '¿Qué tan accesible estará el documento una vez cargado al portal de datos abiertos del municipio?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(2, 1, 1, 'subpregunta', '¿Se podrá acceder al documento sin necesidad de registro ni inicio de sesión?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.33}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(3, 1, 1, 'subpregunta', '¿El documento es accesible desde diferentes dispositivos (PC, móvil, tablet) con igual funcionalidad?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.33}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(4, 1, 1, 'subpregunta', '¿Se puede acceder al documento con una cantidad menor a 3 clicks?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.33}]', 4, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(5, 2, NULL, 'principal', '¿Qué tan actualizada es la información presentada en el documento subido al portal de datos abiertos del municipio?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(6, 2, 5, 'subpregunta', '¿La información se actualizó en un período igual o menor a los últimos 6 meses?', '[{\"texto\":\"Al d\\u00eda\",\"puntaje\":1.66},{\"texto\":\"+6 meses\",\"puntaje\":0.8},{\"texto\":\"Muy antigua\",\"puntaje\":0.33}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(7, 2, 5, 'subpregunta', '¿El documento indica explícitamente la fecha de su última actualización?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.33}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(8, 2, 5, 'subpregunta', '¿Los contenidos reflejan hechos o datos acordes y verificables al periodo en que corresponden?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"Parcialmente\",\"puntaje\":0.8},{\"texto\":\"No\",\"puntaje\":0.33}]', 4, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(9, 3, NULL, 'principal', '¿El documento proporciona toda la información relevante requerida sobre el tema en cuestión?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":5},{\"texto\":\"Parcialmente\",\"puntaje\":3},{\"texto\":\"No\",\"puntaje\":1}]', 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(10, 4, NULL, 'principal', '¿Qué tan legible y fácil de entender son los datos que se incluyen en el documento?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(11, 4, 10, 'subpregunta', '¿Se presentan leyendas, glosarios o notas que contextualizan los datos?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(12, 4, 10, 'subpregunta', '¿El documento utiliza un tamaño de letra, contraste y calidad de figuras que permiten su lectura clara y sin dificultad?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(13, 5, NULL, 'principal', '¿Qué tan confidencial es la información sensible en el documento asociada al municipio?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(14, 5, 13, 'subpregunta', '¿Se aplican técnicas de seguridad como “Sólo acceso para usuarios autorizados (ej. Clave de acceso, token, etc.)”?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(15, 5, 13, 'subpregunta', 'Si el acceso es solamente para usuarios autorizados, ¿Se otorga una clave provisoria para su debida lectura?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(16, 5, 13, 'subpregunta', '¿Se declara explícitamente el cumplimiento de la ley de protección de datos personales?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.5}]', 4, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(17, 6, NULL, 'principal', '¿El documento cumple con los estándares de calidad establecidos por el municipio?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":5},{\"texto\":\"Parcialmente\",\"puntaje\":3},{\"texto\":\"No\",\"puntaje\":1}]', 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(18, 7, NULL, 'principal', '¿Qué tan coherente es la estructura y formato del documento?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(19, 7, 18, 'subpregunta', '¿El formato y estilo del documento se mantienen uniformes en todas las secciones?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(20, 7, 18, 'subpregunta', '¿Los títulos y subtítulos siguen una estructura lógica y clara?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(21, 8, NULL, 'principal', '¿El documento incluye referencias o respaldos que permiten verificar la información presentada?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":5},{\"texto\":\"Parcialmente\",\"puntaje\":3},{\"texto\":\"No\",\"puntaje\":1}]', 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(22, 9, NULL, 'principal', '¿Qué tan disponible está el documento con su información para ser leído por el público en general?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(23, 9, 22, 'subpregunta', '¿El documento está accesible 24/7 sin interrupciones?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.33}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(24, 9, 22, 'subpregunta', '¿El acceso requiere permisos especiales o trámites adicionales?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":0.33},{\"texto\":\"No\",\"puntaje\":1.66}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(25, 9, 22, 'subpregunta', '¿El archivo puede descargarse y abrirse sin errores?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":1.66},{\"texto\":\"No\",\"puntaje\":0.33}]', 4, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(26, 10, NULL, 'principal', '¿En qué nivel el documento subido al portal de datos abiertos del municipio es de tamaño razonable y se descarga rápidamente?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(27, 10, 26, 'subpregunta', '¿El documento se puede descargar completamente en menos de 5 segundos con conexión estándar?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(28, 10, 26, 'subpregunta', '¿El tamaño del archivo es menor a 5 MB o está optimizado para descarga rápida?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(29, 11, NULL, 'principal', '¿Cómo evalúa la precisión de los datos y la cantidad de errores de la información en el documento?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(30, 11, 29, 'subpregunta', '¿El documento está libre de errores, inconsistencias o contradicciones internas?', '[{\"texto\":\"No hay errores\",\"puntaje\":2.5},{\"texto\":\"Hay errores\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(31, 11, 29, 'subpregunta', '¿La información del documento coincide con los registros oficiales municipales?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(32, 12, NULL, 'principal', '¿En qué nivel pueden acceder al documento otros sistemas ajenos al municipio?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(33, 12, 32, 'subpregunta', '¿El documento está en un formato estándar (CSV, JSON, XLSX)?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(34, 12, 32, 'subpregunta', '¿Puede ser leído sin software propietario?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(35, 13, NULL, 'principal', '¿La información corresponde de manera precisa a los datos reales existentes con los niveles de detalle adecuado?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(36, 13, 35, 'subpregunta', '¿Se especifican unidades de medida o escalas con claridad?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(37, 13, 35, 'subpregunta', '¿Se evita la ambigüedad o generalización excesiva?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(38, 14, NULL, 'principal', '¿En qué medida el documento puede ser recuperado fácilmente por los usuarios al buscarlo en el portal de transparencia municipal?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(39, 14, 38, 'subpregunta', '¿El documento aparece al buscar por palabras clave relevantes?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(40, 14, 38, 'subpregunta', '¿Está etiquetado o clasificado correctamente en el portal?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(41, 15, NULL, 'principal', '¿Qué tan accesible y/o verificable es la fuente de información del documento presentado?', NULL, 1, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(42, 15, 41, 'subpregunta', '¿El documento indica explícitamente la fuente u origen de los datos?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 2, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(43, 15, 41, 'subpregunta', '¿La fuente mencionada puede verificarse o consultarse en otro medio oficial?', '[{\"texto\":\"S\\u00ed\",\"puntaje\":2.5},{\"texto\":\"No\",\"puntaje\":0.5}]', 3, '2025-12-15 18:21:42', '2025-12-15 18:21:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resultados`
--

CREATE TABLE `resultados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cod_documento` varchar(255) NOT NULL,
  `formulario_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `puntaje` int(11) NOT NULL,
  `min` int(11) NOT NULL,
  `max` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tipo` varchar(255) DEFAULT NULL,
  `muni` varchar(255) DEFAULT NULL,
  `id_muni` int(11) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `tipo`, `muni`, `id_muni`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@admin.cl', '1', 'Administrador', NULL, NULL, '$2y$10$AgcevKyX0B1MPQcmp5f.JuTZtthpcP0/qS8pn4Z9V9zyGMzl5JbI6', NULL, '2025-12-15 18:21:41', '2025-12-15 18:21:41'),
(2, 'Municipalidad Chillán', 'muni@chillan.cl', '2', 'Chillán', 2, NULL, '$2y$10$S8q4PPLRfUQgCbPGzQP4nOri4LqwKENHMdo8KL7bqc1/pAe/q3bHC', NULL, '2025-12-15 18:21:41', '2025-12-15 18:21:41'),
(3, 'Municipalidad Bulnes', 'muni@bulnes.cl', '2', 'Bulnes', 1, NULL, '$2y$10$AOEgum/V9pXhsUhreYe/5unqmD9t7EzNr9w8U/tn4j5qj6JDVnewa', NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(4, 'Secretaria Bulnes', 'tra@bulnes.cl', '3', 'Bulnes', 1, NULL, '$2y$10$Khqjx2c3aITVMcektgeeb.ksUvOD441j.LfvM9mcPWlaWVRzgowEy', NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42'),
(5, 'Secretario Chillán', 'tra@chillan.cl', '3', 'Chillán', 2, NULL, '$2y$10$7oaPeOz3/ACAYDEdyldI1.RcXt0csIqqeH0V0i5dWnnHf7XN6FBOC', NULL, '2025-12-15 18:21:42', '2025-12-15 18:21:42');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `criterios`
--
ALTER TABLE `criterios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `formularios`
--
ALTER TABLE `formularios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `formulario_criterio`
--
ALTER TABLE `formulario_criterio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `formulario_criterio_formulario_id_criterio_id_unique` (`formulario_id`,`criterio_id`),
  ADD KEY `formulario_criterio_criterio_id_foreign` (`criterio_id`);

--
-- Indices de la tabla `formulario_pregunta`
--
ALTER TABLE `formulario_pregunta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `municipalidads`
--
ALTER TABLE `municipalidads`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `preguntas_criterio_id_foreign` (`criterio_id`),
  ADD KEY `preguntas_parent_id_foreign` (`parent_id`);

--
-- Indices de la tabla `resultados`
--
ALTER TABLE `resultados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `criterios`
--
ALTER TABLE `criterios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `formularios`
--
ALTER TABLE `formularios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `formulario_criterio`
--
ALTER TABLE `formulario_criterio`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `formulario_pregunta`
--
ALTER TABLE `formulario_pregunta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `municipalidads`
--
ALTER TABLE `municipalidads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `resultados`
--
ALTER TABLE `resultados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `formulario_criterio`
--
ALTER TABLE `formulario_criterio`
  ADD CONSTRAINT `formulario_criterio_criterio_id_foreign` FOREIGN KEY (`criterio_id`) REFERENCES `criterios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `formulario_criterio_formulario_id_foreign` FOREIGN KEY (`formulario_id`) REFERENCES `formularios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD CONSTRAINT `preguntas_criterio_id_foreign` FOREIGN KEY (`criterio_id`) REFERENCES `criterios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `preguntas_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `preguntas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
