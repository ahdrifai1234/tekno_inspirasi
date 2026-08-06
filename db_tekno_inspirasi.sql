-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2026 at 05:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tekno_inspirasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$AqQE.F5XcLkJVLj5zoAXR.NrAXqWtBDFHTJA7XFL73CqegTju6X1K');

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `isi_artikel` text NOT NULL,
  `tanggal_publikasi` datetime NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `kategori_id`, `penulis`, `isi_artikel`, `tanggal_publikasi`, `gambar`) VALUES
(1, 'Mengenal Teknologi Generative AI di Tahun 2026', 1, 'Ahmad Rifai', '<p>Generative Artificial Intelligence terus berkembang pesat...</p>', '2026-06-01 10:00:00', ''),
(2, 'Tim Nasional Bulu Tangkis Indonesia Sabet Tiga Gelar Juara di Turnamen Open 2026', 5, '', '<p data-path-to-node=\"39\"><b data-path-to-node=\"39\" data-index-in-node=\"0\">KUALA LUMPUR</b> — Tim nasional bulu tangkis Indonesia menutup laga pamungkas turnamen bulu tangkis tingkat internasional dengan raihan memukau setelah sukses menyabet tiga gelar juara dari sektor Ganda Putra, Tunggal Putra, dan Ganda Campuran. Dominasi para atlet Indonesia di laga final yang berlangsung sengit tersebut mendapat apresiasi tinggi dari para pecinta olahraga tepok bulu dunia.</p><p data-path-to-node=\"40\">Di sektor Ganda Putra, pasangan muda Indonesia berhasil menundukkan pasangan unggulan pertama asal Korea Selatan melalui pertandingan tiga gim yang ketat. Permainan cepat di area depan net serta serangan smes tajam beruntun menjadi kunci kemenangan pasangan Indonesia setelah sempat tertinggal di gim pertama.</p><p data-path-to-node=\"41\">Sementara itu, di sektor Tunggal Putra, pemain andalan Indonesia tampil sangat dominan dengan mengontrol tempo permainan dari awal hingga akhir laga melawan wakil tuan rumah. Variasi pukulan <i data-path-to-node=\"41\" data-index-in-node=\"191\">dropshot</i> halus dan pertahanan kokoh yang diperlihatkan sepanjang pertandingan berhasil menguras stamina lawan hingga memastikan kemenangan dua gim langsung.</p><p data-path-to-node=\"42\">Kepala pelatih tim nasional menyatakan rasa bangganya atas kedisiplinan dan mental bertanding para atlet yang dinilai semakin matang. Kemenangan di turnamen ini menjadi modal evaluasi dan poin penting dalam mengamankan posisi klasemen dunia menjelang kualifikasi kejuaraan beregu mendatang. Hasil positif ini membuktikan bahwa program regenerasi atlet muda yang dijalankan secara konsisten telah membuahkan hasil nyata.</p>', '2026-06-02 11:30:00', '1786019493_62926e6cb4b6bc5ed74f.png'),
(3, 'Transformasi Kurikulum Perguruan Tinggi: Wajibkan Integrasi Keterampilan Data dan Magang Industri', 7, 'Rifai 5', '<p data-path-to-node=\"32\"><b data-path-to-node=\"32\" data-index-in-node=\"0\">YOGYAKARTA</b> — Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi mengumumkan skema pembaruan kurikulum nasional bagi perguruan tinggi yang mewajibkan seluruh program studi—baik eksakta maupun sosial—untuk mengintegrasikan mata kuliah literasi data dan pengalaman magang industri terstruktur minimal selama satu semester penuh.</p><p data-path-to-node=\"33\">Kebijakan ini diambil untuk merespons ketimpangan (<i data-path-to-node=\"33\" data-index-in-node=\"51\">gap</i>) antara kualifikasi lulusan perguruan tinggi dan kebutuhan riil pasar kerja global yang semakin terdigitalisasi. Dengan penguasaan analisis data dasar, mahasiswa dari berbagai disiplin ilmu diharapkan mampu mengolah informasi, menyusun argumentasi berbasis data, serta menyelesaikan masalah operasional secara lebih terstruktur di tempat kerja.</p><p data-path-to-node=\"34\">Dalam penerapannya, kampus-kampus diwajibkan menjalin kemitraan strategis dengan entitas bisnis, lembaga pemerintah, dan organisasi non-profit. Program magang diatur dengan standar evaluasi yang jelas, di mana mahasiswa terlibat langsung dalam proyek-proyek operasional riil, bukan sekadar tugas administratif ringan.</p><p data-path-to-node=\"35\">Tanggapan positif datang dari asosiasi industri dan kalangan rektor universitas. Para pengelola kampus menilai bahwa kolaborasi langsung dengan industri akan menjaga relevansi materi perkuliahan tetap mutakhir. Sementara bagi para lulusan muda, kepemilikan portofolio kerja nyata selama masa studi akan meningkatkan daya saing mereka saat memasuki dunia kerja secara profesional.</p>', '2026-08-06 11:55:01', '1786019318_5e0498808af41c19e319.jpg'),
(4, 'Pembangkit Listrik Tenaga Surya Terapung Terbesar di Jawa Barat Resmi Beroperasi Penuh', 3, 'RA Kartini', '<p data-path-to-node=\"18\"><b data-path-to-node=\"18\" data-index-in-node=\"0\">BANDUNG</b> — Proyek Pembangkit Listrik Tenaga Surya (PLTS) Terapung yang memanfaatkan permukaan waduk di Jawa Barat kini telah resmi beroperasi secara penuh. Infrastruktur energi bersih ini memiliki kapasitas terpasang mencapai puluhan Megawatt-peak (MWp) dan digadang-gadang menjadi salah satu pendorong utama pencapaian target bauran energi terbarukan nasional.</p><p data-path-to-node=\"19\">Pemasangan panel surya terapung di atas permukaan air waduk memiliki keunggulan teknis, yaitu efisiensi pendinginan alami yang mampu meningkatkan efisiensi output listrik hingga 10 persen dibandingkan panel darat. Selain itu, penutupan sebagian permukaan air oleh panel surya terbukti menurunkan laju penguapan air waduk secara signifikan saat musim kemarau, sehingga menjaga ketersediaan air untuk irigasi pertanian di wilayah sekitarnya.</p><p data-path-to-node=\"20\">Listrik yang dihasilkan dari PLTS ini disalurkan langsung ke dalam jaringan transmisi PLN untuk memenuhi kebutuhan energi bersih kawasan industri dan perumahan warga. Proyek ini diperkirakan mampu mengurangi emisi karbon hingga puluhan ribu ton per tahun, sekaligus mendukung program reduksi emisi gas rumah kaca nasional.</p><p data-path-to-node=\"21\">Pemerintah daerah bersama pihak pengembang juga melibatkan masyarakat lokal dalam operasi pemeliharaan skala ringan dan pengelolaan ekowisata di sekitar waduk. Keberhasilan integrasi antara teknologi energi terbarukan, preservasi lingkungan, dan keterlibatan komunitas ini diharapkan menjadi percontohan bagi pengembangan PLTS terapung di waduk-waduk lain di seluruh Indonesia.</p>', '2026-08-06 13:06:43', '1786021603_0b1bc72eeca8feb81e6f.jpg'),
(5, 'Pemerintah Resmikan Pusat Riset AI Nasional untuk Akselerasi Digitalisasi Sektor Publik', 1, 'Rifai 5', '<p data-path-to-node=\"4\"><b data-path-to-node=\"4\" data-index-in-node=\"0\">JAKARTA</b> — Pemerintah secara resmi meresmikan Peluncuran Pusat Riset dan Inovasi Kecerdasan Buatan (AI) Nasional yang berlokasi di kawasan Sains dan Teknologi Indonesia. Langkah strategis ini diambil sebagai bentuk komitmen negara dalam mempercepat transformasi digital, khususnya pada efisiensi layanan publik dan tata kelola pemerintahan. Fasilitas ini dilengkapi dengan infrastruktur <i data-path-to-node=\"4\" data-index-in-node=\"386\">supercomputing</i> canggih yang dirancang untuk mengolah <i data-path-to-node=\"4\" data-index-in-node=\"439\">big data</i> nasional secara aman dan efisien.</p><p data-path-to-node=\"5\">Pusat riset ini berfokus pada pengembangan model bahasa terapan (<i data-path-to-node=\"5\" data-index-in-node=\"65\">Large Language Models</i>), sistem kecerdasan buatan untuk prediksi iklim, hingga analisis lalu lintas secara <i data-path-to-node=\"5\" data-index-in-node=\"171\">real-time</i>. Dalam sambutannya, Menteri Komunikasi dan Digital menyatakan bahwa integrasi AI di sektor publik bertujuan untuk memangkas birokrasi yang rumit, mempercepat pemrosesan dokumen perizinan, serta meningkatkan transparansi publik melalui sistem pemantauan otomatis yang minim intervensi manual.</p><p data-path-to-node=\"6\">Selain memperkuat infrastruktur pemerintahan, pusat riset ini memfasilitasi kolaborasi antara akademisi, peneliti independen, dan praktisi industri. Pemerintah menyediakan dana hibah riset yang dapat diakses oleh universitas dan <i data-path-to-node=\"6\" data-index-in-node=\"229\">startup</i> lokal guna mengembangkan solusi berbasis kecerdasan buatan yang ramah budaya dan bahasa lokal. Langkah ini diharapkan dapat mencegah ketergantungan pada teknologi luar negeri.</p><p data-path-to-node=\"7\">Tantangan utama yang menjadi fokus awal riset ini adalah tata kelola etika AI dan keamanan data pribadi. Pemerintah menegaskan bahwa seluruh sistem yang dikembangkan di pusat riset wajib mematuhi regulasi perlindungan data yang ketat. Dengan beroperasinya fasilitas ini, Indonesia optimistis mampu melahirkan inovasi teknologi mandiri yang siap bersaing di tingkat regional maupun internasional.</p>', '2026-08-06 13:07:07', '1786021627_cbb6b3192b1b32d1b45b.jpg'),
(6, 'Kementerian Kesehatan Luncurkan Program Deteksi Dini Kanker Berbasis Biomarker di Puskesmas', 7, 'Rifai 4', '<p data-path-to-node=\"25\"><b data-path-to-node=\"25\" data-index-in-node=\"0\">JAKARTA</b> — Dalam upaya menurunkan angka kematian akibat penyakit tidak menular, Kementerian Kesehatan resmi meluncurkan program pemeriksaan deteksi dini kanker berbasis <i data-path-to-node=\"25\" data-index-in-node=\"168\">biomarker</i> yang disebarkan secara bertahap ke tingkat Pusat Kesehatan Masyarakat (Puskesmas). Program ini memungkinkan masyarakat mendapatkan penanganan medis jauh lebih cepat sebelum penyakit memasuki stadium lanjut.</p><p data-path-to-node=\"26\">Metode pengujian baru ini menggunakan sampel darah sederhana untuk mengidentifikasi keberadaan protein khusus yang menandakan potensi pertumbuhan sel kanker. Dengan teknologi kit pengujian yang cepat dan akurat, hasil analisis dapat diketahui dalam waktu beberapa hari kerja, sehingga mempercepat proses rujukan ke rumah sakit rujukan utama jika ditemukan indikasi risiko tinggi.</p><p data-path-to-node=\"27\">Langkah ini didukung penuh oleh pembiayaan Jaminan Kesehatan Nasional (JKN), sehingga masyarakat dapat mengakses layanan pemeriksaan ini tanpa dikenakan biaya tambahan. Prioritas tahap awal pemeriksaan ditujukan kepada kelompok masyarakat yang memiliki riwayat keluarga dengan penyakit kanker atau faktor risiko lingkungan tertentu.</p><p data-path-to-node=\"28\">Menteri Kesehatan menegaskan bahwa intervensi medis pada stadium awal jauh lebih efektif dan menghemat biaya perawatan kesehatan negara secara signifikan dibandingkan pengobatan pada stadium akhir. Pemerintah juga menggencarkan pelatihan bagi para dokter umum dan tenaga medis di Puskesmas agar memiliki pemahaman mendalam mengenai interpretasi data <i data-path-to-node=\"28\" data-index-in-node=\"350\">biomarker</i> dan tata cara rujukan pasien secara berjenjang.</p>', '2026-08-06 13:07:38', '1786021658_900b321892a4c77cdf87.jpg'),
(7, 'Penguatan Ekspor Industri Kreatif Dorong Pertumbuhan Ekonomi Kuartal II Hingga 5,2 Persen', 7, 'Rifai', '<p data-path-to-node=\"11\"><b data-path-to-node=\"11\" data-index-in-node=\"0\">JAKARTA</b> — Badan Pusat Statistik (BPS) mencatat pertumbuhan ekonomi Indonesia pada Kuartal II mencapai angka 5,2 persen secara tahunan (<i data-path-to-node=\"11\" data-index-in-node=\"135\">year-on-year</i>). Capaian positif ini didorong oleh lonjakan kinerja ekspor dari sektor industri kreatif dan produk manufaktur berbasis Usaha Mikro, Kecil, dan Menengah (UMKM). Peningkatan permintaan dari pasar Asia Tenggara, Eropa, dan Amerika Serikat menjadi pemicu utama kenaikan volume ekspor tersebut.</p><p data-path-to-node=\"12\">Sektor ekspor yang mengalami kenaikan paling signifikan meliputi produk kriya digital, busana siap pakai (<i data-path-to-node=\"12\" data-index-in-node=\"106\">fashion</i>), serta produk olahan pangan lokal. Dukungan fasilitas pembiayaan berbiaya murah dan digitalisasi rantai pasok dinilai berhasil membantu para pelaku UMKM menembus standar kualifikasi pasar internasional. Hal ini tercermin dari peningkatan partisipasi UMKM dalam berbagai pameran dagang tingkat dunia sepanjang semester pertama.</p><p data-path-to-node=\"13\">Menteri Perdagangan mengungkapkan bahwa efisiensi biaya logistik melalui integrasi pelabuhan digital juga berkontribusi besar dalam menjaga daya saing harga produk domestik di luar negeri. Di sisi lain, tingkat konsumsi rumah tangga di dalam negeri tetap stabil, didorong oleh terjaganya laju inflasi bahan pangan pokok dan tingginya penyerapan tenaga kerja di sektor-sektor produksi manufaktur.</p><p data-path-to-node=\"14\">Para analis ekonomi memperkirakan bahwa tren positif ini akan berlanjut hingga akhir tahun, selama stabilitas harga energi global dapat dipertahankan. Pemerintah berencana memperluas perjanjian kerja sama perdagangan bilateral dengan negara-negara berkembang baru guna membuka jalur ekspor non-tradisional, sehingga ketergantungan pada pasar utama tertentu dapat diminimalkan.</p>', '2026-08-06 14:55:37', '1786028137_ed6004099b5133d6f801.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `artikel_views`
--

CREATE TABLE `artikel_views` (
  `id` int(11) NOT NULL,
  `artikel_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `visited_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artikel_views`
--

INSERT INTO `artikel_views` (`id`, `artikel_id`, `ip_address`, `user_agent`, `visited_at`) VALUES
(1, 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 13:52:20'),
(2, 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 13:55:21'),
(3, 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 13:55:41'),
(4, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 14:08:50'),
(5, 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 14:48:31'),
(6, 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 14:48:49'),
(7, 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 14:50:01'),
(8, 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 15:13:11'),
(9, 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 15:13:19'),
(10, 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-06 15:15:08');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'Artificial Intelligence'),
(2, 'Pemrograman'),
(3, 'Gadget'),
(4, 'Cybersecurity'),
(5, 'Sepak Bola'),
(7, 'Ekonomi & Bisnis');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `artikel_views`
--
ALTER TABLE `artikel_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `artikel_id` (`artikel_id`),
  ADD KEY `visited_at` (`visited_at`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `artikel_views`
--
ALTER TABLE `artikel_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artikel`
--
ALTER TABLE `artikel`
  ADD CONSTRAINT `fk_artikel_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
