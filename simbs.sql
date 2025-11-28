-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Nov 2025 pada 16.58
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `penulis` varchar(50) NOT NULL,
  `penerbit` varchar(50) NOT NULL,
  `tahun_terbit` int(4) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp(),
  `gambar` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `id_kategori`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `deskripsi`, `tanggal_input`, `gambar`) VALUES
(1, 1, 'Le Petit Price', 'Antoine de Saint-Exupery', 'Gallimard', 1943, 'Le Petit Price menceritakan tentang seorang pilot yang jatuh di gurun dan bertemu Pangeran Kecil dari planet lain, yang kemudian bercerita tentang perjalanan antarbintangnya. Buku ini mengeksplorasi tema-tema seperti persahabatan, cinta, kehilangan, kesepian, dan kritik terhadap kehidupan orang dewasa melalui perspektif lugu Pangeran Kecil, serta nilai-nilai yang sering terabaikan seperti melihat dengan hati dan tanggung jawab.  \r\n', '2025-11-26 21:28:40', 'le-petit-price.jpg'),
(2, 1, 'Hujan', 'Tere Liye', 'Gramedia Pustaka Utama', 2016, 'Hujan karya Tere Liye bercerita tentang Lail, seorang gadis yang menjadi yatim piatu di usia 13 tahun setelah bencana alam dahsyat. Ia bertemu dan diselamatkan oleh Esok, yang menjadi teman dan penyemangatnya di tengah kondisi pengungsian. Konflik muncul saat Lail harus memilih antara melupakan ingatan menyakitkan tentang Esok atau bertahan dengan kenangan itu, terutama ketika Esok terlibat dalam proyek penyelamatan Bumi melalui kapal luar angkasa.', '2025-11-26 12:10:31', 'hujan.jpg'),
(3, 1, 'Gadis Kretek', 'Ratih Kumala', 'Gramedia Pustaka Utama', 2012, 'Gadis Kretek mengisahkan tentang perjalanan tiga anak Soeraja Lebas, Karim, dan Tegar yang mencari sosok Jeng Yah, kekasih masa lalu ayah mereka yang sedang sekarat. Pencarian ini membawa mereka menelusuri rahasia keluarga dan sejarah bisnis kretek di Jawa, yang ternyata sangat berkaitan dengan kisah cinta antara Jeng Yah dan Soeraja di masa lalu, serta konflik politik yang terjadi pada era 1960-an. ', '2025-11-27 03:34:16', 'gadis-kretek.jpg'),
(4, 1, 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 'Laut Bercerita karya Leila S. Chudori menceritakan tentang kisah kelam masa Orde Baru di Indonesia, khususnya perjuangan dan hilangnya aktivis mahasiswa bernama Biru Laut dan kawan-kawannya. Novel ini menggambarkan kekejaman rezim otoriter melalui pengalaman penyiksaan yang dialami para aktivis, sementara di sisi lain juga menampilkan kisah keluarga yang kehilangan dan berjuang mencari kejelasan nasib orang yang hilang.', '2025-11-26 12:47:30', 'laut-bercerita.jpg'),
(5, 1, 'Keajaiban Toko Kelontong Namiya', 'Keigo Higashino', 'Kadokawa Shoten', 2011, 'Keajaiban Toko Kelontong Namiya menceritakan tentang tiga pemuda berandal yang bersembunyi di toko kelontong tua dan menerima surat misterius dari masa lalu yang berisi permintaan saran. Mereka pun terpaksa menggantikan peran pemilik toko yang sudah meninggal untuk menjawab surat-surat tersebut, yang ternyata berasal dari berbagai orang yang membutuhkan bantuan di masa lampau, membawa mereka pada petualangan melintasi waktu yang mengubah hidup mer', '2025-11-26 12:48:12', 'toko-kelontong.jpg'),
(7, 2, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harvill Secker', 2015, 'Sapiens: A Brief History of Humankind adalah buku karya Yuval Noah Harari yang merangkum sejarah manusia dari era prasejarah hingga masa kini, dengan fokus pada tiga revolusi besar: Revolusi Kognitif, Revolusi Pertanian, dan Revolusi Ilmiah. Buku ini mengeksplorasi bagaimana Homo sapiens berkembang dari hewan sederhana menjadi spesies dominan di Bumi melalui kemampuan uniknya menciptakan dan mempercayai ide-ide abstrak seperti agama, uang, dan negara. ', '2025-11-26 12:34:31', 'sapiens.jpg'),
(9, 2, 'Homo Deus', 'Yuval Noah Harari', 'Pustaka Alvabet', 2015, 'Homo Deus karya Yuval Noah Harari membahas tentang kemungkinan masa depan umat manusia, terutama di abad ke-21, dan bagaimana teknologi akan membentuk peradaban baru. Buku ini berargumen bahwa umat manusia mungkin akan berfokus pada proyek-proyek ambisius seperti meraih keabadian, kebahagiaan, dan kekuatan ilahi melalui rekayasa biologis, cyborg, dan kecerdasan buatan.  ', '2025-11-26 12:48:25', 'homo-deus.jpg'),
(10, 3, 'Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', 'Gramedia Widiasarana Indonesia', 2015, 'Sebuah Seni untuk Bersikap Bodo Amat karya Mark Manson mengajarkan untuk fokus pada prioritas hidup dengan tidak peduli pada hal-hal yang tidak penting dan tidak bisa dikendalikan. Buku ini menganjurkan untuk menerima penderitaan sebagai bagian dari hidup, bertanggung jawab atas pilihan diri sendiri, dan berani mengatakan \"tidak\" untuk melindungi nilai-nilai penting, sehingga kita dapat hidup lebih bahagia dan bermakna.', '2025-11-26 12:51:14', 'seni-bersikap.jpg'),
(11, 2, 'Filosofi Teras', 'Henry Manampiring', 'Penerbit Buku Kompas', 2018, 'Filosofi Teras karya Henry Manampiring berisi penerapan filsafat Stoikisme kuno untuk menghadapi tantangan hidup modern, terutama dalam mengelola emosi negatif. Buku ini mengajarkan cara mengembangkan ketahanan mental dengan fokus pada konsep Dikotomi Kendali (membedakan hal yang bisa dan tidak bisa dikendalikan), empat pilar kebajikan (kebijaksanaan, keberanian, keadilan, dan pengendalian diri), serta memperbaiki pola pikir. ', '2025-11-26 12:54:59', 'filosofi-teras.jpg'),
(12, 3, 'The Alpha Girl\'s Guide', 'Henry Manampiring', 'Gagas Media', 2015, 'The Alpha Girl\'s Guide adalah buku panduan bagi perempuan muda untuk mengembangkan diri menjadi sosok yang cerdas, mandiri, dan percaya diri, seperti \"perempuan alpha\". Buku ini membahas berbagai topik praktis melalui gaya penulisan yang ringan, humoris, dan blak-blakan, seperti cara memilih teman yang baik, mengelola hubungan asmara yang sehat, membangun karier profesional, hingga mengatasi masalah \"galau\". ', '2025-11-27 02:15:52', 'alpha-girls.jpg'),
(13, 3, 'The Alchemist ', 'Paulo Coelho', 'Gramedia Pustaka Utama', 1988, 'The Alchemist (Sang Alkemis) menceritakan tentang perjalanan Santiago, seorang anak gembala Andalusia, yang mencari harta karun terpendam di Mesir yang ia impikan. Dalam perjalanannya, ia belajar untuk mengikuti kata hati, mengenali tanda-tanda alam semesta, menghadapi berbagai tantangan, menemukan cinta, dan menyadari bahwa harta karun sejati bukanlah kekayaan materi, melainkan penemuan diri dan tujuan hidup.  ', '2025-11-26 16:33:05', 'alchemist.jpeg'),
(14, 3, 'Bicara Itu Ada Seninya', 'Oh Su Hyang', 'Bhuana Ilmu Populer', 2016, 'Bicara Itu Ada Seninya karya Oh Su Hyang mengajarkan bahwa seni berbicara melibatkan keterampilan komunikasi efektif, persuasi, dan negosiasi yang bisa dipelajari, bukan hanya bakat lahir. Buku ini berisi pengalaman pengembangan diri, teknik-teknik untuk berbicara dengan lebih percaya diri dan efektif, serta contoh nyata dari berbagai tokoh sukses. ', '2025-11-26 16:32:10', 'seni-berbicara.jpg'),
(15, 3, 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 'Atomic Habits karya James Clear tentang bagaimana perubahan kecil yang dilakukan secara konsisten dapat menghasilkan dampak besar, baik untuk membangun kebiasaan baik maupun menghentikan kebiasaan buruk. Buku ini menekankan pentingnya sistem (proses) daripada hanya fokus pada tujuan (goal), serta memberikan panduan praktis berdasarkan sains tentang cara menciptakan kebiasaan baru.  ', '2025-11-26 19:20:49', 'atomic.jpg'),
(16, 2, 'Madilog', 'Tan Malaka', 'Penerbit Widjaya', 1951, 'Madilog karya Tan Malaka adalah sebuah karya fundamental tentang filosofi materialisme, dialektika, dan logika yang bertujuan membekali para kader dan pemimpin revolusioner dengan landasan berpikir ilmiah untuk memperjuangkan kemerdekaan. Ditulis pada tahun 1942-1943, buku ini menawarkan jalan keluar dari pola pikir \"logika mistika\" yang irasional menuju cara berpikir berdasarkan ilmu pengetahuan dan nalar objektif. ', '2025-11-27 09:20:55', 'madilog.jpg'),
(17, 2, 'Terdidik', 'Tara Westover', 'Gramedia Pustaka Utama', 2021, 'Terdidik (Educated) adalah memoar karya Tara Westover yang menceritakan perjalanan hidupnya dari keluarga penganut survivalist Mormon di pegunungan Idaho yang terisolasi, hingga meraih gelar PhD di Universitas Cambridge. Buku ini menyoroti perjuangan Westover yang baru mengenyam pendidikan formal di usia 17 tahun, serta pencariannya untuk mendamaikan keinginan belajarnya dengan dunia keluarganya yang berbeda.', '2025-11-26 19:29:50', 'terdidik.jpg'),
(19, 7, 'B.J. Habibie: Sebuah Biografi', 'Fatimah Fayrus', 'Anak Hebat Indonesia', 2023, 'B.J. Habibie: Sebuah Biografi oleh Fatimah Fayrus mengupas perjalanan hidup BJ Habibie dari masa kecil, pendidikan dan karier di Jerman, kontribusinya di bidang kedirgantaraan, hingga kisah cintanya dengan Ainun. Buku ini menyajikan sisi-sisi inspiratif, penemuan-penemuan penting, penghargaan yang diraih, gaya kepemimpinannya, serta pandangannya bagi generasi mendatang. \r\n', '2025-11-26 19:50:45', 'bj-habibie.jpg'),
(20, 7, 'Raden Ajeng Kartini', 'Anom Whani Wicaksono', 'c-klik media ', 2018, 'Raden Ajeng Kartini ini menceritakan tentang kisah tokoh emansipasi perempuan yang tidak lain Raden Ajeng Kartini. Sebagai pionir perjuangan kaum perempuan, sosoknya begitu fenomenal.', '2025-11-26 19:55:10', 'kartini.jpg'),
(21, 3, 'The Psychology of Money', 'Morgan Housel', 'Penerbit Baca', 2021, 'The Psychology of Money karya Morgan Housel berfokus pada aspek psikologis pengelolaan uang, bukan hanya strategi finansial. Buku ini menggunakan 19 cerita pendek dari kisah nyata untuk mengajarkan bahwa perilaku, emosi, dan pola pikir sangat memengaruhi keputusan finansial dan kesuksesan. Housel menekankan pentingnya kesabaran, kerendahan hati, dan pemahaman tentang bagaimana \"cukup\" itu seperti apa untuk membangun kekayaan dan kebahagiaan sejati. ', '2025-11-27 09:22:38', 'psychology-money.jpg'),
(31, 7, 'Dunia Batin Buya Hamka', 'Dunia Batin Buya Hamka', 'Araska Publisher', 2020, 'Dunia Batin Buya Hamka oleh Muhammad Ghanoe mengupas kehidupan Buya Hamka, khususnya masa-masa sulitnya di penjara di bawah rezim Soekarno. Buku ini menyajikan catatan dan kisah dari balik penjara, yang menunjukkan keberanian, ketahanan intelektual, dan keteguhan semangat Hamka meski menghadapi tekanan, penyiksaan, dan ancaman. Buku ini memberikan wawasan tentang perjuangan, pemikiran, dan kontribusi Buya Hamka terhadap Islam dan bangsa Indonesia.', '2025-11-28 10:10:03', 'buya-hamka.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'fiksi', '2025-11-26 02:34:01'),
(2, 'non fiksi', '2025-11-28 04:50:59'),
(3, 'self improvement', '2025-11-28 10:13:37'),
(7, 'biografi', '2025-11-26 19:42:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`) VALUES
(3, 'rizkania hartika putri', 'rizkania@gmail.com', '$2y$10$/Pjw4Ri9yad/63lvwM6Av.bFaQz.JE5slOh/sMYdm/3dmryims7fq'),
(4, 'rin', 'rin@gmail.com', '$2y$10$DreBaHTVItZnSrkbgIfFTuxPsr30dvpIS/YbWQZHmggXJaA8aqwwS');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `fk_id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_id_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
