-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 29, 2026 at 06:38 AM
-- Server version: 10.11.20-MariaDB-cll-lve
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `hcmfcfoq_donor`
--

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_donor`
--

CREATE TABLE `jadwal_donor` (
  `id` int(11) NOT NULL,
  `lokasi_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `kuota` int(11) NOT NULL,
  `kegiatan_id` int(11) NOT NULL,
  `pendaftaran_dibuka` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_donor`
--

INSERT INTO `jadwal_donor` (`id`, `lokasi_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `kuota`, `kegiatan_id`, `pendaftaran_dibuka`) VALUES
(1, 1, '2026-12-11', '08:00:00', '23:00:00', 30, 1, 1),
(2, 1, '2026-12-18', '08:00:00', '14:00:00', 30, 1, 1),
(3, 2, '2026-12-14', '09:00:00', '13:00:00', 20, 2, 1),
(4, 3, '2026-12-21', '08:00:00', '12:00:00', 15, 3, 1),
(5, 2, '2026-12-25', '09:00:00', '13:00:00', 2, 2, 1),
(6, 2, '2026-12-24', '08:00:00', '14:00:00', 30, 4, 1),
(7, 4, '2026-12-13', '07:00:00', '23:30:00', 60, 5, 1),
(8, 5, '2026-12-13', '08:00:00', '23:30:00', 20, 5, 1),
(9, 6, '2026-12-20', '08:00:00', '14:00:00', 30, 5, 1),
(11, 2, '2027-01-12', '09:00:00', '13:00:00', 25, 2, 1),
(12, 10, '2026-12-30', '09:00:00', '15:00:00', 50, 5, 1),
(13, 3, '2027-01-16', '08:00:00', '12:00:00', 30, 3, 1),
(14, 8, '2026-12-29', '08:00:00', '14:00:00', 60, 5, 1),
(15, 1, '2027-01-16', '08:00:00', '14:00:00', 40, 1, 1),
(16, 2, '2027-02-10', '09:00:00', '13:00:00', 20, 2, 1),
(17, 11, '2026-12-31', '08:00:00', '14:00:00', 45, 5, 1),
(18, 12, '2026-12-28', '00:00:00', '14:00:00', 30, 2, 1),
(19, 11, '2026-12-31', '08:00:00', '14:00:00', 30, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `kabupaten`
--

CREATE TABLE `kabupaten` (
  `id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kabupaten`
--

INSERT INTO `kabupaten` (`id`, `provinsi_id`, `nama`) VALUES
(356, 1, 'Kabupaten Bangkalan'),
(341, 1, 'Kabupaten Banyuwangi'),
(337, 1, 'Kabupaten Blitar'),
(352, 1, 'Kabupaten Bojonegoro'),
(342, 1, 'Kabupaten Bondowoso'),
(355, 1, 'Kabupaten Gresik'),
(340, 1, 'Kabupaten Jember'),
(347, 1, 'Kabupaten Jombang'),
(338, 1, 'Kabupaten Kediri'),
(354, 1, 'Kabupaten Lamongan'),
(339, 1, 'Kabupaten Lumajang'),
(349, 1, 'Kabupaten Madiun'),
(350, 1, 'Kabupaten Magetan'),
(3, 1, 'Kabupaten Malang'),
(346, 1, 'Kabupaten Mojokerto'),
(348, 1, 'Kabupaten Nganjuk'),
(351, 1, 'Kabupaten Ngawi'),
(333, 1, 'Kabupaten Pacitan'),
(358, 1, 'Kabupaten Pamekasan'),
(345, 1, 'Kabupaten Pasuruan'),
(334, 1, 'Kabupaten Ponorogo'),
(344, 1, 'Kabupaten Probolinggo'),
(357, 1, 'Kabupaten Sampang'),
(38, 1, 'Kabupaten Sidoarjo'),
(343, 1, 'Kabupaten Situbondo'),
(359, 1, 'Kabupaten Sumenep'),
(335, 1, 'Kabupaten Trenggalek'),
(353, 1, 'Kabupaten Tuban'),
(336, 1, 'Kabupaten Tulungagung'),
(365, 1, 'Kota Batu'),
(360, 1, 'Kota Blitar'),
(39, 1, 'Kota Kediri'),
(364, 1, 'Kota Madiun'),
(1, 1, 'Kota Malang'),
(363, 1, 'Kota Mojokerto'),
(362, 1, 'Kota Pasuruan'),
(361, 1, 'Kota Probolinggo'),
(2, 1, 'Kota Surabaya'),
(29, 2, 'Kabupaten Bandung'),
(251, 2, 'Kabupaten Bandung Barat'),
(250, 2, 'Kabupaten Bekasi'),
(236, 2, 'Kabupaten Bogor'),
(241, 2, 'Kabupaten Ciamis'),
(238, 2, 'Kabupaten Cianjur'),
(243, 2, 'Kabupaten Cirebon'),
(239, 2, 'Kabupaten Garut'),
(246, 2, 'Kabupaten Indramayu'),
(249, 2, 'Kabupaten Karawang'),
(242, 2, 'Kabupaten Kuningan'),
(244, 2, 'Kabupaten Majalengka'),
(252, 2, 'Kabupaten Pangandaran'),
(248, 2, 'Kabupaten Purwakarta'),
(247, 2, 'Kabupaten Subang'),
(237, 2, 'Kabupaten Sukabumi'),
(245, 2, 'Kabupaten Sumedang'),
(240, 2, 'Kabupaten Tasikmalaya'),
(4, 2, 'Kota Bandung'),
(256, 2, 'Kota Banjar'),
(27, 2, 'Kota Bekasi'),
(28, 2, 'Kota Bogor'),
(254, 2, 'Kota Cimahi'),
(30, 2, 'Kota Cirebon'),
(5, 2, 'Kota Depok'),
(253, 2, 'Kota Sukabumi'),
(255, 2, 'Kota Tasikmalaya'),
(25, 3, 'Jakarta Barat'),
(23, 3, 'Jakarta Pusat'),
(6, 3, 'Jakarta Selatan'),
(26, 3, 'Jakarta Timur'),
(24, 3, 'Jakarta Utara'),
(233, 3, 'Kabupaten Kepulauan Seribu'),
(55, 4, 'Kabupaten Aceh Barat'),
(62, 4, 'Kabupaten Aceh Barat Daya'),
(56, 4, 'Kabupaten Aceh Besar'),
(64, 4, 'Kabupaten Aceh Jaya'),
(51, 4, 'Kabupaten Aceh Selatan'),
(60, 4, 'Kabupaten Aceh Singkil'),
(66, 4, 'Kabupaten Aceh Tamiang'),
(54, 4, 'Kabupaten Aceh Tengah'),
(52, 4, 'Kabupaten Aceh Tenggara'),
(53, 4, 'Kabupaten Aceh Timur'),
(58, 4, 'Kabupaten Aceh Utara'),
(67, 4, 'Kabupaten Bener Meriah'),
(61, 4, 'Kabupaten Bireuen'),
(63, 4, 'Kabupaten Gayo Lues'),
(65, 4, 'Kabupaten Nagan Raya'),
(57, 4, 'Kabupaten Pidie'),
(68, 4, 'Kabupaten Pidie Jaya'),
(59, 4, 'Kabupaten Simeulue'),
(7, 4, 'Kota Banda Aceh'),
(70, 4, 'Kota Langsa'),
(8, 4, 'Kota Lhokseumawe'),
(69, 4, 'Kota Sabang'),
(71, 4, 'Kota Subulussalam'),
(89, 5, 'Kabupaten Asahan'),
(99, 5, 'Kabupaten Batu Bara'),
(91, 5, 'Kabupaten Dairi'),
(10, 5, 'Kabupaten Deli Serdang'),
(96, 5, 'Kabupaten Humbang Hasundutan'),
(87, 5, 'Kabupaten Karo'),
(90, 5, 'Kabupaten Labuhanbatu'),
(102, 5, 'Kabupaten Labuhanbatu Selatan'),
(103, 5, 'Kabupaten Labuhanbatu Utara'),
(86, 5, 'Kabupaten Langkat'),
(93, 5, 'Kabupaten Mandailing Natal'),
(85, 5, 'Kabupaten Nias'),
(105, 5, 'Kabupaten Nias Barat'),
(94, 5, 'Kabupaten Nias Selatan'),
(104, 5, 'Kabupaten Nias Utara'),
(101, 5, 'Kabupaten Padang Lawas'),
(100, 5, 'Kabupaten Padang Lawas Utara'),
(95, 5, 'Kabupaten Pakpak Bharat'),
(97, 5, 'Kabupaten Samosir'),
(98, 5, 'Kabupaten Serdang Bedagai'),
(88, 5, 'Kabupaten Simalungun'),
(84, 5, 'Kabupaten Tapanuli Selatan'),
(82, 5, 'Kabupaten Tapanuli Tengah'),
(83, 5, 'Kabupaten Tapanuli Utara'),
(92, 5, 'Kabupaten Toba'),
(108, 5, 'Kota Binjai'),
(111, 5, 'Kota Gunungsitoli'),
(9, 5, 'Kota Medan'),
(110, 5, 'Kota Padangsidimpuan'),
(11, 5, 'Kota Pematangsiantar'),
(106, 5, 'Kota Sibolga'),
(107, 5, 'Kota Tanjungbalai'),
(109, 5, 'Kota Tebing Tinggi'),
(118, 6, 'Kabupaten Agam'),
(122, 6, 'Kabupaten Dharmasraya'),
(121, 6, 'Kabupaten Kepulauan Mentawai'),
(119, 6, 'Kabupaten Lima Puluh Kota'),
(117, 6, 'Kabupaten Padang Pariaman'),
(120, 6, 'Kabupaten Pasaman'),
(124, 6, 'Kabupaten Pasaman Barat'),
(113, 6, 'Kabupaten Pesisir Selatan'),
(115, 6, 'Kabupaten Sijunjung'),
(114, 6, 'Kabupaten Solok'),
(123, 6, 'Kabupaten Solok Selatan'),
(116, 6, 'Kabupaten Tanah Datar'),
(13, 6, 'Kota Bukittinggi'),
(12, 6, 'Kota Padang'),
(127, 6, 'Kota Padang Panjang'),
(129, 6, 'Kota Pariaman'),
(128, 6, 'Kota Payakumbuh'),
(126, 6, 'Kota Sawahlunto'),
(125, 6, 'Kota Solok'),
(146, 7, 'Kabupaten Bengkalis'),
(147, 7, 'Kabupaten Indragiri Hilir'),
(145, 7, 'Kabupaten Indragiri Hulu'),
(144, 7, 'Kabupaten Kampar'),
(153, 7, 'Kabupaten Kepulauan Meranti'),
(152, 7, 'Kabupaten Kuantan Singingi'),
(148, 7, 'Kabupaten Pelalawan'),
(150, 7, 'Kabupaten Rokan Hilir'),
(149, 7, 'Kabupaten Rokan Hulu'),
(151, 7, 'Kabupaten Siak'),
(15, 7, 'Kota Dumai'),
(14, 7, 'Kota Pekanbaru'),
(180, 8, 'Kabupaten Banyuasin'),
(183, 8, 'Kabupaten Empat Lawang'),
(177, 8, 'Kabupaten Lahat'),
(176, 8, 'Kabupaten Muara Enim'),
(179, 8, 'Kabupaten Musi Banyuasin'),
(178, 8, 'Kabupaten Musi Rawas'),
(185, 8, 'Kabupaten Musi Rawas Utara'),
(17, 8, 'Kabupaten Ogan Ilir'),
(175, 8, 'Kabupaten Ogan Komering Ilir'),
(174, 8, 'Kabupaten Ogan Komering Ulu'),
(182, 8, 'Kabupaten Ogan Komering Ulu Selatan'),
(181, 8, 'Kabupaten Ogan Komering Ulu Timur'),
(184, 8, 'Kabupaten Penukal Abab Lematang Ilir'),
(187, 8, 'Kota Lubuk Linggau'),
(186, 8, 'Kota Pagar Alam'),
(16, 8, 'Kota Palembang'),
(188, 8, 'Kota Prabumulih'),
(207, 9, 'Kabupaten Lampung Barat'),
(204, 9, 'Kabupaten Lampung Selatan'),
(205, 9, 'Kabupaten Lampung Tengah'),
(210, 9, 'Kabupaten Lampung Timur'),
(206, 9, 'Kabupaten Lampung Utara'),
(214, 9, 'Kabupaten Mesuji'),
(212, 9, 'Kabupaten Pesawaran'),
(216, 9, 'Kabupaten Pesisir Barat'),
(213, 9, 'Kabupaten Pringsewu'),
(209, 9, 'Kabupaten Tanggamus'),
(208, 9, 'Kabupaten Tulang Bawang'),
(215, 9, 'Kabupaten Tulang Bawang Barat'),
(211, 9, 'Kabupaten Way Kanan'),
(18, 9, 'Kota Bandar Lampung'),
(19, 9, 'Kota Metro'),
(397, 10, 'Kabupaten Lebak'),
(396, 10, 'Kabupaten Pandeglang'),
(399, 10, 'Kabupaten Serang'),
(398, 10, 'Kabupaten Tangerang'),
(400, 10, 'Kota Cilegon'),
(21, 10, 'Kota Serang'),
(20, 10, 'Kota Tangerang'),
(22, 10, 'Kota Tangerang Selatan'),
(269, 11, 'Kabupaten Banjarnegara'),
(33, 11, 'Kabupaten Banyumas'),
(290, 11, 'Kabupaten Batang'),
(281, 11, 'Kabupaten Blora'),
(274, 11, 'Kabupaten Boyolali'),
(294, 11, 'Kabupaten Brebes'),
(267, 11, 'Kabupaten Cilacap'),
(286, 11, 'Kabupaten Demak'),
(280, 11, 'Kabupaten Grobogan'),
(285, 11, 'Kabupaten Jepara'),
(278, 11, 'Kabupaten Karanganyar'),
(270, 11, 'Kabupaten Kebumen'),
(289, 11, 'Kabupaten Kendal'),
(275, 11, 'Kabupaten Klaten'),
(284, 11, 'Kabupaten Kudus'),
(273, 11, 'Kabupaten Magelang'),
(283, 11, 'Kabupaten Pati'),
(291, 11, 'Kabupaten Pekalongan'),
(292, 11, 'Kabupaten Pemalang'),
(268, 11, 'Kabupaten Purbalingga'),
(271, 11, 'Kabupaten Purworejo'),
(282, 11, 'Kabupaten Rembang'),
(287, 11, 'Kabupaten Semarang'),
(279, 11, 'Kabupaten Sragen'),
(276, 11, 'Kabupaten Sukoharjo'),
(293, 11, 'Kabupaten Tegal'),
(288, 11, 'Kabupaten Temanggung'),
(277, 11, 'Kabupaten Wonogiri'),
(272, 11, 'Kabupaten Wonosobo'),
(295, 11, 'Kota Magelang'),
(297, 11, 'Kota Pekalongan'),
(296, 11, 'Kota Salatiga'),
(31, 11, 'Kota Semarang'),
(32, 11, 'Kota Surakarta'),
(34, 11, 'Kota Tegal'),
(37, 12, 'Kabupaten Bantul'),
(331, 12, 'Kabupaten Gunungkidul'),
(330, 12, 'Kabupaten Kulon Progo'),
(36, 12, 'Kabupaten Sleman'),
(35, 12, 'Kota Yogyakarta'),
(41, 13, 'Kabupaten Badung'),
(407, 13, 'Kabupaten Bangli'),
(409, 13, 'Kabupaten Buleleng'),
(405, 13, 'Kabupaten Gianyar'),
(403, 13, 'Kabupaten Jembrana'),
(408, 13, 'Kabupaten Karangasem'),
(406, 13, 'Kabupaten Klungkung'),
(404, 13, 'Kabupaten Tabanan'),
(40, 13, 'Kota Denpasar'),
(423, 14, 'Kabupaten Bima'),
(422, 14, 'Kabupaten Dompu'),
(418, 14, 'Kabupaten Lombok Barat'),
(419, 14, 'Kabupaten Lombok Tengah'),
(420, 14, 'Kabupaten Lombok Timur'),
(425, 14, 'Kabupaten Lombok Utara'),
(421, 14, 'Kabupaten Sumbawa'),
(424, 14, 'Kabupaten Sumbawa Barat'),
(426, 14, 'Kota Bima'),
(42, 14, 'Kota Mataram'),
(470, 15, 'Kabupaten Bengkayang'),
(469, 15, 'Kabupaten Kapuas Hulu'),
(474, 15, 'Kabupaten Kayong Utara'),
(467, 15, 'Kabupaten Ketapang'),
(475, 15, 'Kabupaten Kubu Raya'),
(471, 15, 'Kabupaten Landak'),
(473, 15, 'Kabupaten Melawi'),
(465, 15, 'Kabupaten Mempawah'),
(464, 15, 'Kabupaten Sambas'),
(466, 15, 'Kabupaten Sanggau'),
(472, 15, 'Kabupaten Sekadau'),
(468, 15, 'Kabupaten Sintang'),
(43, 15, 'Kota Pontianak'),
(476, 15, 'Kota Singkawang'),
(504, 16, 'Kabupaten Balangan'),
(496, 16, 'Kabupaten Banjar'),
(497, 16, 'Kabupaten Barito Kuala'),
(499, 16, 'Kabupaten Hulu Sungai Selatan'),
(500, 16, 'Kabupaten Hulu Sungai Tengah'),
(501, 16, 'Kabupaten Hulu Sungai Utara'),
(495, 16, 'Kabupaten Kotabaru'),
(502, 16, 'Kabupaten Tabalong'),
(503, 16, 'Kabupaten Tanah Bumbu'),
(494, 16, 'Kabupaten Tanah Laut'),
(498, 16, 'Kabupaten Tapin'),
(505, 16, 'Kota Banjarbaru'),
(44, 16, 'Kota Banjarmasin'),
(511, 17, 'Kabupaten Berau'),
(512, 17, 'Kabupaten Kutai Barat'),
(510, 17, 'Kabupaten Kutai Kartanegara'),
(513, 17, 'Kabupaten Kutai Timur'),
(515, 17, 'Kabupaten Mahakam Ulu'),
(509, 17, 'Kabupaten Paser'),
(514, 17, 'Kabupaten Penajam Paser Utara'),
(46, 17, 'Kota Balikpapan'),
(516, 17, 'Kota Bontang'),
(45, 17, 'Kota Samarinda'),
(531, 18, 'Kabupaten Bolaang Mongondow'),
(541, 18, 'Kabupaten Bolaang Mongondow Selatan'),
(540, 18, 'Kabupaten Bolaang Mongondow Timur'),
(538, 18, 'Kabupaten Bolaang Mongondow Utara'),
(533, 18, 'Kabupaten Kepulauan Sangihe'),
(539, 18, 'Kabupaten Kepulauan Siau Tagulandang Biaro'),
(534, 18, 'Kabupaten Kepulauan Talaud'),
(532, 18, 'Kabupaten Minahasa'),
(535, 18, 'Kabupaten Minahasa Selatan'),
(537, 18, 'Kabupaten Minahasa Tenggara'),
(536, 18, 'Kabupaten Minahasa Utara'),
(542, 18, 'Kota Bitung'),
(544, 18, 'Kota Kotamobagu'),
(47, 18, 'Kota Manado'),
(543, 18, 'Kota Tomohon'),
(563, 19, 'Kabupaten Bantaeng'),
(570, 19, 'Kabupaten Barru'),
(567, 19, 'Kabupaten Bone'),
(562, 19, 'Kabupaten Bulukumba'),
(575, 19, 'Kabupaten Enrekang'),
(49, 19, 'Kabupaten Gowa'),
(564, 19, 'Kabupaten Jeneponto'),
(561, 19, 'Kabupaten Kepulauan Selayar'),
(576, 19, 'Kabupaten Luwu'),
(579, 19, 'Kabupaten Luwu Timur'),
(578, 19, 'Kabupaten Luwu Utara'),
(568, 19, 'Kabupaten Maros'),
(569, 19, 'Kabupaten Pangkajene dan Kepulauan'),
(574, 19, 'Kabupaten Pinrang'),
(573, 19, 'Kabupaten Sidenreng Rappang'),
(566, 19, 'Kabupaten Sinjai'),
(571, 19, 'Kabupaten Soppeng'),
(565, 19, 'Kabupaten Takalar'),
(577, 19, 'Kabupaten Tana Toraja'),
(580, 19, 'Kabupaten Toraja Utara'),
(572, 19, 'Kabupaten Wajo'),
(48, 19, 'Kota Makassar'),
(582, 19, 'Kota Palopo'),
(581, 19, 'Kota Parepare'),
(669, 20, 'Kabupaten Biak Numfor'),
(667, 20, 'Kabupaten Jayapura'),
(671, 20, 'Kabupaten Keerom'),
(668, 20, 'Kabupaten Kepulauan Yapen'),
(674, 20, 'Kabupaten Mamberamo Raya'),
(670, 20, 'Kabupaten Sarmi'),
(673, 20, 'Kabupaten Supiori'),
(672, 20, 'Kabupaten Waropen'),
(50, 20, 'Kota Jayapura'),
(162, 21, 'Kabupaten Batanghari'),
(166, 21, 'Kabupaten Bungo'),
(159, 21, 'Kabupaten Kerinci'),
(160, 21, 'Kabupaten Merangin'),
(163, 21, 'Kabupaten Muaro Jambi'),
(161, 21, 'Kabupaten Sarolangun'),
(164, 21, 'Kabupaten Tanjung Jabung Barat'),
(165, 21, 'Kabupaten Tanjung Jabung Timur'),
(167, 21, 'Kabupaten Tebo'),
(168, 21, 'Kota Jambi'),
(169, 21, 'Kota Sungai Penuh'),
(189, 22, 'Kabupaten Bengkulu Selatan'),
(197, 22, 'Kabupaten Bengkulu Tengah'),
(191, 22, 'Kabupaten Bengkulu Utara'),
(192, 22, 'Kabupaten Kaur'),
(196, 22, 'Kabupaten Kepahiang'),
(195, 22, 'Kabupaten Lebong'),
(194, 22, 'Kabupaten Mukomuko'),
(190, 22, 'Kabupaten Rejang Lebong'),
(193, 22, 'Kabupaten Seluma'),
(198, 22, 'Kota Bengkulu'),
(219, 23, 'Kabupaten Bangka'),
(223, 23, 'Kabupaten Bangka Barat'),
(221, 23, 'Kabupaten Bangka Selatan'),
(222, 23, 'Kabupaten Bangka Tengah'),
(220, 23, 'Kabupaten Belitung'),
(224, 23, 'Kabupaten Belitung Timur'),
(225, 23, 'Kota Pangkal Pinang'),
(226, 24, 'Kabupaten Bintan'),
(227, 24, 'Kabupaten Karimun'),
(230, 24, 'Kabupaten Kepulauan Anambas'),
(229, 24, 'Kabupaten Lingga'),
(228, 24, 'Kabupaten Natuna'),
(231, 24, 'Kota Batam'),
(232, 24, 'Kota Tanjung Pinang'),
(437, 25, 'Kabupaten Alor'),
(436, 25, 'Kabupaten Belu'),
(440, 25, 'Kabupaten Ende'),
(438, 25, 'Kabupaten Flores Timur'),
(433, 25, 'Kabupaten Kupang'),
(445, 25, 'Kabupaten Lembata'),
(453, 25, 'Kabupaten Malaka'),
(442, 25, 'Kabupaten Manggarai'),
(447, 25, 'Kabupaten Manggarai Barat'),
(451, 25, 'Kabupaten Manggarai Timur'),
(448, 25, 'Kabupaten Nagekeo'),
(441, 25, 'Kabupaten Ngada'),
(446, 25, 'Kabupaten Rote Ndao'),
(452, 25, 'Kabupaten Sabu Raijua'),
(439, 25, 'Kabupaten Sikka'),
(444, 25, 'Kabupaten Sumba Barat'),
(450, 25, 'Kabupaten Sumba Barat Daya'),
(449, 25, 'Kabupaten Sumba Tengah'),
(443, 25, 'Kabupaten Sumba Timur'),
(434, 25, 'Kabupaten Timor Tengah Selatan'),
(435, 25, 'Kabupaten Timor Tengah Utara'),
(454, 25, 'Kota Kupang'),
(482, 26, 'Kabupaten Barito Selatan'),
(491, 26, 'Kabupaten Barito Timur'),
(483, 26, 'Kabupaten Barito Utara'),
(488, 26, 'Kabupaten Gunung Mas'),
(481, 26, 'Kabupaten Kapuas'),
(484, 26, 'Kabupaten Katingan'),
(479, 26, 'Kabupaten Kotawaringin Barat'),
(480, 26, 'Kabupaten Kotawaringin Timur'),
(487, 26, 'Kabupaten Lamandau'),
(490, 26, 'Kabupaten Murung Raya'),
(489, 26, 'Kabupaten Pulang Pisau'),
(485, 26, 'Kabupaten Seruyan'),
(486, 26, 'Kabupaten Sukamara'),
(492, 26, 'Kota Palangkaraya'),
(524, 27, 'Kabupaten Bulungan'),
(525, 27, 'Kabupaten Malinau'),
(526, 27, 'Kabupaten Nunukan'),
(527, 27, 'Kabupaten Tana Tidung'),
(528, 27, 'Kota Tarakan'),
(546, 28, 'Kabupaten Banggai'),
(552, 28, 'Kabupaten Banggai Kepulauan'),
(556, 28, 'Kabupaten Banggai Laut'),
(550, 28, 'Kabupaten Buol'),
(548, 28, 'Kabupaten Donggala'),
(551, 28, 'Kabupaten Morowali'),
(557, 28, 'Kabupaten Morowali Utara'),
(553, 28, 'Kabupaten Parigi Moutong'),
(547, 28, 'Kabupaten Poso'),
(555, 28, 'Kabupaten Sigi'),
(554, 28, 'Kabupaten Tojo Una Una'),
(549, 28, 'Kabupaten Toli-Toli'),
(558, 28, 'Kota Palu'),
(597, 29, 'Kabupaten Bombana'),
(595, 29, 'Kabupaten Buton'),
(606, 29, 'Kabupaten Buton Selatan'),
(605, 29, 'Kabupaten Buton Tengah'),
(601, 29, 'Kabupaten Buton Utara'),
(592, 29, 'Kabupaten Kolaka'),
(602, 29, 'Kabupaten Kolaka Timur'),
(599, 29, 'Kabupaten Kolaka Utara'),
(593, 29, 'Kabupaten Konawe'),
(603, 29, 'Kabupaten Konawe Kepulauan'),
(596, 29, 'Kabupaten Konawe Selatan'),
(600, 29, 'Kabupaten Konawe Utara'),
(594, 29, 'Kabupaten Muna'),
(604, 29, 'Kabupaten Muna Barat'),
(598, 29, 'Kabupaten Wakatobi'),
(608, 29, 'Kota Bau Bau'),
(607, 29, 'Kota Kendari'),
(624, 30, 'Kabupaten Boalemo'),
(625, 30, 'Kabupaten Bone Bolango'),
(623, 30, 'Kabupaten Gorontalo'),
(627, 30, 'Kabupaten Gorontalo Utara'),
(626, 30, 'Kabupaten Pohuwato'),
(628, 30, 'Kota Gorontalo'),
(634, 31, 'Kabupaten Majene'),
(632, 31, 'Kabupaten Mamasa'),
(631, 31, 'Kabupaten Mamuju'),
(635, 31, 'Kabupaten Mamuju Tengah'),
(630, 31, 'Kabupaten Pasangkayu'),
(633, 31, 'Kabupaten Polewali Mandar'),
(640, 32, 'Kabupaten Buru'),
(645, 32, 'Kabupaten Buru Selatan'),
(643, 32, 'Kabupaten Kepulauan Aru'),
(639, 32, 'Kabupaten Kepulauan Tanimbar'),
(644, 32, 'Kabupaten Maluku Barat Daya'),
(637, 32, 'Kabupaten Maluku Tengah'),
(638, 32, 'Kabupaten Maluku Tenggara'),
(642, 32, 'Kabupaten Seram Bagian Barat'),
(641, 32, 'Kabupaten Seram Bagian Timur'),
(646, 32, 'Kota Ambon'),
(647, 32, 'Kota Tual'),
(652, 33, 'Kabupaten Halmahera Barat'),
(655, 33, 'Kabupaten Halmahera Selatan'),
(653, 33, 'Kabupaten Halmahera Tengah'),
(657, 33, 'Kabupaten Halmahera Timur'),
(654, 33, 'Kabupaten Halmahera Utara'),
(656, 33, 'Kabupaten Kepulauan Sula'),
(658, 33, 'Kabupaten Pulau Morotai'),
(659, 33, 'Kabupaten Pulau Taliabu'),
(660, 33, 'Kota Ternate'),
(661, 33, 'Kota Tidore Kepulauan'),
(683, 34, 'Kabupaten Fak Fak'),
(686, 34, 'Kabupaten Kaimana'),
(682, 34, 'Kabupaten Manokwari'),
(687, 34, 'Kabupaten Manokwari Selatan'),
(688, 34, 'Kabupaten Pegunungan Arfak'),
(684, 34, 'Kabupaten Teluk Bintuni'),
(685, 34, 'Kabupaten Teluk Wondama'),
(692, 35, 'Kabupaten Asmat'),
(690, 35, 'Kabupaten Boven Digoel'),
(691, 35, 'Kabupaten Mappi'),
(689, 35, 'Kabupaten Merauke'),
(703, 36, 'Kabupaten Deiyai'),
(701, 36, 'Kabupaten Dogiyai'),
(702, 36, 'Kabupaten Intan Jaya'),
(699, 36, 'Kabupaten Mimika'),
(696, 36, 'Kabupaten Nabire'),
(698, 36, 'Kabupaten Paniai'),
(700, 36, 'Kabupaten Puncak'),
(697, 36, 'Kabupaten Puncak Jaya'),
(711, 37, 'Kabupaten Jayawijaya'),
(717, 37, 'Kabupaten Lanny Jaya'),
(715, 37, 'Kabupaten Mamberamo Tengah'),
(718, 37, 'Kabupaten Nduga'),
(712, 37, 'Kabupaten Pegunungan Bintang'),
(714, 37, 'Kabupaten Tolikara'),
(713, 37, 'Kabupaten Yahukimo'),
(716, 37, 'Kabupaten Yalimo'),
(730, 38, 'Kabupaten Maybrat'),
(728, 38, 'Kabupaten Raja Ampat'),
(726, 38, 'Kabupaten Sorong'),
(727, 38, 'Kabupaten Sorong Selatan'),
(729, 38, 'Kabupaten Tambrauw'),
(731, 38, 'Kota Sorong');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan_donor`
--

CREATE TABLE `kegiatan_donor` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `penyelenggara` varchar(150) DEFAULT NULL,
  `kontak_nama` varchar(100) DEFAULT NULL,
  `kontak_telepon` varchar(20) DEFAULT NULL,
  `kontak_email` varchar(100) DEFAULT NULL,
  `target_peserta` int(11) DEFAULT NULL,
  `poster` varchar(64) DEFAULT NULL,
  `status` enum('draft','dipublikasikan','selesai','dibatalkan') NOT NULL DEFAULT 'draft',
  `alasan_batal` varchar(255) DEFAULT NULL,
  `dibuat_oleh` int(11) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL,
  `dipublikasikan_pada` datetime DEFAULT NULL,
  `ditutup_pada` datetime DEFAULT NULL,
  `dibatalkan_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan_donor`
--

INSERT INTO `kegiatan_donor` (`id`, `nama`, `deskripsi`, `penyelenggara`, `kontak_nama`, `kontak_telepon`, `kontak_email`, `target_peserta`, `poster`, `status`, `alasan_batal`, `dibuat_oleh`, `dibuat_pada`, `dipublikasikan_pada`, `ditutup_pada`, `dibatalkan_pada`) VALUES
(1, 'Donor Reguler — UTD PMI Kota Malang', 'Layanan donor darah rutin di UTD PMI Kota Malang.', 'UTD PMI Kota Malang', 'Layanan UTD', '0341000000', 'utd.malang@donor.test', 60, NULL, 'dipublikasikan', NULL, 1, '2026-12-11 03:23:21', '2026-12-11 03:23:21', NULL, NULL),
(2, 'Donor Darah Kampus 2026', 'Donor darah bersama sivitas kampus, dua sesi.', 'UTD PMI Kota Malang', 'Panitia Kampus', '0811000000', 'kampus@donor.test', 22, NULL, 'dipublikasikan', NULL, 1, '2026-12-11 03:23:21', '2026-12-11 03:23:21', NULL, NULL),
(3, 'Donor Reguler — UTD PMI Depok', 'Layanan donor darah rutin di UTD PMI Depok.', 'UTD PMI Depok', 'Layanan UTD', '0217000000', 'utd.depok@donor.test', 15, NULL, 'dipublikasikan', NULL, 1, '2026-12-11 03:23:21', '2026-12-11 03:23:21', NULL, NULL),
(4, 'Donor Darah Akhir Tahun', 'Rencana kegiatan akhir tahun (masih draft).', 'UTD PMI Kota Malang', NULL, NULL, NULL, NULL, NULL, 'draft', NULL, 1, '2026-12-11 03:23:21', NULL, NULL, NULL),
(5, 'Uji Coba Donor Serentak Desember', 'Kegiatan uji coba untuk mengetes seluruh alur: daftar, check-in, pemeriksaan, dan riwayat.', 'Tim Uji Aplikasi', 'Admin Uji', '081234567890', 'uji@donor.test', 80, NULL, 'dipublikasikan', NULL, 1, '2026-12-13 21:56:59', '2026-12-13 21:56:59', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` bigint(20) NOT NULL,
  `dibuat` datetime NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_pengguna` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `objek_tipe` varchar(30) DEFAULT NULL,
  `objek_id` int(11) DEFAULT NULL,
  `ringkasan` varchar(255) DEFAULT NULL,
  `perubahan` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `dibuat`, `user_id`, `nama_pengguna`, `role`, `aksi`, `objek_tipe`, `objek_id`, `ringkasan`, `perubahan`, `ip`) VALUES
(1, '2026-12-11 03:24:13', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(2, '2026-12-11 03:27:14', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(3, '2026-12-11 03:27:56', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '::1'),
(4, '2026-12-11 03:29:02', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '::1'),
(5, '2026-12-11 03:29:41', 5, 'foku', 'pendonor', 'akun.daftar', 'users', 5, 'Pendaftaran akun pendonor eeleh240@gmail.com', NULL, '::1'),
(6, '2026-12-11 03:30:16', 5, 'foku', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 3, 'Profil pendonor dilengkapi (1111********1111)', NULL, '::1'),
(7, '2026-12-11 03:30:45', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '::1'),
(8, '2026-12-11 03:31:09', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '::1'),
(9, '2026-12-11 03:31:55', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '::1'),
(10, '2026-12-11 03:32:39', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 5, 'Pemeriksaan kunjungan #5: keputusan layak', '{\"catatan_pemeriksaan\":\"diubah\",\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(11, '2026-12-11 03:32:56', 5, 'foku', 'pendonor', 'login.berhasil', 'login', 5, 'Login: eeleh240@gmail.com', NULL, '::1'),
(12, '2026-12-12 23:19:30', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(13, '2026-12-12 23:33:31', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(14, '2026-12-12 23:34:17', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(15, '2026-12-12 23:38:59', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(16, '2026-12-13 00:35:12', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(17, '2026-12-13 00:46:44', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(18, '2026-12-13 01:30:36', 5, 'foku', 'pendonor', 'login.berhasil', 'login', 5, 'Login: eeleh240@gmail.com', NULL, '::1'),
(19, '2026-12-13 02:28:11', 5, 'foku', 'pendonor', 'login.berhasil', 'login', 5, 'Login: eeleh240@gmail.com', NULL, '::1'),
(20, '2026-12-13 02:28:48', 5, 'foku', 'pendonor', 'pendonor.ubah', 'pendonor', 3, 'Profil diubah oleh pendonor', '{\"nama\":{\"dari\":\"foku\",\"ke\":\"fokus\"}}', '::1'),
(21, '2026-12-13 17:38:24', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: budiono@gmail.com', NULL, '::1'),
(22, '2026-12-13 17:39:14', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(23, '2026-12-13 17:40:22', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 6, 'Jadwal #6 dibuat untuk kegiatan #4', '{\"kegiatan_id\":{\"dari\":null,\"ke\":4},\"lokasi_id\":{\"dari\":null,\"ke\":2},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-24\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":30}}', '::1'),
(24, '2026-12-13 21:30:39', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: budiono@gmail.com', NULL, '::1'),
(25, '2026-12-13 21:30:59', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: admin@donor.test', NULL, '::1'),
(26, '2026-12-13 21:31:05', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(27, '2026-12-13 21:33:14', 1, 'Admin', 'admin', 'pengumuman.tambah', 'pengumuman', 3, 'Pengumuman dibuat: pahmi lapar', NULL, '::1'),
(28, '2026-12-13 21:56:48', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(29, '2026-12-13 21:56:48', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 4, 'Provinsi Aceh ditambahkan', NULL, '::1'),
(30, '2026-12-13 21:56:48', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 7, 'Kabupaten/kota Kota Banda Aceh ditambahkan', NULL, '::1'),
(31, '2026-12-13 21:56:48', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 8, 'Kabupaten/kota Kota Lhokseumawe ditambahkan', NULL, '::1'),
(32, '2026-12-13 21:56:48', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 5, 'Provinsi Sumatera Utara ditambahkan', NULL, '::1'),
(33, '2026-12-13 21:56:48', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 9, 'Kabupaten/kota Kota Medan ditambahkan', NULL, '::1'),
(34, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 10, 'Kabupaten/kota Kabupaten Deli Serdang ditambahkan', NULL, '::1'),
(35, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 11, 'Kabupaten/kota Kota Pematangsiantar ditambahkan', NULL, '::1'),
(36, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 6, 'Provinsi Sumatera Barat ditambahkan', NULL, '::1'),
(37, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 12, 'Kabupaten/kota Kota Padang ditambahkan', NULL, '::1'),
(38, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 13, 'Kabupaten/kota Kota Bukittinggi ditambahkan', NULL, '::1'),
(39, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 7, 'Provinsi Riau ditambahkan', NULL, '::1'),
(40, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 14, 'Kabupaten/kota Kota Pekanbaru ditambahkan', NULL, '::1'),
(41, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 15, 'Kabupaten/kota Kota Dumai ditambahkan', NULL, '::1'),
(42, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 8, 'Provinsi Sumatera Selatan ditambahkan', NULL, '::1'),
(43, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 16, 'Kabupaten/kota Kota Palembang ditambahkan', NULL, '::1'),
(44, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 17, 'Kabupaten/kota Kabupaten Ogan Ilir ditambahkan', NULL, '::1'),
(45, '2026-12-13 21:56:49', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 9, 'Provinsi Lampung ditambahkan', NULL, '::1'),
(46, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 18, 'Kabupaten/kota Kota Bandar Lampung ditambahkan', NULL, '::1'),
(47, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 19, 'Kabupaten/kota Kota Metro ditambahkan', NULL, '::1'),
(48, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 10, 'Provinsi Banten ditambahkan', NULL, '::1'),
(49, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 20, 'Kabupaten/kota Kota Tangerang ditambahkan', NULL, '::1'),
(50, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 21, 'Kabupaten/kota Kota Serang ditambahkan', NULL, '::1'),
(51, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 22, 'Kabupaten/kota Kota Tangerang Selatan ditambahkan', NULL, '::1'),
(52, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 23, 'Kabupaten/kota Jakarta Pusat ditambahkan', NULL, '::1'),
(53, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 24, 'Kabupaten/kota Jakarta Utara ditambahkan', NULL, '::1'),
(54, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 25, 'Kabupaten/kota Jakarta Barat ditambahkan', NULL, '::1'),
(55, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 26, 'Kabupaten/kota Jakarta Timur ditambahkan', NULL, '::1'),
(56, '2026-12-13 21:56:50', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 27, 'Kabupaten/kota Kota Bekasi ditambahkan', NULL, '::1'),
(57, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 28, 'Kabupaten/kota Kota Bogor ditambahkan', NULL, '::1'),
(58, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 29, 'Kabupaten/kota Kabupaten Bandung ditambahkan', NULL, '::1'),
(59, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 30, 'Kabupaten/kota Kota Cirebon ditambahkan', NULL, '::1'),
(60, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 11, 'Provinsi Jawa Tengah ditambahkan', NULL, '::1'),
(61, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 31, 'Kabupaten/kota Kota Semarang ditambahkan', NULL, '::1'),
(62, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 32, 'Kabupaten/kota Kota Surakarta ditambahkan', NULL, '::1'),
(63, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 33, 'Kabupaten/kota Kabupaten Banyumas ditambahkan', NULL, '::1'),
(64, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 34, 'Kabupaten/kota Kota Tegal ditambahkan', NULL, '::1'),
(65, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 12, 'Provinsi DI Yogyakarta ditambahkan', NULL, '::1'),
(66, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 35, 'Kabupaten/kota Kota Yogyakarta ditambahkan', NULL, '::1'),
(67, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 36, 'Kabupaten/kota Kabupaten Sleman ditambahkan', NULL, '::1'),
(68, '2026-12-13 21:56:51', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 37, 'Kabupaten/kota Kabupaten Bantul ditambahkan', NULL, '::1'),
(69, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 38, 'Kabupaten/kota Kabupaten Sidoarjo ditambahkan', NULL, '::1'),
(70, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 39, 'Kabupaten/kota Kota Kediri ditambahkan', NULL, '::1'),
(71, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 13, 'Provinsi Bali ditambahkan', NULL, '::1'),
(72, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 40, 'Kabupaten/kota Kota Denpasar ditambahkan', NULL, '::1'),
(73, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 41, 'Kabupaten/kota Kabupaten Badung ditambahkan', NULL, '::1'),
(74, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 14, 'Provinsi Nusa Tenggara Barat ditambahkan', NULL, '::1'),
(75, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 42, 'Kabupaten/kota Kota Mataram ditambahkan', NULL, '::1'),
(76, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 15, 'Provinsi Kalimantan Barat ditambahkan', NULL, '::1'),
(77, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 43, 'Kabupaten/kota Kota Pontianak ditambahkan', NULL, '::1'),
(78, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 16, 'Provinsi Kalimantan Selatan ditambahkan', NULL, '::1'),
(79, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 44, 'Kabupaten/kota Kota Banjarmasin ditambahkan', NULL, '::1'),
(80, '2026-12-13 21:56:52', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 17, 'Provinsi Kalimantan Timur ditambahkan', NULL, '::1'),
(81, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 45, 'Kabupaten/kota Kota Samarinda ditambahkan', NULL, '::1'),
(82, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 46, 'Kabupaten/kota Kota Balikpapan ditambahkan', NULL, '::1'),
(83, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 18, 'Provinsi Sulawesi Utara ditambahkan', NULL, '::1'),
(84, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 47, 'Kabupaten/kota Kota Manado ditambahkan', NULL, '::1'),
(85, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 19, 'Provinsi Sulawesi Selatan ditambahkan', NULL, '::1'),
(86, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 48, 'Kabupaten/kota Kota Makassar ditambahkan', NULL, '::1'),
(87, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 49, 'Kabupaten/kota Kabupaten Gowa ditambahkan', NULL, '::1'),
(88, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'provinsi', 20, 'Provinsi Papua ditambahkan', NULL, '::1'),
(89, '2026-12-13 21:56:53', 1, 'Admin', 'admin', 'wilayah.tambah', 'kabupaten', 50, 'Kabupaten/kota Kota Jayapura ditambahkan', NULL, '::1'),
(90, '2026-12-13 21:56:54', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(91, '2026-12-13 21:56:54', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 4, 'Lokasi UTD PMI Kota Semarang ditambahkan', NULL, '::1'),
(92, '2026-12-13 21:56:54', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 5, 'Lokasi UTD PMI Kota Yogyakarta ditambahkan', NULL, '::1'),
(93, '2026-12-13 21:56:55', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 6, 'Lokasi UTD PMI Kota Medan ditambahkan', NULL, '::1'),
(94, '2026-12-13 21:56:55', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 7, 'Lokasi UTD PMI Kota Makassar ditambahkan', NULL, '::1'),
(95, '2026-12-13 21:56:55', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 8, 'Lokasi UTD PMI Kota Bandung ditambahkan', NULL, '::1'),
(96, '2026-12-13 21:56:55', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 9, 'Lokasi UTD PMI Kota Denpasar ditambahkan', NULL, '::1'),
(97, '2026-12-13 21:56:55', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 10, 'Lokasi Aula Balai Kota Bekasi ditambahkan', NULL, '::1'),
(98, '2026-12-13 21:56:55', 1, 'Admin', 'admin', 'lokasi.tambah', 'lokasi', 11, 'Lokasi UTD PMI Jakarta Pusat ditambahkan', NULL, '::1'),
(99, '2026-12-13 21:56:59', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(100, '2026-12-13 21:56:59', 1, 'Admin', 'admin', 'kegiatan.tambah', 'kegiatan', 5, 'Kegiatan \"Uji Coba Donor Serentak Desember\" dibuat (draft)', NULL, '::1'),
(101, '2026-12-13 21:56:59', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 7, 'Jadwal #7 dibuat untuk kegiatan #5', '{\"kegiatan_id\":{\"dari\":null,\"ke\":5},\"lokasi_id\":{\"dari\":null,\"ke\":4},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-13\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"07:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"23:30\"},\"kuota\":{\"dari\":null,\"ke\":60}}', '::1'),
(102, '2026-12-13 21:56:59', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 8, 'Jadwal #8 dibuat untuk kegiatan #5', '{\"kegiatan_id\":{\"dari\":null,\"ke\":5},\"lokasi_id\":{\"dari\":null,\"ke\":5},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-13\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"23:30\"},\"kuota\":{\"dari\":null,\"ke\":20}}', '::1'),
(103, '2026-12-13 21:56:59', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 9, 'Jadwal #9 dibuat untuk kegiatan #5', '{\"kegiatan_id\":{\"dari\":null,\"ke\":5},\"lokasi_id\":{\"dari\":null,\"ke\":6},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-20\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":30}}', '::1'),
(104, '2026-12-13 21:56:59', 1, 'Admin', 'admin', 'kegiatan.publikasi', 'kegiatan', 5, 'Kegiatan #5 dipublikasikan', '{\"status\":{\"dari\":\"draft\",\"ke\":\"dipublikasikan\"}}', '::1'),
(105, '2026-12-13 21:57:00', 1, 'Admin', 'admin', 'penugasan.tambah', 'kegiatan', 5, 'Petugas Registrasi ditugaskan sebagai Registrasi di kegiatan #5 (seluruh kegiatan)', NULL, '::1'),
(106, '2026-12-13 21:57:00', 1, 'Admin', 'admin', 'penugasan.tambah', 'kegiatan', 5, 'Petugas Pemeriksaan ditugaskan sebagai Pemeriksaan di kegiatan #5 (seluruh kegiatan)', NULL, '::1'),
(107, '2026-12-13 21:57:00', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(108, '2026-12-13 21:57:00', 1, 'Admin', 'admin', 'akun.tambah', 'users', 6, 'Akun pendonor uji01@donor.test dibuat petugas', NULL, '::1'),
(109, '2026-12-13 21:57:00', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 4, 'Pendonor baru 3374********7919 ditambahkan', NULL, '::1'),
(110, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'akun.tambah', 'users', 7, 'Akun pendonor uji02@donor.test dibuat petugas', NULL, '::1'),
(111, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 5, 'Pendonor baru 3374********5838 ditambahkan', NULL, '::1'),
(112, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'akun.tambah', 'users', 8, 'Akun pendonor uji03@donor.test dibuat petugas', NULL, '::1'),
(113, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 6, 'Pendonor baru 3374********3757 ditambahkan', NULL, '::1'),
(114, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'akun.tambah', 'users', 9, 'Akun pendonor uji04@donor.test dibuat petugas', NULL, '::1'),
(115, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 7, 'Pendonor baru 3374********1676 ditambahkan', NULL, '::1'),
(116, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'akun.tambah', 'users', 10, 'Akun pendonor uji05@donor.test dibuat petugas', NULL, '::1'),
(117, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 8, 'Pendonor baru 3374********9595 ditambahkan', NULL, '::1'),
(118, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'akun.tambah', 'users', 11, 'Akun pendonor uji06@donor.test dibuat petugas', NULL, '::1'),
(119, '2026-12-13 21:57:01', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 9, 'Pendonor baru 3374********7514 ditambahkan', NULL, '::1'),
(120, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'akun.tambah', 'users', 12, 'Akun pendonor uji07@donor.test dibuat petugas', NULL, '::1'),
(121, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 10, 'Pendonor baru 3374********5433 ditambahkan', NULL, '::1'),
(122, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'akun.tambah', 'users', 13, 'Akun pendonor uji08@donor.test dibuat petugas', NULL, '::1'),
(123, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 11, 'Pendonor baru 3374********3352 ditambahkan', NULL, '::1'),
(124, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'akun.tambah', 'users', 14, 'Akun pendonor uji09@donor.test dibuat petugas', NULL, '::1'),
(125, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 12, 'Pendonor baru 3374********1271 ditambahkan', NULL, '::1'),
(126, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'akun.tambah', 'users', 15, 'Akun pendonor uji10@donor.test dibuat petugas', NULL, '::1'),
(127, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 13, 'Pendonor baru 3374********9190 ditambahkan', NULL, '::1'),
(128, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'akun.tambah', 'users', 16, 'Akun pendonor uji11@donor.test dibuat petugas', NULL, '::1'),
(129, '2026-12-13 21:57:02', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 14, 'Pendonor baru 3374********7109 ditambahkan', NULL, '::1'),
(130, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'akun.tambah', 'users', 17, 'Akun pendonor uji12@donor.test dibuat petugas', NULL, '::1'),
(131, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 15, 'Pendonor baru 3374********5028 ditambahkan', NULL, '::1'),
(132, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'akun.tambah', 'users', 18, 'Akun pendonor uji13@donor.test dibuat petugas', NULL, '::1'),
(133, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 16, 'Pendonor baru 3374********2947 ditambahkan', NULL, '::1'),
(134, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'akun.tambah', 'users', 19, 'Akun pendonor uji14@donor.test dibuat petugas', NULL, '::1'),
(135, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 17, 'Pendonor baru 3374********0866 ditambahkan', NULL, '::1'),
(136, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'akun.tambah', 'users', 20, 'Akun pendonor uji15@donor.test dibuat petugas', NULL, '::1'),
(137, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 18, 'Pendonor baru 3374********8785 ditambahkan', NULL, '::1'),
(138, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'akun.tambah', 'users', 21, 'Akun pendonor uji16@donor.test dibuat petugas', NULL, '::1'),
(139, '2026-12-13 21:57:03', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 19, 'Pendonor baru 3374********6704 ditambahkan', NULL, '::1'),
(140, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'akun.tambah', 'users', 22, 'Akun pendonor uji17@donor.test dibuat petugas', NULL, '::1'),
(141, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 20, 'Pendonor baru 3374********4623 ditambahkan', NULL, '::1'),
(142, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'akun.tambah', 'users', 23, 'Akun pendonor uji18@donor.test dibuat petugas', NULL, '::1'),
(143, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 21, 'Pendonor baru 3374********2542 ditambahkan', NULL, '::1'),
(144, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'akun.tambah', 'users', 24, 'Akun pendonor uji19@donor.test dibuat petugas', NULL, '::1'),
(145, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 22, 'Pendonor baru 3374********0461 ditambahkan', NULL, '::1'),
(146, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'akun.tambah', 'users', 25, 'Akun pendonor uji20@donor.test dibuat petugas', NULL, '::1'),
(147, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 23, 'Pendonor baru 3374********8380 ditambahkan', NULL, '::1'),
(148, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'akun.tambah', 'users', 26, 'Akun pendonor uji21@donor.test dibuat petugas', NULL, '::1'),
(149, '2026-12-13 21:57:04', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 24, 'Pendonor baru 3374********6299 ditambahkan', NULL, '::1'),
(150, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'akun.tambah', 'users', 27, 'Akun pendonor uji22@donor.test dibuat petugas', NULL, '::1'),
(151, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 25, 'Pendonor baru 3374********4218 ditambahkan', NULL, '::1'),
(152, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'akun.tambah', 'users', 28, 'Akun pendonor uji23@donor.test dibuat petugas', NULL, '::1'),
(153, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 26, 'Pendonor baru 3374********2137 ditambahkan', NULL, '::1'),
(154, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'akun.tambah', 'users', 29, 'Akun pendonor uji24@donor.test dibuat petugas', NULL, '::1'),
(155, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 27, 'Pendonor baru 3374********0056 ditambahkan', NULL, '::1'),
(156, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'akun.tambah', 'users', 30, 'Akun pendonor uji25@donor.test dibuat petugas', NULL, '::1'),
(157, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 28, 'Pendonor baru 3374********7975 ditambahkan', NULL, '::1'),
(158, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'akun.tambah', 'users', 31, 'Akun pendonor uji26@donor.test dibuat petugas', NULL, '::1'),
(159, '2026-12-13 21:57:05', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 29, 'Pendonor baru 3374********5894 ditambahkan', NULL, '::1'),
(160, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'akun.tambah', 'users', 32, 'Akun pendonor uji27@donor.test dibuat petugas', NULL, '::1'),
(161, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 30, 'Pendonor baru 3374********3813 ditambahkan', NULL, '::1'),
(162, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'akun.tambah', 'users', 33, 'Akun pendonor uji28@donor.test dibuat petugas', NULL, '::1'),
(163, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 31, 'Pendonor baru 3374********1732 ditambahkan', NULL, '::1'),
(164, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'akun.tambah', 'users', 34, 'Akun pendonor uji29@donor.test dibuat petugas', NULL, '::1'),
(165, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 32, 'Pendonor baru 3374********9651 ditambahkan', NULL, '::1'),
(166, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'akun.tambah', 'users', 35, 'Akun pendonor uji30@donor.test dibuat petugas', NULL, '::1'),
(167, '2026-12-13 21:57:06', 1, 'Admin', 'admin', 'pendonor.tambah', 'pendonor', 33, 'Pendonor baru 3374********7570 ditambahkan', NULL, '::1'),
(168, '2026-12-13 21:57:07', 36, 'Rina Kurniawan', 'pendonor', 'akun.daftar', 'users', 36, 'Pendaftaran akun pendonor uji31@donor.test', NULL, '::1'),
(169, '2026-12-13 21:57:07', 36, 'Rina Kurniawan', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 34, 'Profil pendonor dilengkapi (3374********5489)', NULL, '::1'),
(170, '2026-12-13 21:57:07', 37, 'Dewi Permata', 'pendonor', 'akun.daftar', 'users', 37, 'Pendaftaran akun pendonor uji32@donor.test', NULL, '::1'),
(171, '2026-12-13 21:57:07', 37, 'Dewi Permata', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 35, 'Profil pendonor dilengkapi (3374********3408)', NULL, '::1'),
(172, '2026-12-13 21:57:08', 38, 'Bayu Santoso', 'pendonor', 'akun.daftar', 'users', 38, 'Pendaftaran akun pendonor uji33@donor.test', NULL, '::1'),
(173, '2026-12-13 21:57:08', 38, 'Bayu Santoso', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 36, 'Profil pendonor dilengkapi (3374********1327)', NULL, '::1'),
(174, '2026-12-13 21:57:08', 39, 'Sari Rahmawati', 'pendonor', 'akun.daftar', 'users', 39, 'Pendaftaran akun pendonor uji34@donor.test', NULL, '::1'),
(175, '2026-12-13 21:57:08', 39, 'Sari Rahmawati', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 37, 'Profil pendonor dilengkapi (3374********9246)', NULL, '::1'),
(176, '2026-12-13 21:57:08', 40, 'Rizky Nugroho', 'pendonor', 'akun.daftar', 'users', 40, 'Pendaftaran akun pendonor uji35@donor.test', NULL, '::1'),
(177, '2026-12-13 21:57:09', 40, 'Rizky Nugroho', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 38, 'Profil pendonor dilengkapi (3374********7165)', NULL, '::1'),
(178, '2026-12-13 21:57:09', 41, 'Putri Siregar', 'pendonor', 'akun.daftar', 'users', 41, 'Pendaftaran akun pendonor uji36@donor.test', NULL, '::1'),
(179, '2026-12-13 21:57:09', 41, 'Putri Siregar', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 39, 'Profil pendonor dilengkapi (3374********5084)', NULL, '::1'),
(180, '2026-12-13 21:57:09', 42, 'Andi Harahap', 'pendonor', 'akun.daftar', 'users', 42, 'Pendaftaran akun pendonor uji37@donor.test', NULL, '::1'),
(181, '2026-12-13 21:57:10', 42, 'Andi Harahap', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 40, 'Profil pendonor dilengkapi (3374********3003)', NULL, '::1'),
(182, '2026-12-13 21:57:10', 43, 'Wulan Utami', 'pendonor', 'akun.daftar', 'users', 43, 'Pendaftaran akun pendonor uji38@donor.test', NULL, '::1'),
(183, '2026-12-13 21:57:10', 43, 'Wulan Utami', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 41, 'Profil pendonor dilengkapi (3374********0922)', NULL, '::1'),
(184, '2026-12-13 21:57:10', 44, 'Fajar Setiawan', 'pendonor', 'akun.daftar', 'users', 44, 'Pendaftaran akun pendonor uji39@donor.test', NULL, '::1'),
(185, '2026-12-13 21:57:11', 44, 'Fajar Setiawan', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 42, 'Profil pendonor dilengkapi (3374********8841)', NULL, '::1'),
(186, '2026-12-13 21:57:11', 45, 'Indah Wibowo', 'pendonor', 'akun.daftar', 'users', 45, 'Pendaftaran akun pendonor uji40@donor.test', NULL, '::1'),
(187, '2026-12-13 21:57:11', 45, 'Indah Wibowo', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 43, 'Profil pendonor dilengkapi (3374********6760)', NULL, '::1'),
(188, '2026-12-13 21:57:16', 6, 'Rina Wijaya', 'pendonor', 'login.berhasil', 'login', 6, 'Login: uji01@donor.test', NULL, '::1'),
(189, '2026-12-13 21:57:16', 7, 'Dewi Lestari', 'pendonor', 'login.berhasil', 'login', 7, 'Login: uji02@donor.test', NULL, '::1'),
(190, '2026-12-13 21:57:17', 8, 'Bayu Pratama', 'pendonor', 'login.berhasil', 'login', 8, 'Login: uji03@donor.test', NULL, '::1'),
(191, '2026-12-13 21:57:17', 9, 'Sari Hidayat', 'pendonor', 'login.berhasil', 'login', 9, 'Login: uji04@donor.test', NULL, '::1'),
(192, '2026-12-13 21:57:18', 10, 'Rizky Kurniawan', 'pendonor', 'login.berhasil', 'login', 10, 'Login: uji05@donor.test', NULL, '::1'),
(193, '2026-12-13 21:57:18', 11, 'Putri Permata', 'pendonor', 'login.berhasil', 'login', 11, 'Login: uji06@donor.test', NULL, '::1'),
(194, '2026-12-13 21:57:19', 12, 'Andi Santoso', 'pendonor', 'login.berhasil', 'login', 12, 'Login: uji07@donor.test', NULL, '::1'),
(195, '2026-12-13 21:57:20', 13, 'Wulan Rahmawati', 'pendonor', 'login.berhasil', 'login', 13, 'Login: uji08@donor.test', NULL, '::1'),
(196, '2026-12-13 21:57:20', 14, 'Fajar Nugroho', 'pendonor', 'login.berhasil', 'login', 14, 'Login: uji09@donor.test', NULL, '::1'),
(197, '2026-12-13 21:57:21', 15, 'Indah Siregar', 'pendonor', 'login.berhasil', 'login', 15, 'Login: uji10@donor.test', NULL, '::1'),
(198, '2026-12-13 21:57:21', 16, 'Yoga Harahap', 'pendonor', 'login.berhasil', 'login', 16, 'Login: uji11@donor.test', NULL, '::1'),
(199, '2026-12-13 21:57:22', 17, 'Lestari Utami', 'pendonor', 'login.berhasil', 'login', 17, 'Login: uji12@donor.test', NULL, '::1'),
(200, '2026-12-13 21:57:22', 18, 'Hendra Setiawan', 'pendonor', 'login.berhasil', 'login', 18, 'Login: uji13@donor.test', NULL, '::1'),
(201, '2026-12-13 21:57:23', 19, 'Maya Wibowo', 'pendonor', 'login.berhasil', 'login', 19, 'Login: uji14@donor.test', NULL, '::1'),
(202, '2026-12-13 21:57:23', 20, 'Joko Saputra', 'pendonor', 'login.berhasil', 'login', 20, 'Login: uji15@donor.test', NULL, '::1'),
(203, '2026-12-13 21:57:24', 21, 'Nadia Wijaya', 'pendonor', 'login.berhasil', 'login', 21, 'Login: uji16@donor.test', NULL, '::1'),
(204, '2026-12-13 21:57:24', 22, 'Teguh Lestari', 'pendonor', 'login.berhasil', 'login', 22, 'Login: uji17@donor.test', NULL, '::1'),
(205, '2026-12-13 21:57:25', 23, 'Ayu Pratama', 'pendonor', 'login.berhasil', 'login', 23, 'Login: uji18@donor.test', NULL, '::1'),
(206, '2026-12-13 21:57:25', 24, 'Dimas Hidayat', 'pendonor', 'login.berhasil', 'login', 24, 'Login: uji19@donor.test', NULL, '::1'),
(207, '2026-12-13 21:57:26', 25, 'Fitri Kurniawan', 'pendonor', 'login.berhasil', 'login', 25, 'Login: uji20@donor.test', NULL, '::1'),
(208, '2026-12-13 21:57:26', 26, 'Arif Permata', 'pendonor', 'login.berhasil', 'login', 26, 'Login: uji21@donor.test', NULL, '::1'),
(209, '2026-12-13 21:57:27', 27, 'Ratna Santoso', 'pendonor', 'login.berhasil', 'login', 27, 'Login: uji22@donor.test', NULL, '::1'),
(210, '2026-12-13 21:57:27', 28, 'Bima Rahmawati', 'pendonor', 'login.berhasil', 'login', 28, 'Login: uji23@donor.test', NULL, '::1'),
(211, '2026-12-13 21:57:28', 29, 'Citra Nugroho', 'pendonor', 'login.berhasil', 'login', 29, 'Login: uji24@donor.test', NULL, '::1'),
(212, '2026-12-13 21:57:29', 30, 'Eko Siregar', 'pendonor', 'login.berhasil', 'login', 30, 'Login: uji25@donor.test', NULL, '::1'),
(213, '2026-12-13 21:57:29', 31, 'Nur Harahap', 'pendonor', 'login.berhasil', 'login', 31, 'Login: uji26@donor.test', NULL, '::1'),
(214, '2026-12-13 21:57:29', 32, 'Galih Utami', 'pendonor', 'login.berhasil', 'login', 32, 'Login: uji27@donor.test', NULL, '::1'),
(215, '2026-12-13 21:57:30', 33, 'Hana Setiawan', 'pendonor', 'login.berhasil', 'login', 33, 'Login: uji28@donor.test', NULL, '::1'),
(216, '2026-12-13 21:57:31', 34, 'Irfan Wibowo', 'pendonor', 'login.berhasil', 'login', 34, 'Login: uji29@donor.test', NULL, '::1'),
(217, '2026-12-13 21:57:31', 35, 'Agus Hidayat', 'pendonor', 'login.berhasil', 'login', 35, 'Login: uji30@donor.test', NULL, '::1'),
(218, '2026-12-13 21:57:32', 36, 'Rina Kurniawan', 'pendonor', 'login.berhasil', 'login', 36, 'Login: uji31@donor.test', NULL, '::1'),
(219, '2026-12-13 21:57:32', 37, 'Dewi Permata', 'pendonor', 'login.berhasil', 'login', 37, 'Login: uji32@donor.test', NULL, '::1'),
(220, '2026-12-13 21:57:33', 38, 'Bayu Santoso', 'pendonor', 'login.berhasil', 'login', 38, 'Login: uji33@donor.test', NULL, '::1'),
(221, '2026-12-13 21:57:33', 39, 'Sari Rahmawati', 'pendonor', 'login.berhasil', 'login', 39, 'Login: uji34@donor.test', NULL, '::1'),
(222, '2026-12-13 21:57:34', 40, 'Rizky Nugroho', 'pendonor', 'login.berhasil', 'login', 40, 'Login: uji35@donor.test', NULL, '::1'),
(223, '2026-12-13 21:57:34', 41, 'Putri Siregar', 'pendonor', 'login.berhasil', 'login', 41, 'Login: uji36@donor.test', NULL, '::1'),
(224, '2026-12-13 21:57:35', 42, 'Andi Harahap', 'pendonor', 'login.berhasil', 'login', 42, 'Login: uji37@donor.test', NULL, '::1'),
(225, '2026-12-13 21:57:35', 43, 'Wulan Utami', 'pendonor', 'login.berhasil', 'login', 43, 'Login: uji38@donor.test', NULL, '::1'),
(226, '2026-12-13 21:57:36', 44, 'Fajar Setiawan', 'pendonor', 'login.berhasil', 'login', 44, 'Login: uji39@donor.test', NULL, '::1'),
(227, '2026-12-13 21:57:36', 45, 'Indah Wibowo', 'pendonor', 'login.berhasil', 'login', 45, 'Login: uji40@donor.test', NULL, '::1'),
(228, '2026-12-13 21:57:37', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '::1'),
(229, '2026-12-13 21:57:37', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 44, 'Pendonor baru 3374********4679 ditambahkan', NULL, '::1'),
(230, '2026-12-13 21:57:37', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 45, 'Pendonor baru 3374********2598 ditambahkan', NULL, '::1'),
(231, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 46, 'Pendonor baru 3374********0517 ditambahkan', NULL, '::1'),
(232, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 47, 'Pendonor baru 3374********8436 ditambahkan', NULL, '::1'),
(233, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 48, 'Pendonor baru 3374********6355 ditambahkan', NULL, '::1'),
(234, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 49, 'Pendonor baru 3374********4274 ditambahkan', NULL, '::1'),
(235, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 50, 'Pendonor baru 3374********2193 ditambahkan', NULL, '::1'),
(236, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 51, 'Pendonor baru 3374********0112 ditambahkan', NULL, '::1'),
(237, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 52, 'Pendonor baru 3374********8031 ditambahkan', NULL, '::1'),
(238, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 53, 'Pendonor baru 3374********5950 ditambahkan', NULL, '::1'),
(239, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 54, 'Pendonor baru 3374********3869 ditambahkan', NULL, '::1'),
(240, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 55, 'Pendonor baru 3374********1788 ditambahkan', NULL, '::1'),
(241, '2026-12-13 21:57:38', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 56, 'Pendonor baru 3374********9707 ditambahkan', NULL, '::1'),
(242, '2026-12-13 21:57:39', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 57, 'Pendonor baru 3374********7626 ditambahkan', NULL, '::1'),
(243, '2026-12-13 21:57:39', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 58, 'Pendonor baru 3374********5545 ditambahkan', NULL, '::1'),
(244, '2026-12-13 21:57:39', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '::1'),
(245, '2026-12-13 21:57:39', 2, 'Petugas Registrasi', 'registrasi', 'checkin.nik_tidak_cocok', 'riwayat', 6, 'NIK tidak cocok saat check-in kunjungan #6', NULL, '::1'),
(246, '2026-12-13 21:57:45', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '::1'),
(247, '2026-12-13 21:57:45', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 6, 'Pemeriksaan kunjungan #6: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(248, '2026-12-13 21:57:45', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 7, 'Pemeriksaan kunjungan #7: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(249, '2026-12-13 21:57:45', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 8, 'Pemeriksaan kunjungan #8: keputusan tidak_memenuhi_syarat', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(250, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 9, 'Pemeriksaan kunjungan #9: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(251, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 11, 'Pemeriksaan kunjungan #11: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(252, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 12, 'Pemeriksaan kunjungan #12: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(253, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 13, 'Pemeriksaan kunjungan #13: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(254, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 14, 'Pemeriksaan kunjungan #14: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(255, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 15, 'Pemeriksaan kunjungan #15: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(256, '2026-12-13 21:57:46', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 16, 'Pemeriksaan kunjungan #16: keputusan tidak_memenuhi_syarat', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(257, '2026-12-13 21:57:47', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 18, 'Pemeriksaan kunjungan #18: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(258, '2026-12-13 21:57:47', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 19, 'Pemeriksaan kunjungan #19: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(259, '2026-12-13 21:57:47', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 20, 'Pemeriksaan kunjungan #20: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(260, '2026-12-13 21:57:47', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 21, 'Pemeriksaan kunjungan #21: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(261, '2026-12-13 21:57:47', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 22, 'Pemeriksaan kunjungan #22: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(262, '2026-12-13 21:57:47', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 23, 'Pemeriksaan kunjungan #23: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(263, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 25, 'Pemeriksaan kunjungan #25: keputusan tidak_memenuhi_syarat', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(264, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 26, 'Pemeriksaan kunjungan #26: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(265, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 27, 'Pemeriksaan kunjungan #27: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(266, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 28, 'Pemeriksaan kunjungan #28: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(267, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 29, 'Pemeriksaan kunjungan #29: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(268, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 30, 'Pemeriksaan kunjungan #30: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(269, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 32, 'Pemeriksaan kunjungan #32: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(270, '2026-12-13 21:57:48', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 33, 'Pemeriksaan kunjungan #33: keputusan tidak_memenuhi_syarat', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(271, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 34, 'Pemeriksaan kunjungan #34: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(272, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 36, 'Pemeriksaan kunjungan #36: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(273, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 37, 'Pemeriksaan kunjungan #37: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(274, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 39, 'Pemeriksaan kunjungan #39: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(275, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 40, 'Pemeriksaan kunjungan #40: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(276, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 46, 'Pemeriksaan kunjungan #46: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(277, '2026-12-13 21:57:49', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 47, 'Pemeriksaan kunjungan #47: keputusan tidak_memenuhi_syarat', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(278, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 48, 'Pemeriksaan kunjungan #48: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(279, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 49, 'Pemeriksaan kunjungan #49: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(280, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 50, 'Pemeriksaan kunjungan #50: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(281, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 51, 'Pemeriksaan kunjungan #51: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(282, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 52, 'Pemeriksaan kunjungan #52: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(283, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 53, 'Pemeriksaan kunjungan #53: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"golongan_darah\":\"diubah\",\"rhesus\":\"diubah\"}', '::1'),
(284, '2026-12-13 21:57:50', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 54, 'Pemeriksaan kunjungan #54: keputusan ditunda', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(285, '2026-12-13 21:57:51', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 55, 'Pemeriksaan kunjungan #55: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(286, '2026-12-13 21:57:51', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 56, 'Pemeriksaan kunjungan #56: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\"}', '::1'),
(287, '2026-12-13 21:57:51', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(288, '2026-12-13 21:58:02', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(289, '2026-12-13 21:58:41', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(290, '2026-12-22 19:26:37', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(291, '2026-12-26 17:08:22', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(292, '2026-12-26 17:08:34', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '::1'),
(293, '2026-12-26 17:08:45', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '::1'),
(294, '2026-12-26 17:08:51', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(295, '2026-12-26 17:09:05', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '::1'),
(296, '2026-12-26 17:10:44', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(297, '2026-12-26 17:14:43', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: donor@donor.test', NULL, '::1'),
(298, '2026-12-26 17:14:55', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: donor@donor.test', NULL, '::1'),
(299, '2026-12-26 17:15:10', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: donor@donor.test', NULL, '::1'),
(300, '2026-12-27 15:42:35', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: donor@donor.test', NULL, '::1'),
(301, '2026-12-27 15:43:03', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: donor@donor.test', NULL, '::1'),
(302, '2026-12-27 15:43:07', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: donor@donor.test', NULL, '::1'),
(303, '2026-12-27 15:43:16', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '::1'),
(304, '2026-12-27 15:44:49', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: budiono@gmail.com', NULL, '::1');
INSERT INTO `log_aktivitas` (`id`, `dibuat`, `user_id`, `nama_pengguna`, `role`, `aksi`, `objek_tipe`, `objek_id`, `ringkasan`, `perubahan`, `ip`) VALUES
(305, '2026-12-27 15:47:50', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '::1'),
(306, '2026-12-27 18:32:41', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '103.191.129.66'),
(307, '2026-12-27 18:35:20', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '103.191.129.66'),
(308, '2026-12-27 18:35:36', 1, 'Admin', 'admin', 'pengumuman.hapus', 'pengumuman', 3, 'Pengumuman dihapus: pahmi lapar', NULL, '103.191.129.66'),
(309, '2026-12-27 19:06:10', 47, 'pahmi', 'pendonor', 'akun.daftar', 'users', 47, 'Pendaftaran akun pendonor pahmi@gmail.com', NULL, '103.191.129.66'),
(310, '2026-12-27 19:25:42', 47, 'pahmi', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 59, 'Profil pendonor dilengkapi (1234********4567)', NULL, '103.191.129.66'),
(311, '2026-12-27 19:46:24', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '103.191.129.66'),
(312, '2026-12-27 19:50:50', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '103.191.129.66'),
(313, '2026-12-27 19:53:10', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '103.191.129.66'),
(314, '2026-12-27 21:13:57', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: budiono@gmail.com', NULL, '103.191.129.66'),
(315, '2026-12-27 21:14:49', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '103.191.129.66'),
(316, '2026-12-27 21:34:58', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '103.191.129.66'),
(317, '2026-12-27 21:36:40', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '103.191.129.66'),
(318, '2026-12-27 21:41:07', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '103.191.129.66'),
(319, '2026-12-27 21:41:31', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 10, 'Jadwal #10 dibuat untuk kegiatan #1', '{\"kegiatan_id\":{\"dari\":null,\"ke\":1},\"lokasi_id\":{\"dari\":null,\"ke\":1},\"tanggal\":{\"dari\":null,\"ke\":\"2027-02-06\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":35}}', '103.191.129.66'),
(320, '2026-12-27 21:41:31', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 11, 'Jadwal #11 dibuat untuk kegiatan #2', '{\"kegiatan_id\":{\"dari\":null,\"ke\":2},\"lokasi_id\":{\"dari\":null,\"ke\":2},\"tanggal\":{\"dari\":null,\"ke\":\"2027-01-12\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"09:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"13:00\"},\"kuota\":{\"dari\":null,\"ke\":25}}', '103.191.129.66'),
(321, '2026-12-27 21:41:32', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 12, 'Jadwal #12 dibuat untuk kegiatan #5', '{\"kegiatan_id\":{\"dari\":null,\"ke\":5},\"lokasi_id\":{\"dari\":null,\"ke\":10},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-30\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"09:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"15:00\"},\"kuota\":{\"dari\":null,\"ke\":50}}', '103.191.129.66'),
(322, '2026-12-27 21:41:32', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 13, 'Jadwal #13 dibuat untuk kegiatan #3', '{\"kegiatan_id\":{\"dari\":null,\"ke\":3},\"lokasi_id\":{\"dari\":null,\"ke\":3},\"tanggal\":{\"dari\":null,\"ke\":\"2027-01-16\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"12:00\"},\"kuota\":{\"dari\":null,\"ke\":30}}', '103.191.129.66'),
(323, '2026-12-27 21:41:32', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 14, 'Jadwal #14 dibuat untuk kegiatan #5', '{\"kegiatan_id\":{\"dari\":null,\"ke\":5},\"lokasi_id\":{\"dari\":null,\"ke\":8},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-29\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":60}}', '103.191.129.66'),
(324, '2026-12-27 21:41:32', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 15, 'Jadwal #15 dibuat untuk kegiatan #1', '{\"kegiatan_id\":{\"dari\":null,\"ke\":1},\"lokasi_id\":{\"dari\":null,\"ke\":1},\"tanggal\":{\"dari\":null,\"ke\":\"2027-01-16\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":40}}', '103.191.129.66'),
(325, '2026-12-27 21:41:32', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 16, 'Jadwal #16 dibuat untuk kegiatan #2', '{\"kegiatan_id\":{\"dari\":null,\"ke\":2},\"lokasi_id\":{\"dari\":null,\"ke\":2},\"tanggal\":{\"dari\":null,\"ke\":\"2027-02-10\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"09:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"13:00\"},\"kuota\":{\"dari\":null,\"ke\":20}}', '103.191.129.66'),
(326, '2026-12-27 21:41:32', 1, 'Admin', 'admin', 'jadwal.tambah', 'jadwal', 17, 'Jadwal #17 dibuat untuk kegiatan #5', '{\"kegiatan_id\":{\"dari\":null,\"ke\":5},\"lokasi_id\":{\"dari\":null,\"ke\":11},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-31\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":45}}', '103.191.129.66'),
(327, '2026-12-27 21:42:26', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '103.191.129.66'),
(328, '2026-12-28 00:43:56', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '182.8.33.112'),
(329, '2026-12-28 00:44:50', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '182.8.33.112'),
(330, '2026-12-28 00:47:00', 2, 'Petugas Registrasi', 'registrasi', 'lokasi.tambah', 'lokasi', 12, 'Lokasi kampus ubp karawang ditambahkan', NULL, '182.8.33.112'),
(331, '2026-12-28 00:48:56', 2, 'Petugas Registrasi', 'registrasi', 'jadwal.tambah', 'jadwal', 18, 'Jadwal #18 dibuat untuk kegiatan #2', '{\"kegiatan_id\":{\"dari\":null,\"ke\":2},\"lokasi_id\":{\"dari\":null,\"ke\":12},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-28\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"00:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":30}}', '182.8.33.112'),
(332, '2026-12-28 00:49:39', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '182.8.33.112'),
(333, '2026-12-28 00:50:37', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '182.8.33.112'),
(334, '2026-12-28 00:51:07', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '182.8.33.112'),
(335, '2026-12-28 00:52:18', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: budi@donor.test', NULL, '182.8.33.112'),
(336, '2026-12-28 00:52:25', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '182.8.33.112'),
(337, '2026-12-28 00:54:09', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '182.8.33.112'),
(338, '2026-12-28 00:56:05', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: budi@donor.test', NULL, '182.8.33.112'),
(339, '2026-12-28 00:56:14', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '182.8.33.112'),
(340, '2026-12-28 01:04:14', 4, 'Budi Santoso', 'pendonor', 'login.berhasil', 'login', 4, 'Login: budi@donor.test', NULL, '182.8.33.112'),
(341, '2026-12-28 01:05:06', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '182.8.33.112'),
(342, '2026-12-28 01:07:29', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '182.8.33.112'),
(343, '2026-12-28 01:09:15', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '182.8.33.112'),
(344, '2026-12-28 01:55:26', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '182.8.33.112'),
(345, '2026-12-28 02:06:08', NULL, 'Tamu', NULL, 'login.gagal', 'login', NULL, 'Login gagal: pemeriksa@donor.test', NULL, '182.8.33.112'),
(346, '2026-12-28 02:06:27', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '182.8.33.112'),
(347, '2026-12-28 02:16:57', 48, 'aditya najibul firdaus', 'pendonor', 'akun.daftar', 'users', 48, 'Pendaftaran akun pendonor aditya@gmail.com', NULL, '182.8.33.112'),
(348, '2026-12-28 02:18:33', 48, 'aditya najibul firdaus', 'pendonor', 'pendonor.profil_lengkap', 'pendonor', 60, 'Profil pendonor dilengkapi (3212********8982)', NULL, '182.8.33.112'),
(349, '2026-12-28 02:21:39', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '182.8.33.112'),
(350, '2026-12-28 02:23:52', 48, 'aditya najibul firdaus', 'pendonor', 'login.berhasil', 'login', 48, 'Login: aditya@gmail.com', NULL, '182.8.33.112'),
(351, '2026-12-28 02:24:08', 2, 'Petugas Registrasi', 'registrasi', 'login.berhasil', 'login', 2, 'Login: reg@donor.test', NULL, '182.8.33.112'),
(352, '2026-12-28 02:25:24', 2, 'Petugas Registrasi', 'registrasi', 'jadwal.tambah', 'jadwal', 19, 'Jadwal #19 dibuat untuk kegiatan #2', '{\"kegiatan_id\":{\"dari\":null,\"ke\":2},\"lokasi_id\":{\"dari\":null,\"ke\":11},\"tanggal\":{\"dari\":null,\"ke\":\"2026-12-31\"},\"jam_mulai\":{\"dari\":null,\"ke\":\"08:00\"},\"jam_selesai\":{\"dari\":null,\"ke\":\"14:00\"},\"kuota\":{\"dari\":null,\"ke\":30}}', '182.8.33.112'),
(353, '2026-12-28 02:26:24', 2, 'Petugas Registrasi', 'registrasi', 'jadwal.hapus', 'jadwal', 10, 'Jadwal #10 (2027-02-06) dihapus dari kegiatan #1', NULL, '182.8.33.112'),
(354, '2026-12-28 02:27:22', 2, 'Petugas Registrasi', 'registrasi', 'lokasi.tambah', 'lokasi', 13, 'Lokasi puri ditambahkan', NULL, '182.8.33.112'),
(355, '2026-12-28 02:27:45', 2, 'Petugas Registrasi', 'registrasi', 'lokasi.ubah', 'lokasi', 13, 'Lokasi #13 diubah', '{\"alamat\":\"diubah\"}', '182.8.33.112'),
(356, '2026-12-28 02:29:39', 2, 'Petugas Registrasi', 'registrasi', 'pendonor.tambah', 'pendonor', 61, 'Pendonor baru 1122********7788 ditambahkan', NULL, '182.8.33.112'),
(357, '2026-12-28 02:31:08', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'login.berhasil', 'login', 3, 'Login: periksa@donor.test', NULL, '182.8.33.112'),
(358, '2026-12-28 02:35:31', 3, 'Petugas Pemeriksaan', 'pemeriksaan', 'pemeriksaan.simpan', 'riwayat', 62, 'Pemeriksaan kunjungan #62: keputusan layak', '{\"tekanan_darah\":\"diubah\",\"hemoglobin\":\"diubah\",\"berat_badan\":\"diubah\",\"suhu\":\"diubah\",\"nadi\":\"diubah\",\"rhesus\":\"diubah\"}', '182.8.33.112'),
(359, '2026-12-28 02:36:58', 48, 'aditya najibul firdaus', 'pendonor', 'login.berhasil', 'login', 48, 'Login: aditya@gmail.com', NULL, '182.8.33.112'),
(360, '2026-12-28 02:38:56', 1, 'Admin', 'admin', 'login.berhasil', 'login', 1, 'Login: admin@donor.test', NULL, '182.8.33.112');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_donor`
--

CREATE TABLE `lokasi_donor` (
  `id` int(11) NOT NULL,
  `nama_lokasi` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kabupaten_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi_donor`
--

INSERT INTO `lokasi_donor` (`id`, `nama_lokasi`, `alamat`, `kabupaten_id`) VALUES
(1, 'UTD PMI Kota Malang', 'Jl. Merdeka 1', 1),
(2, 'Kampus Donor Day', 'Aula Kampus', 2),
(3, 'UTD PMI Depok', 'Jl. Margonda Raya 10', 5),
(4, 'UTD PMI Kota Semarang', 'Jl. Mgr. Sugiyopranoto 31', 31),
(5, 'UTD PMI Kota Yogyakarta', 'Jl. Tegal Gendu 25', 35),
(6, 'UTD PMI Kota Medan', 'Jl. Perintis Kemerdekaan 37', 9),
(7, 'UTD PMI Kota Makassar', 'Jl. Kandea 16', 48),
(8, 'UTD PMI Kota Bandung', 'Jl. Aceh 79', 4),
(9, 'UTD PMI Kota Denpasar', 'Jl. Imam Bonjol', 40),
(10, 'Aula Balai Kota Bekasi', 'Jl. Ahmad Yani 1', 27),
(11, 'UTD PMI Jakarta Pusat', 'Jl. Kramat Raya 47', 23),
(12, 'kampus ubp karawang', 'jalan telukjambe timur', 249),
(13, 'puri', 'telukjambe timurr', 249);

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id` int(11) NOT NULL,
  `riwayat_id` int(11) NOT NULL,
  `tekanan_darah` varchar(10) DEFAULT NULL,
  `hemoglobin` decimal(4,1) DEFAULT NULL,
  `berat_badan` decimal(5,1) DEFAULT NULL,
  `suhu` decimal(3,1) DEFAULT NULL,
  `nadi` int(11) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `petugas_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemeriksaan`
--

INSERT INTO `pemeriksaan` (`id`, `riwayat_id`, `tekanan_darah`, `hemoglobin`, `berat_badan`, `suhu`, `nadi`, `catatan`, `petugas_id`) VALUES
(1, 1, '120/80', 14.5, 60.0, 36.5, 76, NULL, 3),
(2, 5, '120/80', 1.5, 45.0, 35.0, 112, 'affffd', 3),
(3, 6, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(4, 7, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(5, 8, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(6, 9, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(7, 11, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(8, 12, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(9, 13, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(10, 14, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(11, 15, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(12, 16, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(13, 18, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(14, 19, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(15, 20, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(16, 21, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(17, 22, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(18, 23, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(19, 25, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(20, 26, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(21, 27, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(22, 28, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(23, 29, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(24, 30, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(25, 32, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(26, 33, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(27, 34, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(28, 36, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(29, 37, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(30, 39, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(31, 40, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(32, 46, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(33, 47, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(34, 48, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(35, 49, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(36, 50, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(37, 51, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(38, 52, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(39, 53, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(40, 54, '120/80', 11.8, 62.0, 36.6, 78, NULL, 3),
(41, 55, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(42, 56, '120/80', 13.5, 62.0, 36.6, 78, NULL, 3),
(43, 62, '120/80', 13.4, 54.0, 36.0, 70, NULL, 3);

-- --------------------------------------------------------

--
-- Table structure for table `pendonor`
--

CREATE TABLE `pendonor` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `golongan_darah` enum('A','B','AB','O') DEFAULT NULL,
  `rhesus` enum('+','-') DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kabupaten_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendonor`
--

INSERT INTO `pendonor` (`id`, `user_id`, `nama`, `nik`, `jk`, `tgl_lahir`, `golongan_darah`, `rhesus`, `telepon`, `alamat`, `kabupaten_id`) VALUES
(1, 4, 'Budi Santoso', '3507010101000001', 'L', '2000-01-01', 'O', '+', '08123456789', 'Malang', 1),
(2, NULL, 'Siti Aminah', '3507010101000002', 'P', '1998-05-12', 'A', '+', '08129876543', 'Surabaya', 2),
(3, 5, 'fokus', '1111111111111111', 'L', '2008-02-12', 'AB', '+', '08827676567', 'dsdfafds', 4),
(4, 6, 'Rina Wijaya', '3374190000007919', 'P', '1981-06-12', 'B', '+', '081200104729', 'Jl. Uji Coba No. 1', 1),
(5, 7, 'Dewi Lestari', '3374190000015838', 'P', '1994-11-23', 'O', '+', '081200209458', 'Jl. Uji Coba No. 2', 36),
(6, 8, 'Bayu Pratama', '3374190000023757', 'L', '1969-04-06', 'B', '+', '081200314187', 'Jl. Uji Coba No. 3', 48),
(7, 9, 'Sari Hidayat', '3374190000031676', 'P', '1982-09-17', 'O', '-', '081200418916', 'Jl. Uji Coba No. 4', 27),
(8, 10, 'Rizky Kurniawan', '3374190000039595', 'L', '1995-02-28', 'A', '-', '081200523645', 'Jl. Uji Coba No. 5', 35),
(9, 11, 'Putri Permata', '3374190000047514', 'P', '1970-07-11', 'O', '+', '081200628374', 'Jl. Uji Coba No. 6', 2),
(10, 12, 'Andi Santoso', '3374190000055433', 'L', '1983-12-22', 'O', '+', '081200733103', 'Jl. Uji Coba No. 7', 32),
(11, 13, 'Wulan Rahmawati', '3374190000063352', 'P', '1996-05-05', 'O', '+', '081200837832', 'Jl. Uji Coba No. 8', 4),
(12, 14, 'Fajar Nugroho', '3374190000071271', 'L', '1971-10-16', 'AB', '+', '081200942561', 'Jl. Uji Coba No. 9', 23),
(13, 15, 'Indah Siregar', '3374190000079190', 'P', '1984-03-27', 'A', '+', '081201047290', 'Jl. Uji Coba No. 10', 9),
(14, 16, 'Yoga Harahap', '3374190000087109', 'L', '1997-08-10', 'B', '+', '081201152019', 'Jl. Uji Coba No. 11', 40),
(15, 17, 'Lestari Utami', '3374190000095028', 'P', '1972-01-21', 'O', '+', '081201256748', 'Jl. Uji Coba No. 12', 31),
(16, 18, 'Hendra Setiawan', '3374190000102947', 'L', '1985-06-04', 'B', '+', '081201361477', 'Jl. Uji Coba No. 13', 1),
(17, 19, 'Maya Wibowo', '3374190000110866', 'P', '1998-11-15', 'O', '-', '081201466206', 'Jl. Uji Coba No. 14', 36),
(18, 20, 'Joko Saputra', '3374190000118785', 'L', '1973-04-26', 'A', '-', '081201570935', 'Jl. Uji Coba No. 15', 48),
(19, 21, 'Nadia Wijaya', '3374190000126704', 'P', '1986-09-09', 'O', '+', '081201675664', 'Jl. Uji Coba No. 16', 27),
(20, 22, 'Teguh Lestari', '3374190000134623', 'L', '1999-02-20', 'O', '+', '081201780393', 'Jl. Uji Coba No. 17', 35),
(21, 23, 'Ayu Pratama', '3374190000142542', 'P', '1974-07-03', 'O', '+', '081201885122', 'Jl. Uji Coba No. 18', 2),
(22, 24, 'Dimas Hidayat', '3374190000150461', 'L', '1987-12-14', 'AB', '+', '081201989851', 'Jl. Uji Coba No. 19', 32),
(23, 25, 'Fitri Kurniawan', '3374190000158380', 'P', '2000-05-25', 'A', '+', '081202094580', 'Jl. Uji Coba No. 20', 4),
(24, 26, 'Arif Permata', '3374190000166299', 'L', '1975-10-08', 'B', '+', '081202199309', 'Jl. Uji Coba No. 21', 23),
(25, 27, 'Ratna Santoso', '3374190000174218', 'P', '1988-03-19', 'O', '+', '081202304038', 'Jl. Uji Coba No. 22', 9),
(26, 28, 'Bima Rahmawati', '3374190000182137', 'L', '2001-08-02', 'B', '+', '081202408767', 'Jl. Uji Coba No. 23', 40),
(27, 29, 'Citra Nugroho', '3374190000190056', 'P', '1976-01-13', 'O', '-', '081202513496', 'Jl. Uji Coba No. 24', 31),
(28, 30, 'Eko Siregar', '3374190000197975', 'L', '1989-06-24', 'A', '-', '081202618225', 'Jl. Uji Coba No. 25', 1),
(29, 31, 'Nur Harahap', '3374190000205894', 'P', '2002-11-07', 'O', '+', '081202722954', 'Jl. Uji Coba No. 26', 36),
(30, 32, 'Galih Utami', '3374190000213813', 'L', '1977-04-18', 'O', '+', '081202827683', 'Jl. Uji Coba No. 27', 48),
(31, 33, 'Hana Setiawan', '3374190000221732', 'P', '1990-09-01', 'O', '+', '081202932412', 'Jl. Uji Coba No. 28', 27),
(32, 34, 'Irfan Wibowo', '3374190000229651', 'L', '2003-02-12', 'AB', '+', '081203037141', 'Jl. Uji Coba No. 29', 35),
(33, 35, 'Agus Hidayat', '3374190000237570', 'L', '1978-07-23', 'A', '+', '081203141870', 'Jl. Uji Coba No. 30', 2),
(34, 36, 'Rina Kurniawan', '3374190000245489', 'P', '1991-12-06', 'B', '+', '081203246599', 'Jl. Uji Coba No. 31', 32),
(35, 37, 'Dewi Permata', '3374190000253408', 'P', '2004-05-17', 'O', '+', '081203351328', 'Jl. Uji Coba No. 32', 4),
(36, 38, 'Bayu Santoso', '3374190000261327', 'L', '1979-10-28', 'B', '+', '081203456057', 'Jl. Uji Coba No. 33', 23),
(37, 39, 'Sari Rahmawati', '3374190000269246', 'P', '1992-03-11', 'O', '-', '081203560786', 'Jl. Uji Coba No. 34', 9),
(38, 40, 'Rizky Nugroho', '3374190000277165', 'L', '2005-08-22', 'A', '-', '081203665515', 'Jl. Uji Coba No. 35', 40),
(39, 41, 'Putri Siregar', '3374190000285084', 'P', '1980-01-05', 'O', '+', '081203770244', 'Jl. Uji Coba No. 36', 31),
(40, 42, 'Andi Harahap', '3374190000293003', 'L', '1993-06-16', NULL, NULL, '081203874973', 'Jl. Uji Coba No. 37', 1),
(41, 43, 'Wulan Utami', '3374190000300922', 'P', '1968-11-27', NULL, NULL, '081203979702', 'Jl. Uji Coba No. 38', 36),
(42, 44, 'Fajar Setiawan', '3374190000308841', 'L', '1981-04-10', 'AB', '+', '081204084431', 'Jl. Uji Coba No. 39', 48),
(43, 45, 'Indah Wibowo', '3374190000316760', 'P', '1994-09-21', 'A', '+', '081204189160', 'Jl. Uji Coba No. 40', 27),
(44, NULL, 'Yoga Saputra', '3374190000324679', 'L', '1969-02-04', 'B', '+', '081204293889', 'Jl. Uji Coba No. 41', 35),
(45, NULL, 'Lestari Wijaya', '3374190000332598', 'P', '1982-07-15', 'O', '+', '081204398618', 'Jl. Uji Coba No. 42', 2),
(46, NULL, 'Hendra Lestari', '3374190000340517', 'L', '1995-12-26', 'B', '+', '081204503347', 'Jl. Uji Coba No. 43', 32),
(47, NULL, 'Maya Pratama', '3374190000348436', 'P', '1970-05-09', 'O', '-', '081204608076', 'Jl. Uji Coba No. 44', 4),
(48, NULL, 'Joko Hidayat', '3374190000356355', 'L', '1983-10-20', 'A', '-', '081204712805', 'Jl. Uji Coba No. 45', 23),
(49, NULL, 'Nadia Kurniawan', '3374190000364274', 'P', '1996-03-03', 'O', '+', '081204817534', 'Jl. Uji Coba No. 46', 9),
(50, NULL, 'Teguh Permata', '3374190000372193', 'L', '1971-08-14', 'O', '+', '081204922263', 'Jl. Uji Coba No. 47', 40),
(51, NULL, 'Ayu Santoso', '3374190000380112', 'P', '1984-01-25', 'O', '+', '081205026992', 'Jl. Uji Coba No. 48', 31),
(52, NULL, 'Dimas Rahmawati', '3374190000388031', 'L', '1997-06-08', 'AB', '+', '081205131721', 'Jl. Uji Coba No. 49', 1),
(53, NULL, 'Fitri Nugroho', '3374190000395950', 'P', '1972-11-19', 'A', '+', '081205236450', 'Jl. Uji Coba No. 50', 36),
(54, NULL, 'Arif Siregar', '3374190000403869', 'L', '1985-04-02', 'B', '+', '081205341179', 'Jl. Uji Coba No. 51', 48),
(55, NULL, 'Ratna Harahap', '3374190000411788', 'P', '1998-09-13', 'O', '+', '081205445908', 'Jl. Uji Coba No. 52', 27),
(56, NULL, 'Bima Utami', '3374190000419707', 'L', '1973-02-24', 'B', '+', '081205550637', 'Jl. Uji Coba No. 53', 35),
(57, NULL, 'Citra Setiawan', '3374190000427626', 'P', '1986-07-07', 'O', '-', '081205655366', 'Jl. Uji Coba No. 54', 2),
(58, NULL, 'Eko Wibowo', '3374190000435545', 'L', '1999-12-18', 'A', '-', '081205760095', 'Jl. Uji Coba No. 55', 32),
(59, 47, 'pahmi', '1234567891234567', 'L', '2004-07-07', 'AB', '-', '342244', 'karawang', 249),
(60, 48, 'aditya najibul firdaus', '3212512345678982', 'L', '2005-02-16', 'O', '-', '088290403574', 'karawang', 249),
(61, NULL, 'reza auditore', '1122334455667788', 'L', '2002-05-27', NULL, NULL, '0838373625563', 'krw', 236);

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(255) NOT NULL,
  `diubah_oleh` int(11) DEFAULT NULL,
  `diubah_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`kunci`, `nilai`, `diubah_oleh`, `diubah_pada`) VALUES
('awalan_antrean', '', NULL, NULL),
('batas_batal_jam', '0', NULL, NULL),
('digit_antrean', '3', NULL, NULL),
('jeda_hari', '60', NULL, NULL),
('login_kunci_menit', '15', NULL, NULL),
('login_maks_gagal', '5', NULL, NULL),
('sesi_idle_menit', '30', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `dibuat` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `dibuat`) VALUES
(1, 'Donor Darah Rutin Dibuka', 'Jadwal donor terbaru sudah tersedia. Pilih lokasi terdekat lewat menu Ingin Donor setelah profil Anda lengkap.', '2026-12-11 03:23:21'),
(2, 'Tips Sebelum Donor', 'Tidur cukup, sarapan, dan minum air putih. Bawa KTP untuk check-in.', '2026-12-11 03:23:21');

-- --------------------------------------------------------

--
-- Table structure for table `penugasan_petugas`
--

CREATE TABLE `penugasan_petugas` (
  `id` int(11) NOT NULL,
  `kegiatan_id` int(11) NOT NULL,
  `jadwal_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `tanggung_jawab` enum('koordinator','registrasi','pemeriksaan','operasional') NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `asal` enum('manual','migrasi') NOT NULL DEFAULT 'manual',
  `ditugaskan_oleh` int(11) DEFAULT NULL,
  `ditugaskan_pada` datetime NOT NULL,
  `dicabut_oleh` int(11) DEFAULT NULL,
  `dicabut_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penugasan_petugas`
--

INSERT INTO `penugasan_petugas` (`id`, `kegiatan_id`, `jadwal_id`, `user_id`, `tanggung_jawab`, `catatan`, `asal`, `ditugaskan_oleh`, `ditugaskan_pada`, `dicabut_oleh`, `dicabut_pada`) VALUES
(1, 1, NULL, 2, 'registrasi', 'Data contoh', 'manual', 1, '2026-12-11 03:23:21', NULL, NULL),
(2, 2, NULL, 2, 'registrasi', 'Data contoh', 'manual', 1, '2026-12-11 03:23:21', NULL, NULL),
(3, 3, NULL, 2, 'registrasi', 'Data contoh', 'manual', 1, '2026-12-11 03:23:21', NULL, NULL),
(4, 1, NULL, 3, 'pemeriksaan', 'Data contoh', 'manual', 1, '2026-12-11 03:23:21', NULL, NULL),
(5, 2, NULL, 3, 'pemeriksaan', 'Data contoh', 'manual', 1, '2026-12-11 03:23:21', NULL, NULL),
(6, 3, NULL, 3, 'pemeriksaan', 'Data contoh', 'manual', 1, '2026-12-11 03:23:21', NULL, NULL),
(7, 5, NULL, 2, 'registrasi', 'Penugasan uji', 'manual', 1, '2026-12-13 21:57:00', NULL, NULL),
(8, 5, NULL, 3, 'pemeriksaan', 'Penugasan uji', 'manual', 1, '2026-12-13 21:57:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `provinsi`
--

CREATE TABLE `provinsi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `provinsi`
--

INSERT INTO `provinsi` (`id`, `nama`) VALUES
(4, 'Aceh'),
(13, 'Bali'),
(10, 'Banten'),
(22, 'Bengkulu'),
(12, 'DI Yogyakarta'),
(3, 'DKI Jakarta'),
(30, 'Gorontalo'),
(21, 'Jambi'),
(2, 'Jawa Barat'),
(11, 'Jawa Tengah'),
(1, 'Jawa Timur'),
(15, 'Kalimantan Barat'),
(16, 'Kalimantan Selatan'),
(26, 'Kalimantan Tengah'),
(17, 'Kalimantan Timur'),
(27, 'Kalimantan Utara'),
(23, 'Kepulauan Bangka Belitung'),
(24, 'Kepulauan Riau'),
(9, 'Lampung'),
(32, 'Maluku'),
(33, 'Maluku Utara'),
(14, 'Nusa Tenggara Barat'),
(25, 'Nusa Tenggara Timur'),
(20, 'Papua'),
(34, 'Papua Barat'),
(38, 'Papua Barat Daya'),
(37, 'Papua Pegunungan'),
(35, 'Papua Selatan'),
(36, 'Papua Tengah'),
(7, 'Riau'),
(31, 'Sulawesi Barat'),
(19, 'Sulawesi Selatan'),
(28, 'Sulawesi Tengah'),
(29, 'Sulawesi Tenggara'),
(18, 'Sulawesi Utara'),
(6, 'Sumatera Barat'),
(8, 'Sumatera Selatan'),
(5, 'Sumatera Utara');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_donor`
--

CREATE TABLE `riwayat_donor` (
  `id` int(11) NOT NULL,
  `pendonor_id` int(11) NOT NULL,
  `lokasi_id` int(11) NOT NULL,
  `jadwal_id` int(11) DEFAULT NULL,
  `tanggal_donor` date NOT NULL,
  `status` enum('terdaftar','hadir','layak','berhasil','batal','ditunda','tidak_memenuhi_syarat') NOT NULL DEFAULT 'terdaftar',
  `catatan` text DEFAULT NULL,
  `tidak_valid_pada` datetime DEFAULT NULL,
  `tidak_valid_oleh` int(11) DEFAULT NULL,
  `tidak_valid_alasan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_donor`
--

INSERT INTO `riwayat_donor` (`id`, `pendonor_id`, `lokasi_id`, `jadwal_id`, `tanggal_donor`, `status`, `catatan`, `tidak_valid_pada`, `tidak_valid_oleh`, `tidak_valid_alasan`) VALUES
(1, 1, 1, NULL, '2026-09-12', 'berhasil', NULL, NULL, NULL, NULL),
(2, 2, 2, NULL, '2026-11-21', 'ditunda', 'Hb rendah, istirahat cukup lalu cek ulang', NULL, NULL, NULL),
(3, 2, 1, 1, '2026-12-11', 'terdaftar', NULL, NULL, NULL, NULL),
(4, 1, 1, 1, '2026-12-11', 'terdaftar', NULL, NULL, NULL, NULL),
(5, 3, 1, 1, '2026-12-11', 'berhasil', 'fefsesfe', NULL, NULL, NULL),
(6, 4, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(7, 5, 4, 7, '2026-12-13', 'ditunda', 'Hemoglobin 11,8 g/dL, di bawah batas', NULL, NULL, NULL),
(8, 6, 4, 7, '2026-12-13', 'tidak_memenuhi_syarat', 'Riwayat hepatitis B', NULL, NULL, NULL),
(9, 7, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(10, 8, 4, 7, '2026-12-13', 'terdaftar', NULL, NULL, NULL, NULL),
(11, 9, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(12, 10, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(13, 11, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(14, 12, 4, 7, '2026-12-13', 'ditunda', 'Tekanan darah 150/95, diminta kembali 2 minggu lagi', NULL, NULL, NULL),
(15, 13, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(16, 14, 4, 7, '2026-12-13', 'tidak_memenuhi_syarat', 'Usia di luar ketentuan', NULL, NULL, NULL),
(17, 15, 4, 7, '2026-12-13', 'terdaftar', NULL, NULL, NULL, NULL),
(18, 16, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(19, 17, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(20, 18, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(21, 19, 4, 7, '2026-12-13', 'ditunda', 'Baru sembuh flu 3 hari lalu', NULL, NULL, NULL),
(22, 20, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(23, 21, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(24, 22, 4, 7, '2026-12-13', 'terdaftar', NULL, NULL, NULL, NULL),
(25, 23, 4, 7, '2026-12-13', 'tidak_memenuhi_syarat', 'Sedang hamil', NULL, NULL, NULL),
(26, 24, 4, 7, '2026-12-13', 'layak', NULL, NULL, NULL, NULL),
(27, 25, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(28, 26, 4, 7, '2026-12-13', 'ditunda', 'Kurang tidur semalam', NULL, NULL, NULL),
(29, 27, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(30, 28, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(31, 29, 4, 7, '2026-12-13', 'terdaftar', NULL, NULL, NULL, NULL),
(32, 30, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(33, 31, 4, 7, '2026-12-13', 'tidak_memenuhi_syarat', 'Penyakit jantung', NULL, NULL, NULL),
(34, 32, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(35, 33, 4, 7, '2026-12-13', 'batal', NULL, NULL, NULL, NULL),
(36, 34, 5, 8, '2026-12-13', 'ditunda', 'Minum antibiotik', NULL, NULL, NULL),
(37, 35, 5, 8, '2026-12-13', 'layak', NULL, NULL, NULL, NULL),
(38, 36, 5, 8, '2026-12-13', 'terdaftar', NULL, NULL, NULL, NULL),
(39, 37, 5, 8, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(40, 38, 5, 8, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(41, 39, 6, 9, '2026-12-20', 'batal', NULL, NULL, NULL, NULL),
(42, 40, 6, 9, '2026-12-20', 'batal', NULL, NULL, NULL, NULL),
(43, 41, 6, 9, '2026-12-20', 'terdaftar', NULL, NULL, NULL, NULL),
(44, 42, 6, 9, '2026-12-20', 'terdaftar', NULL, NULL, NULL, NULL),
(45, 43, 6, 9, '2026-12-20', 'terdaftar', NULL, NULL, NULL, NULL),
(46, 44, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(47, 45, 4, 7, '2026-12-13', 'tidak_memenuhi_syarat', 'Riwayat transfusi 6 bulan terakhir', NULL, NULL, NULL),
(48, 46, 4, 7, '2026-12-13', 'ditunda', 'Suhu 37,8 °C', NULL, NULL, NULL),
(49, 47, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(50, 48, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(51, 49, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(52, 50, 4, 7, '2026-12-13', 'layak', NULL, NULL, NULL, NULL),
(53, 51, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(54, 52, 4, 7, '2026-12-13', 'ditunda', 'Berat badan 44 kg', NULL, NULL, NULL),
(55, 53, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(56, 54, 4, 7, '2026-12-13', 'berhasil', NULL, NULL, NULL, NULL),
(57, 55, 4, 7, '2026-12-13', 'hadir', NULL, NULL, NULL, NULL),
(58, 56, 5, 8, '2026-12-13', 'hadir', NULL, NULL, NULL, NULL),
(59, 57, 5, 8, '2026-12-13', 'hadir', NULL, NULL, NULL, NULL),
(60, 58, 5, 8, '2026-12-13', 'hadir', NULL, NULL, NULL, NULL),
(61, 1, 12, 18, '2026-12-28', 'hadir', NULL, NULL, NULL, NULL),
(62, 60, 12, 18, '2026-12-28', 'berhasil', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status_log`
--

CREATE TABLE `riwayat_status_log` (
  `id` bigint(20) NOT NULL,
  `riwayat_id` int(11) NOT NULL,
  `jenis` enum('status','tahapan') NOT NULL,
  `dari` varchar(40) DEFAULT NULL,
  `ke` varchar(40) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_pengguna` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `dibuat` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_status_log`
--

INSERT INTO `riwayat_status_log` (`id`, `riwayat_id`, `jenis`, `dari`, `ke`, `user_id`, `nama_pengguna`, `keterangan`, `dibuat`) VALUES
(1, 1, 'status', NULL, 'berhasil', NULL, 'Sistem', 'Data contoh', '2026-12-11 03:23:21'),
(2, 3, 'status', NULL, 'terdaftar', NULL, 'Sistem', 'Data contoh', '2026-12-11 03:23:21'),
(3, 2, 'status', NULL, 'ditunda', NULL, 'Sistem', 'Data contoh', '2026-12-11 03:23:21'),
(4, 4, 'status', NULL, 'terdaftar', 4, 'Budi Santoso', 'Pendaftaran online', '2026-12-11 03:27:24'),
(5, 5, 'status', NULL, 'terdaftar', 5, 'foku', 'Pendaftaran online', '2026-12-11 03:30:30'),
(6, 5, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-11 03:31:23'),
(7, 5, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: fefsesfe', '2026-12-11 03:32:39'),
(8, 5, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-11 03:32:46'),
(9, 6, 'status', NULL, 'terdaftar', 6, 'Rina Wijaya', 'Pendaftaran online', '2026-12-13 21:57:16'),
(10, 7, 'status', NULL, 'terdaftar', 7, 'Dewi Lestari', 'Pendaftaran online', '2026-12-13 21:57:16'),
(11, 8, 'status', NULL, 'terdaftar', 8, 'Bayu Pratama', 'Pendaftaran online', '2026-12-13 21:57:17'),
(12, 9, 'status', NULL, 'terdaftar', 9, 'Sari Hidayat', 'Pendaftaran online', '2026-12-13 21:57:18'),
(13, 10, 'status', NULL, 'terdaftar', 10, 'Rizky Kurniawan', 'Pendaftaran online', '2026-12-13 21:57:18'),
(14, 11, 'status', NULL, 'terdaftar', 11, 'Putri Permata', 'Pendaftaran online', '2026-12-13 21:57:19'),
(15, 12, 'status', NULL, 'terdaftar', 12, 'Andi Santoso', 'Pendaftaran online', '2026-12-13 21:57:19'),
(16, 13, 'status', NULL, 'terdaftar', 13, 'Wulan Rahmawati', 'Pendaftaran online', '2026-12-13 21:57:20'),
(17, 14, 'status', NULL, 'terdaftar', 14, 'Fajar Nugroho', 'Pendaftaran online', '2026-12-13 21:57:20'),
(18, 15, 'status', NULL, 'terdaftar', 15, 'Indah Siregar', 'Pendaftaran online', '2026-12-13 21:57:21'),
(19, 16, 'status', NULL, 'terdaftar', 16, 'Yoga Harahap', 'Pendaftaran online', '2026-12-13 21:57:21'),
(20, 17, 'status', NULL, 'terdaftar', 17, 'Lestari Utami', 'Pendaftaran online', '2026-12-13 21:57:22'),
(21, 18, 'status', NULL, 'terdaftar', 18, 'Hendra Setiawan', 'Pendaftaran online', '2026-12-13 21:57:22'),
(22, 19, 'status', NULL, 'terdaftar', 19, 'Maya Wibowo', 'Pendaftaran online', '2026-12-13 21:57:23'),
(23, 20, 'status', NULL, 'terdaftar', 20, 'Joko Saputra', 'Pendaftaran online', '2026-12-13 21:57:23'),
(24, 21, 'status', NULL, 'terdaftar', 21, 'Nadia Wijaya', 'Pendaftaran online', '2026-12-13 21:57:24'),
(25, 22, 'status', NULL, 'terdaftar', 22, 'Teguh Lestari', 'Pendaftaran online', '2026-12-13 21:57:24'),
(26, 23, 'status', NULL, 'terdaftar', 23, 'Ayu Pratama', 'Pendaftaran online', '2026-12-13 21:57:25'),
(27, 24, 'status', NULL, 'terdaftar', 24, 'Dimas Hidayat', 'Pendaftaran online', '2026-12-13 21:57:25'),
(28, 25, 'status', NULL, 'terdaftar', 25, 'Fitri Kurniawan', 'Pendaftaran online', '2026-12-13 21:57:26'),
(29, 26, 'status', NULL, 'terdaftar', 26, 'Arif Permata', 'Pendaftaran online', '2026-12-13 21:57:26'),
(30, 27, 'status', NULL, 'terdaftar', 27, 'Ratna Santoso', 'Pendaftaran online', '2026-12-13 21:57:27'),
(31, 28, 'status', NULL, 'terdaftar', 28, 'Bima Rahmawati', 'Pendaftaran online', '2026-12-13 21:57:28'),
(32, 29, 'status', NULL, 'terdaftar', 29, 'Citra Nugroho', 'Pendaftaran online', '2026-12-13 21:57:28'),
(33, 30, 'status', NULL, 'terdaftar', 30, 'Eko Siregar', 'Pendaftaran online', '2026-12-13 21:57:29'),
(34, 31, 'status', NULL, 'terdaftar', 31, 'Nur Harahap', 'Pendaftaran online', '2026-12-13 21:57:29'),
(35, 32, 'status', NULL, 'terdaftar', 32, 'Galih Utami', 'Pendaftaran online', '2026-12-13 21:57:30'),
(36, 33, 'status', NULL, 'terdaftar', 33, 'Hana Setiawan', 'Pendaftaran online', '2026-12-13 21:57:30'),
(37, 34, 'status', NULL, 'terdaftar', 34, 'Irfan Wibowo', 'Pendaftaran online', '2026-12-13 21:57:31'),
(38, 35, 'status', NULL, 'terdaftar', 35, 'Agus Hidayat', 'Pendaftaran online', '2026-12-13 21:57:31'),
(39, 35, 'status', 'terdaftar', 'batal', 35, 'Agus Hidayat', 'Dibatalkan oleh pendonor', '2026-12-13 21:57:31'),
(40, 36, 'status', NULL, 'terdaftar', 36, 'Rina Kurniawan', 'Pendaftaran online', '2026-12-13 21:57:32'),
(41, 37, 'status', NULL, 'terdaftar', 37, 'Dewi Permata', 'Pendaftaran online', '2026-12-13 21:57:32'),
(42, 38, 'status', NULL, 'terdaftar', 38, 'Bayu Santoso', 'Pendaftaran online', '2026-12-13 21:57:33'),
(43, 39, 'status', NULL, 'terdaftar', 39, 'Sari Rahmawati', 'Pendaftaran online', '2026-12-13 21:57:33'),
(44, 40, 'status', NULL, 'terdaftar', 40, 'Rizky Nugroho', 'Pendaftaran online', '2026-12-13 21:57:34'),
(45, 41, 'status', NULL, 'terdaftar', 41, 'Putri Siregar', 'Pendaftaran online', '2026-12-13 21:57:34'),
(46, 41, 'status', 'terdaftar', 'batal', 41, 'Putri Siregar', 'Dibatalkan oleh pendonor', '2026-12-13 21:57:35'),
(47, 42, 'status', NULL, 'terdaftar', 42, 'Andi Harahap', 'Pendaftaran online', '2026-12-13 21:57:35'),
(48, 42, 'status', 'terdaftar', 'batal', 42, 'Andi Harahap', 'Dibatalkan oleh pendonor', '2026-12-13 21:57:35'),
(49, 43, 'status', NULL, 'terdaftar', 43, 'Wulan Utami', 'Pendaftaran online', '2026-12-13 21:57:36'),
(50, 44, 'status', NULL, 'terdaftar', 44, 'Fajar Setiawan', 'Pendaftaran online', '2026-12-13 21:57:36'),
(51, 45, 'status', NULL, 'terdaftar', 45, 'Indah Wibowo', 'Pendaftaran online', '2026-12-13 21:57:37'),
(52, 46, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:37'),
(53, 47, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:37'),
(54, 48, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(55, 49, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(56, 50, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(57, 51, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(58, 52, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(59, 53, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(60, 54, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(61, 55, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(62, 56, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(63, 57, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(64, 58, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:38'),
(65, 59, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:39'),
(66, 60, 'status', NULL, 'hadir', 2, 'Petugas Registrasi', 'Datang langsung, didaftarkan & check-in oleh petugas', '2026-12-13 21:57:39'),
(67, 6, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:39'),
(68, 7, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:39'),
(69, 8, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(70, 9, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(71, 11, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(72, 12, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(73, 13, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(74, 14, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(75, 15, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(76, 16, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(77, 18, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(78, 19, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(79, 20, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(80, 21, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:40'),
(81, 22, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(82, 23, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(83, 25, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(84, 26, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(85, 27, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(86, 28, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(87, 29, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(88, 30, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(89, 32, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(90, 33, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(91, 34, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(92, 36, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:41'),
(93, 37, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:42'),
(94, 39, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:42'),
(95, 40, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-13 21:57:42'),
(96, 6, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:45'),
(97, 6, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:45'),
(98, 7, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Hemoglobin 11,8 g/dL, di bawah batas', '2026-12-13 21:57:45'),
(99, 8, 'status', 'hadir', 'tidak_memenuhi_syarat', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Riwayat hepatitis B', '2026-12-13 21:57:45'),
(100, 9, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:46'),
(101, 9, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:46'),
(102, 11, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:46'),
(103, 11, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:46'),
(104, 12, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:46'),
(105, 12, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:46'),
(106, 13, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:46'),
(107, 13, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:46'),
(108, 14, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Tekanan darah 150/95, diminta kembali 2 minggu lagi', '2026-12-13 21:57:46'),
(109, 15, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:46'),
(110, 16, 'status', 'hadir', 'tidak_memenuhi_syarat', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Usia di luar ketentuan', '2026-12-13 21:57:46'),
(111, 18, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:47'),
(112, 18, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:47'),
(113, 19, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:47'),
(114, 19, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:47'),
(115, 20, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:47'),
(116, 20, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:47'),
(117, 21, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Baru sembuh flu 3 hari lalu', '2026-12-13 21:57:47'),
(118, 22, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:47'),
(119, 22, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:47'),
(120, 23, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:47'),
(121, 23, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:48'),
(122, 25, 'status', 'hadir', 'tidak_memenuhi_syarat', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Sedang hamil', '2026-12-13 21:57:48'),
(123, 26, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:48'),
(124, 27, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:48'),
(125, 27, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:48'),
(126, 28, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Kurang tidur semalam', '2026-12-13 21:57:48'),
(127, 29, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:48'),
(128, 29, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:48'),
(129, 30, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:48'),
(130, 30, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:48'),
(131, 32, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:48'),
(132, 32, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:48'),
(133, 33, 'status', 'hadir', 'tidak_memenuhi_syarat', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Penyakit jantung', '2026-12-13 21:57:48'),
(134, 34, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:49'),
(135, 34, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:49'),
(136, 36, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Minum antibiotik', '2026-12-13 21:57:49'),
(137, 37, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:49'),
(138, 39, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:49'),
(139, 39, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:49'),
(140, 40, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:49'),
(141, 40, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:49'),
(142, 46, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:49'),
(143, 46, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:49'),
(144, 47, 'status', 'hadir', 'tidak_memenuhi_syarat', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Riwayat transfusi 6 bulan terakhir', '2026-12-13 21:57:49'),
(145, 48, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Suhu 37,8 °C', '2026-12-13 21:57:50'),
(146, 49, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:50'),
(147, 49, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:50'),
(148, 50, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:50'),
(149, 50, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:50'),
(150, 51, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:50'),
(151, 51, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:50'),
(152, 52, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:50'),
(153, 53, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:50'),
(154, 53, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:50'),
(155, 54, 'status', 'hadir', 'ditunda', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan. Alasan: Berat badan 44 kg', '2026-12-13 21:57:50'),
(156, 55, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:51'),
(157, 55, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:51'),
(158, 56, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-13 21:57:51'),
(159, 56, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-13 21:57:51'),
(160, 61, 'status', NULL, 'terdaftar', 4, 'Budi Santoso', 'Pendaftaran online', '2026-12-28 00:50:49'),
(161, 61, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-28 01:06:16'),
(162, 15, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-28 01:08:27'),
(163, 62, 'status', NULL, 'terdaftar', 48, 'aditya najibul firdaus', 'Pendaftaran online', '2026-12-28 02:19:58'),
(164, 62, 'status', 'terdaftar', 'hadir', 2, 'Petugas Registrasi', 'Check-in oleh petugas (NIK cocok)', '2026-12-28 02:24:45'),
(165, 62, 'status', 'hadir', 'layak', 3, 'Petugas Pemeriksaan', 'Keputusan pemeriksaan', '2026-12-28 02:35:31'),
(166, 62, 'status', 'layak', 'berhasil', 3, 'Petugas Pemeriksaan', 'Donor selesai', '2026-12-28 02:36:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','registrasi','pemeriksaan','pendonor') NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `nonaktif_pada` datetime DEFAULT NULL,
  `nonaktif_alasan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `aktif`, `nonaktif_pada`, `nonaktif_alasan`) VALUES
(1, 'Admin', 'admin@donor.test', '$2y$10$5zS4dtNCLeG5aQZF6Mjjd.Nns/Mfpn6zaOusse5KnaNqu.X5SCxci', 'admin', 1, NULL, NULL),
(2, 'Petugas Registrasi', 'reg@donor.test', '$2y$10$5zS4dtNCLeG5aQZF6Mjjd.Nns/Mfpn6zaOusse5KnaNqu.X5SCxci', 'registrasi', 1, NULL, NULL),
(3, 'Petugas Pemeriksaan', 'periksa@donor.test', '$2y$10$5zS4dtNCLeG5aQZF6Mjjd.Nns/Mfpn6zaOusse5KnaNqu.X5SCxci', 'pemeriksaan', 1, NULL, NULL),
(4, 'Budi Santoso', 'budi@donor.test', '$2y$10$5zS4dtNCLeG5aQZF6Mjjd.Nns/Mfpn6zaOusse5KnaNqu.X5SCxci', 'pendonor', 1, NULL, NULL),
(5, 'fokus', 'eeleh240@gmail.com', '$2y$10$9kVfvafUkT4NUeCGdFjOQe9Wdsx38oytdIZ1cY5T2eBhzoaVDuXDC', 'pendonor', 1, NULL, NULL),
(6, 'Rina Wijaya', 'uji01@donor.test', '$2y$10$dTfcKrQatJbYq0YhFIZSIOon4CaBvv/L/NJHjqn3UGA0M471HdSdO', 'pendonor', 1, NULL, NULL),
(7, 'Dewi Lestari', 'uji02@donor.test', '$2y$10$8JLf//B2k0kEK9XBJ67x5u0Vvv.zLOcNpoS3bbHD5HTG6zeQui95G', 'pendonor', 1, NULL, NULL),
(8, 'Bayu Pratama', 'uji03@donor.test', '$2y$10$5jMlUCYlveJ/WBwzKatrF.uEjLjgXVN60fd5nd2/O2kDCoSS/HRRC', 'pendonor', 1, NULL, NULL),
(9, 'Sari Hidayat', 'uji04@donor.test', '$2y$10$ydFZu6.LURYVUIYWoAQ06.OCv0RDfrIeXnTuaWFlnIL4HPsewhZae', 'pendonor', 1, NULL, NULL),
(10, 'Rizky Kurniawan', 'uji05@donor.test', '$2y$10$2AtWCqRSeYSUXK.Y3yK.d.VER2jVdvRZsh2k236Kpi4aPib34PieG', 'pendonor', 1, NULL, NULL),
(11, 'Putri Permata', 'uji06@donor.test', '$2y$10$1lgZWeOyaWgtPB7CQSpRs.9aGBBmdmvtBt/cdNaVyPpK16rOi1idO', 'pendonor', 1, NULL, NULL),
(12, 'Andi Santoso', 'uji07@donor.test', '$2y$10$P54CUG0FQ/zGABAx.fO5/Ov8iFtNSpv6mJ41qBmPSbXjOQCRi2n8u', 'pendonor', 1, NULL, NULL),
(13, 'Wulan Rahmawati', 'uji08@donor.test', '$2y$10$OTotS/VORmn.knEoK3fzR.4LuFeAppTYUtJwb.HyfWlGDZ.F8VJ6q', 'pendonor', 1, NULL, NULL),
(14, 'Fajar Nugroho', 'uji09@donor.test', '$2y$10$cvvOPoveDlVtqGyvd0X6hOFD.C4AwtHQAfJWydklndH3E3OEB/Bce', 'pendonor', 1, NULL, NULL),
(15, 'Indah Siregar', 'uji10@donor.test', '$2y$10$KUXOkm54PnnDmpW/DcuIw.bw8plAvpoALz17okM7y19H9wa59op/K', 'pendonor', 1, NULL, NULL),
(16, 'Yoga Harahap', 'uji11@donor.test', '$2y$10$dFDzdm30h43qTF6ANtPs3uncPUUDOxLAH4Q4clcfYDbSa1t9ok2.u', 'pendonor', 1, NULL, NULL),
(17, 'Lestari Utami', 'uji12@donor.test', '$2y$10$VtBsgcIXerK2YiZUlk1UturL7rG0Bk2r.WrDHrknvpaZ5g6ugvfKm', 'pendonor', 1, NULL, NULL),
(18, 'Hendra Setiawan', 'uji13@donor.test', '$2y$10$Wj12u9Ejy2YPrhCz1YsdpOncOXPfiq2LjmowQTpMLq.YUz2IXXtKi', 'pendonor', 1, NULL, NULL),
(19, 'Maya Wibowo', 'uji14@donor.test', '$2y$10$MFC0rrrhwl317Y4oT58dVeEgpnhYeoZnNDyWZiBSJw.eh/6fT6Cwy', 'pendonor', 1, NULL, NULL),
(20, 'Joko Saputra', 'uji15@donor.test', '$2y$10$vQQqVUf8yTt759o4ONtzN.7laRzfh0duifETBUBA6dIog1fWgZwe2', 'pendonor', 1, NULL, NULL),
(21, 'Nadia Wijaya', 'uji16@donor.test', '$2y$10$7FJ5ylFk4UIMYI56.ju/bugC/9GMtBpzAmzYd1CPp2VRae2dGYd6i', 'pendonor', 1, NULL, NULL),
(22, 'Teguh Lestari', 'uji17@donor.test', '$2y$10$5ZMi7VbLwXw0Mi6RzUD6uODu1zmeSRJbsL2U2HkKto5z23N5iiEiO', 'pendonor', 1, NULL, NULL),
(23, 'Ayu Pratama', 'uji18@donor.test', '$2y$10$PwjUxxClGpKy110sPdXIYOZpJO/u5IJXAXfAP7e0JTjvTLje80sKO', 'pendonor', 1, NULL, NULL),
(24, 'Dimas Hidayat', 'uji19@donor.test', '$2y$10$UP/tqxyQHoEo8rwhQXtT2.iNbLtBlQuDYyqdSo.ZkM2n1OziHc2CC', 'pendonor', 1, NULL, NULL),
(25, 'Fitri Kurniawan', 'uji20@donor.test', '$2y$10$9ehrpcIRDIOm9ElQ/PdYY.TzJwpCztb0P3ziOgHu3ySgZfIrRhQ8q', 'pendonor', 1, NULL, NULL),
(26, 'Arif Permata', 'uji21@donor.test', '$2y$10$nOHQ1.bMcUlP8en58mdeeufaXn9CzH3gXv7kqJmgevSrsmL7ur.zq', 'pendonor', 1, NULL, NULL),
(27, 'Ratna Santoso', 'uji22@donor.test', '$2y$10$gEOsn4BzeSz9VRvUiE7fm.5urF.YH7R8vc5gd.lmwtVo3ebrkbfxS', 'pendonor', 1, NULL, NULL),
(28, 'Bima Rahmawati', 'uji23@donor.test', '$2y$10$jbAKX.TlypnZRziBw78yRuQAyr1ahlRsJyCCgty6QWMV94Gp9RLPm', 'pendonor', 1, NULL, NULL),
(29, 'Citra Nugroho', 'uji24@donor.test', '$2y$10$AsMg0W7CgRzPLwzoXztQUuVVwdETkvZstb1cUfWkxMm2ZIzXLlVIW', 'pendonor', 1, NULL, NULL),
(30, 'Eko Siregar', 'uji25@donor.test', '$2y$10$P/M5M9dIZiYlqmVNRDEUsuITfjRamnUKctotqjgJ.rYTfP1p1Fa26', 'pendonor', 1, NULL, NULL),
(31, 'Nur Harahap', 'uji26@donor.test', '$2y$10$mEqXS1M2TSiwXv4E0MQELujX8DdPESrVFNQq3.md5EWnOnpkMt32i', 'pendonor', 1, NULL, NULL),
(32, 'Galih Utami', 'uji27@donor.test', '$2y$10$1qKVnbjzKw8vWRIhFD.IK.xOm/DrahOWdfUwVgfyeCcGsfGSFdeva', 'pendonor', 1, NULL, NULL),
(33, 'Hana Setiawan', 'uji28@donor.test', '$2y$10$1J9O.weDpPdNqnxSs25hO.ic4estK10BwLttWVap3o3gluAnoO36.', 'pendonor', 1, NULL, NULL),
(34, 'Irfan Wibowo', 'uji29@donor.test', '$2y$10$eaz1.uXuChtvgP7wDSbkwue1ht7inIdIFx.HnysWq5bw841BCDreS', 'pendonor', 1, NULL, NULL),
(35, 'Agus Hidayat', 'uji30@donor.test', '$2y$10$6QOzq3YtyuCyZ0BeIyyud.4/2m8WI2nsCgMYUMz09QDOk49UuCuFq', 'pendonor', 1, NULL, NULL),
(36, 'Rina Kurniawan', 'uji31@donor.test', '$2y$10$A4R7rUeEun5dNiC49t/BNeEXp6eHXnVbejlzeIECsQDebwETJ4lF.', 'pendonor', 1, NULL, NULL),
(37, 'Dewi Permata', 'uji32@donor.test', '$2y$10$vFqLR42x11uRgRw8vJ9Ff.85HiU1QR3Zin/sYuIG5Wiz/R0SaEF2.', 'pendonor', 1, NULL, NULL),
(38, 'Bayu Santoso', 'uji33@donor.test', '$2y$10$iwX8d.H/QgQbn3.uWrYDZeXMt4wS7tQtfI3LH0ZwDbnfeV00Xcaz.', 'pendonor', 1, NULL, NULL),
(39, 'Sari Rahmawati', 'uji34@donor.test', '$2y$10$O6q9s4/RVPAQ8FJiajHAceko.izk.3dG6p.gKMfLnuGt49fdekCk2', 'pendonor', 1, NULL, NULL),
(40, 'Rizky Nugroho', 'uji35@donor.test', '$2y$10$reeVZS5CXO0IQtVybFeh.O7iH.xsr6Us5i4lH0tyXJ4nfMtETi7wW', 'pendonor', 1, NULL, NULL),
(41, 'Putri Siregar', 'uji36@donor.test', '$2y$10$.wqrEvO5InIGPHybqS8VGuH0y5jqBr24cz3LJN9rcp.crmT71BoTS', 'pendonor', 1, NULL, NULL),
(42, 'Andi Harahap', 'uji37@donor.test', '$2y$10$.UEP1noiaGOm16EhAoKAA.rA0MovKgeqjLDEBMobj05/K5nnurYHa', 'pendonor', 1, NULL, NULL),
(43, 'Wulan Utami', 'uji38@donor.test', '$2y$10$Neywm3pNBVQ0mmMQP/.bEuGnnukYfYXsCJUukhAht16RxfiIQXmC2', 'pendonor', 1, NULL, NULL),
(44, 'Fajar Setiawan', 'uji39@donor.test', '$2y$10$CJrpR170MZrzYEigxZursOrobHqkItQ1JhCRNjPDp2GgwOPr6rp0m', 'pendonor', 1, NULL, NULL),
(45, 'Indah Wibowo', 'uji40@donor.test', '$2y$10$SxmJV6tFZwssBa..dyNGLeB9/kncpjb/Cqll7HRaCQxY7v4dbOP5K', 'pendonor', 1, NULL, NULL),
(47, 'pahmi', 'pahmi@gmail.com', '$2y$10$hYvJINe8y716sOtSQX4v3.HDl414ZYbv/mgFKr8WuRwhGEZf1ThfK', 'pendonor', 1, NULL, NULL),
(48, 'aditya najibul firdaus', 'aditya@gmail.com', '$2y$10$EclH8EhRmpGGAY50ao916.ANMVBbF2LyouJ3X.Hq3MifIQhzl5PoW', 'pendonor', 1, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal_donor`
--
ALTER TABLE `jadwal_donor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lokasi_id` (`lokasi_id`),
  ADD KEY `fk_jadwal_kegiatan` (`kegiatan_id`);

--
-- Indexes for table `kabupaten`
--
ALTER TABLE `kabupaten`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `provinsi_id` (`provinsi_id`,`nama`);

--
-- Indexes for table `kegiatan_donor`
--
ALTER TABLE `kegiatan_donor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dibuat` (`dibuat`),
  ADD KEY `aksi` (`aksi`,`dibuat`),
  ADD KEY `objek_tipe` (`objek_tipe`,`objek_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lokasi_donor`
--
ALTER TABLE `lokasi_donor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kabupaten_id` (`kabupaten_id`);

--
-- Indexes for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `riwayat_id` (`riwayat_id`);

--
-- Indexes for table `pendonor`
--
ALTER TABLE `pendonor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `kabupaten_id` (`kabupaten_id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`kunci`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penugasan_petugas`
--
ALTER TABLE `penugasan_petugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`,`dicabut_pada`),
  ADD KEY `fk_penugasan_kegiatan` (`kegiatan_id`),
  ADD KEY `fk_penugasan_jadwal` (`jadwal_id`);

--
-- Indexes for table `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `riwayat_donor`
--
ALTER TABLE `riwayat_donor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lokasi_id` (`lokasi_id`),
  ADD KEY `jadwal_id` (`jadwal_id`,`status`),
  ADD KEY `pendonor_id` (`pendonor_id`,`status`);

--
-- Indexes for table `riwayat_status_log`
--
ALTER TABLE `riwayat_status_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_id` (`riwayat_id`,`dibuat`),
  ADD KEY `jenis` (`jenis`,`ke`,`dibuat`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal_donor`
--
ALTER TABLE `jadwal_donor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kabupaten`
--
ALTER TABLE `kabupaten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=733;

--
-- AUTO_INCREMENT for table `kegiatan_donor`
--
ALTER TABLE `kegiatan_donor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=361;

--
-- AUTO_INCREMENT for table `lokasi_donor`
--
ALTER TABLE `lokasi_donor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `pendonor`
--
ALTER TABLE `pendonor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `penugasan_petugas`
--
ALTER TABLE `penugasan_petugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `provinsi`
--
ALTER TABLE `provinsi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `riwayat_donor`
--
ALTER TABLE `riwayat_donor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `riwayat_status_log`
--
ALTER TABLE `riwayat_status_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal_donor`
--
ALTER TABLE `jadwal_donor`
  ADD CONSTRAINT `fk_jadwal_kegiatan` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan_donor` (`id`),
  ADD CONSTRAINT `jadwal_donor_ibfk_1` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi_donor` (`id`);

--
-- Constraints for table `kabupaten`
--
ALTER TABLE `kabupaten`
  ADD CONSTRAINT `kabupaten_ibfk_1` FOREIGN KEY (`provinsi_id`) REFERENCES `provinsi` (`id`);

--
-- Constraints for table `lokasi_donor`
--
ALTER TABLE `lokasi_donor`
  ADD CONSTRAINT `lokasi_donor_ibfk_1` FOREIGN KEY (`kabupaten_id`) REFERENCES `kabupaten` (`id`);

--
-- Constraints for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD CONSTRAINT `pemeriksaan_ibfk_1` FOREIGN KEY (`riwayat_id`) REFERENCES `riwayat_donor` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendonor`
--
ALTER TABLE `pendonor`
  ADD CONSTRAINT `pendonor_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pendonor_ibfk_2` FOREIGN KEY (`kabupaten_id`) REFERENCES `kabupaten` (`id`);

--
-- Constraints for table `penugasan_petugas`
--
ALTER TABLE `penugasan_petugas`
  ADD CONSTRAINT `fk_penugasan_jadwal` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal_donor` (`id`),
  ADD CONSTRAINT `fk_penugasan_kegiatan` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan_donor` (`id`),
  ADD CONSTRAINT `fk_penugasan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `riwayat_donor`
--
ALTER TABLE `riwayat_donor`
  ADD CONSTRAINT `fk_riwayat_pendonor` FOREIGN KEY (`pendonor_id`) REFERENCES `pendonor` (`id`),
  ADD CONSTRAINT `riwayat_donor_ibfk_1` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi_donor` (`id`),
  ADD CONSTRAINT `riwayat_donor_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal_donor` (`id`);

--
-- Constraints for table `riwayat_status_log`
--
ALTER TABLE `riwayat_status_log`
  ADD CONSTRAINT `fk_statuslog_riwayat` FOREIGN KEY (`riwayat_id`) REFERENCES `riwayat_donor` (`id`);
COMMIT;
