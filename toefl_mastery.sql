-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Jun 2026 pada 03.05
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
-- Database: `toefl_mastery`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `materials`
--

CREATE TABLE `materials` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `ppt_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `materials`
--

INSERT INTO `materials` (`id`, `title`, `category`, `content`, `video_url`, `image_path`, `created_at`) VALUES
(8, 'Module 8: Listening Comprehension', 'Listening', '<p>Listening involves short conversations, long discussions, and academic talks. Note-taking is a crucial skill.</p>', NULL, NULL, '2026-06-22 06:47:28'),
(9, 'Introduction to TOEFL', 'Introduction', 'MODULE 1: INTRODUCTION TO TOEFL\r\n1.1 What is TOEFL?\r\n\r\nTOEFL stands for Test of English as a Foreign Language. TOEFL adalah tes yang digunakan untuk mengukur kemampuan bahasa Inggris seseorang, terutama bagi penutur non-native English.\r\n\r\nTes ini biasanya digunakan untuk:\r\n\r\nMasuk universitas luar negeri\r\nSyarat beasiswa\r\nSyarat kerja\r\nSyarat kelulusan kampus tertentu\r\n\r\nTOEFL menguji kemampuan dalam 4 aspek utama:\r\n\r\nListening\r\nStructure / Grammar\r\nReading\r\nWriting / Speaking (untuk TOEFL iBT)\r\n1.2 Types of TOEFL\r\n\r\nAda beberapa jenis TOEFL:\r\n\r\n1. TOEFL PBT (Paper Based Test)\r\n\r\nTes versi kertas.\r\n\r\nSections:\r\n\r\nListening Comprehension\r\nStructure and Written Expression\r\nReading Comprehension\r\n\r\nScore:\r\n\r\n310 – 677\r\n2. TOEFL CBT (Computer Based Test)\r\n\r\nVersi komputer.\r\n\r\nSections:\r\n\r\nListening\r\nStructure\r\nReading\r\nWriting\r\n\r\nScore:\r\n\r\n0 – 300\r\n3. TOEFL iBT (Internet Based Test)\r\n\r\nVersi terbaru dan paling umum.\r\n\r\nSections:\r\n\r\nReading\r\nListening\r\nSpeaking\r\nWriting\r\n\r\nScore:\r\n\r\n0 – 120\r\n1.3 TOEFL PBT Structure\r\n\r\nUntuk silabus kamu, fokusnya lebih ke TOEFL PBT/Prediction Test.\r\n\r\nBagian-bagiannya:\r\n\r\nSection	Number of Questions	Time\r\nListening	50	35 min\r\nStructure & Written Expression	40	25 min\r\nReading	50	55 min\r\n\r\nTotal:\r\n\r\n140 questions\r\n±115 minutes\r\n1.4 Listening Section\r\n\r\nBagian listening menguji kemampuan mendengar percakapan bahasa Inggris.\r\n\r\nTerdiri dari:\r\n\r\nPart A: Short Conversations\r\nPercakapan pendek\r\n30 soal\r\nPart B: Long Conversations\r\nPercakapan panjang\r\n8 soal\r\nPart C: Talks\r\nMonolog / lecture\r\n12 soal\r\n\r\nContoh:\r\n\r\nAudio:\r\nMan: Did you finish the report?\r\nWoman: I was about to, but my laptop crashed.\r\n\r\nQuestion: What does the woman mean?\r\n\r\nA. She completed the report\r\nB. Her laptop is broken\r\nC. She submitted the report\r\nD. She ignored the report\r\n\r\nAnswer: B\r\n\r\nTips Listening\r\nFokus pada speaker terakhir\r\nDengarkan keywords\r\nPerhatikan idioms\r\nJangan panik jika ada kata tidak diketahui\r\n1.5 Structure Section\r\n\r\nBagian ini menguji grammar.\r\n\r\nContoh:\r\n\r\nThe teacher ____ explaining the lesson.\r\n\r\nA. is\r\nB. are\r\nC. am\r\nD. be\r\n\r\nAnswer: A\r\n\r\nKarena subject singular → teacher → pakai is.\r\n\r\nTopics in Structure\r\n\r\nMateri yang sering keluar:\r\n\r\nNouns\r\nVerbs\r\nSubject Verb Agreement\r\nConnectors\r\nClauses\r\nParticiples\r\nComparisons\r\nParallel Structure\r\n1.6 Written Expression\r\n\r\nBagian ini mencari error grammar.\r\n\r\nExample:\r\n\r\nThe students (A) is (B) studying (C) for exams (D).\r\n\r\nError = B\r\n\r\nSeharusnya:\r\nstudents → plural → are\r\n\r\n1.7 Reading Section\r\n\r\nMengukur kemampuan membaca dan memahami teks.\r\n\r\nQuestion types:\r\n\r\nMain idea\r\nVocabulary\r\nReference\r\nDetail information\r\nInference\r\n\r\nExample:\r\n\r\nPassage:\r\nThe Amazon rainforest is home to millions of species.\r\n\r\nQuestion:\r\nWhat is the main idea?\r\n\r\nA. The Amazon is dangerous\r\nB. The Amazon contains many species\r\nC. The Amazon is small\r\nD. The Amazon is polluted\r\n\r\nAnswer: B\r\n\r\n1.8 TOEFL Scoring\r\n\r\nSkor dihitung berdasarkan jumlah benar.\r\n\r\nRough interpretation:\r\n\r\nScore	Level\r\n310–420	Beginner\r\n420–480	Intermediate\r\n480–520	Good\r\n520–600	Very Good\r\n600+	Excellent\r\n1.9 Common TOEFL Problems\r\n\r\nMasalah umum mahasiswa:\r\n\r\nListening\r\nSpeaker terlalu cepat\r\nTidak paham accent\r\nStructure\r\nLemah grammar dasar\r\nReading\r\nVocabulary kurang\r\n1.10 Strategies to Improve TOEFL Score\r\nListening\r\nSering dengar podcast English\r\nNonton film tanpa subtitle Indonesia\r\nStructure\r\nBelajar grammar setiap hari\r\nReading\r\nBaca artikel English rutin\r\n1.11 Practice Questions\r\nQuestion 1\r\n\r\nShe ____ to campus every day.\r\n\r\nA. go\r\nB. goes\r\nC. going\r\nD. gone\r\n\r\nAnswer: B\r\n\r\nQuestion 2\r\n\r\nThe books ____ on the table.\r\n\r\nA. is\r\nB. are\r\nC. was\r\nD. be\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\nWhat does TOEFL stand for?\r\n\r\nA. Test of Foreign Language\r\nB. Test of English as Foreign Language\r\nC. Test of English as a Foreign Language\r\nD. Test English Foreign Language\r\n\r\nAnswer: C\r\n\r\n1.12 Summary Module 1\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan:\r\n\r\n✓ Memahami apa itu TOEFL\r\n✓ Mengetahui jenis TOEFL\r\n✓ Mengenal section TOEFL\r\n✓ Mengetahui sistem scoring\r\n✓ Mengetahui strategi dasar mengerjakan TOEFL', NULL, NULL, '2026-06-22 09:17:02'),
(10, 'MODULE 2: STRUCTURE PART 1 – NOUNS', 'Structure', 'MODULE 2: STRUCTURE PART 1 – NOUNS\r\n2.1 Definition of Nouns\r\n\r\nNoun adalah kata yang digunakan untuk menamai:\r\n\r\nPerson (orang)\r\nPlace (tempat)\r\nThing (benda)\r\nIdea (ide/konsep)\r\n\r\nExamples:\r\n\r\nType	Examples\r\nPerson	teacher, doctor, student\r\nPlace	school, hospital, city\r\nThing	table, phone, computer\r\nIdea	happiness, freedom, love\r\n\r\nContoh dalam kalimat:\r\n\r\nThe student studies hard.\r\nMy computer is broken.\r\nHappiness is important.\r\n2.2 Why Nouns Important in TOEFL?\r\n\r\nDalam TOEFL Structure, noun sering muncul di soal:\r\n\r\nMissing subject\r\nMissing object\r\nCountable vs uncountable nouns\r\nSingular vs plural nouns\r\nNoun forms\r\n\r\nContoh:\r\n\r\nThe ______ is very expensive.\r\n\r\nA. computers\r\nB. computer\r\nC. computing\r\nD. computed\r\n\r\nAnswer: B\r\n\r\nKarena setelah “The” butuh noun singular.\r\n\r\n2.3 Types of Nouns\r\n\r\nAda beberapa jenis noun.\r\n\r\n1. Common Nouns\r\n\r\nNama umum.\r\n\r\nExamples:\r\n\r\nteacher\r\ncity\r\nschool\r\n\r\nExample:\r\nThe teacher is teaching.\r\n\r\n2. Proper Nouns\r\n\r\nNama khusus.\r\n\r\nExamples:\r\n\r\nIndonesia\r\nJakarta\r\nJohn\r\n\r\nExample:\r\nJohn lives in Jakarta.\r\n\r\nCatatan:\r\nProper noun huruf pertama kapital.\r\n\r\n3. Concrete Nouns\r\n\r\nBisa dilihat/disentuh.\r\n\r\nExamples:\r\n\r\nchair\r\ntable\r\nlaptop\r\n4. Abstract Nouns\r\n\r\nTidak bisa disentuh.\r\n\r\nExamples:\r\n\r\nlove\r\nhonesty\r\nfreedom\r\n2.4 Singular and Plural Nouns\r\nSingular\r\n\r\nSatu benda.\r\n\r\nExamples:\r\n\r\nbook\r\npen\r\nstudent\r\nPlural\r\n\r\nLebih dari satu.\r\n\r\nBiasanya tambah -s / -es\r\n\r\nExamples:\r\n\r\nbooks\r\npens\r\nstudents\r\n\r\nRules:\r\n\r\nAdd -s\r\nbook → books\r\ncat → cats\r\nAdd -es\r\nbox → boxes\r\nclass → classes\r\nChange y → ies\r\ncity → cities\r\nbaby → babies\r\n\r\nIrregular nouns:\r\n\r\nSingular	Plural\r\nman	men\r\nwoman	women\r\nchild	children\r\nfoot	feet\r\ntooth	teeth\r\n\r\nExamples:\r\n\r\nOne child\r\nTwo children\r\n2.5 Countable Nouns\r\n\r\nBisa dihitung.\r\n\r\nExamples:\r\n\r\napple\r\nchair\r\nstudent\r\n\r\nExamples:\r\n\r\none apple\r\ntwo apples\r\nmany students\r\n\r\nWords used:\r\n\r\nmany\r\nseveral\r\nfew\r\n\r\nExample:\r\nMany students study English.\r\n\r\n2.6 Uncountable Nouns\r\n\r\nTidak bisa dihitung satuan biasa.\r\n\r\nExamples:\r\n\r\nwater\r\nsugar\r\nrice\r\nmoney\r\ninformation\r\nadvice\r\n\r\nIncorrect:\r\n❌ an information\r\n❌ two advices\r\n\r\nCorrect:\r\n✔ some information\r\n✔ much advice\r\n\r\nWords used:\r\n\r\nmuch\r\nlittle\r\na little\r\n\r\nExamples:\r\n\r\nmuch water\r\nlittle money\r\n2.7 Common TOEFL Errors with Nouns\r\nError 1: Singular-Plural Mistake\r\n\r\nIncorrect:\r\nShe has many book.\r\n\r\nCorrect:\r\nShe has many books.\r\n\r\nError 2: Countable-Uncountable Confusion\r\n\r\nIncorrect:\r\nHe gave me many informations.\r\n\r\nCorrect:\r\nHe gave me much information.\r\n\r\nError 3: Missing Noun\r\n\r\nIncorrect:\r\nThe is expensive.\r\n\r\nSalah karena tidak ada noun.\r\n\r\nCorrect:\r\nThe car is expensive.\r\n\r\n2.8 Noun Position in Sentence\r\n\r\nNoun bisa jadi:\r\n\r\nSubject\r\n\r\nThe student studies English.\r\n\r\nSubject = student\r\n\r\nObject\r\n\r\nShe reads a book.\r\n\r\nObject = book\r\n\r\nObject of Preposition\r\n\r\nThe pen is on the table.\r\n\r\nObject preposition = table\r\n\r\n2.9 Noun Phrases\r\n\r\nNoun phrase = kelompok kata dengan noun sebagai inti.\r\n\r\nExamples:\r\n\r\nthe smart student\r\na beautiful city\r\nthe large building\r\n\r\nExample sentence:\r\nThe smart student passed the exam.\r\n\r\nNoun = student\r\n\r\nPattern:\r\n\r\nArticle + Adjective + Noun\r\n\r\nExamples:\r\n\r\na big house\r\nthe new laptop\r\nan expensive phone\r\n2.10 Nouns and Articles\r\n\r\nArticles:\r\n\r\na\r\nan\r\nthe\r\n\r\nExamples:\r\n\r\na cat\r\nan apple\r\nthe teacher\r\n\r\nRules:\r\n\r\nUse a before consonant sound:\r\n\r\na book\r\n\r\nUse an before vowel sound:\r\n\r\nan orange\r\n2.11 Noun Forms\r\n\r\nVerb bisa berubah jadi noun.\r\n\r\nExamples:\r\n\r\nVerb	Noun\r\ndecide	decision\r\ninform	information\r\ndiscuss	discussion\r\ndevelop	development\r\n\r\nExample:\r\n\r\nVerb:\r\nThey discuss the issue.\r\n\r\nNoun:\r\nThe discussion was useful.\r\n\r\n2.12 TOEFL Strategies for Noun Questions\r\n\r\nSaat mengerjakan soal TOEFL:\r\n\r\nStep 1\r\n\r\nCari subject dan verb.\r\n\r\nStep 2\r\n\r\nCek apakah noun hilang.\r\n\r\nStep 3\r\n\r\nCek singular/plural.\r\n\r\nStep 4\r\n\r\nCek countable/uncountable.\r\n\r\n2.13 Practice Questions\r\nQuestion 1\r\n\r\nThe ______ is reading a book.\r\n\r\nA. student\r\nB. study\r\nC. studying\r\nD. studied\r\n\r\nAnswer: A\r\n\r\nQuestion 2\r\n\r\nShe bought many ______.\r\n\r\nA. furniture\r\nB. chair\r\nC. chairs\r\nD. informations\r\n\r\nAnswer: C\r\n\r\nQuestion 3\r\n\r\nWe need more ______.\r\n\r\nA. informations\r\nB. information\r\nC. inform\r\nD. informed\r\n\r\nAnswer: B\r\n\r\nQuestion 4\r\n\r\nThe ______ are playing outside.\r\n\r\nA. child\r\nB. childs\r\nC. children\r\nD. childes\r\n\r\nAnswer: C\r\n\r\nQuestion 5\r\n\r\nHe bought an ______.\r\n\r\nA. book\r\nB. apple\r\nC. car\r\nD. pen\r\n\r\nAnswer: B\r\n\r\n2.14 Mini TOEFL Exercise\r\n\r\nChoose the correct answer.\r\n\r\nThe ______ works in a hospital.\r\nA. doctor\r\nB. doctors\r\nC. doctoring\r\nD. doctored\r\n\r\nAnswer: A\r\n\r\nShe gave me useful ______.\r\nA. advices\r\nB. advice\r\nC. advising\r\nD. advised\r\n\r\nAnswer: B\r\n\r\nThe ______ are in the classroom.\r\nA. student\r\nB. students\r\nC. studying\r\nD. study\r\n\r\nAnswer: B\r\n\r\n2.15 Summary Module 2\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan mampu:\r\n\r\n✓ Memahami noun\r\n✓ Mengetahui jenis noun\r\n✓ Memahami singular/plural\r\n✓ Memahami countable & uncountable noun\r\n✓ Mengerjakan soal TOEFL tentang nouns', NULL, NULL, '2026-06-22 09:18:49'),
(11, 'MODULE 3: STRUCTURE PART 2 – CONNECTORS', 'Structure', 'MODULE 3: STRUCTURE PART 2 – CONNECTORS\r\n3.1 Definition of Connectors\r\n\r\nConnector adalah kata yang digunakan untuk menghubungkan:\r\n\r\nword dengan word\r\nphrase dengan phrase\r\nclause dengan clause\r\n\r\nTujuannya agar kalimat menjadi jelas dan hubungan antar ide terlihat.\r\n\r\nExamples:\r\n\r\nand\r\nbut\r\nbecause\r\nalthough\r\nsince\r\nwhile\r\nwhen\r\n3.2 Why Connectors Important in TOEFL?\r\n\r\nDalam TOEFL, soal connector biasanya menguji:\r\n\r\nMissing connector\r\nConnector yang salah\r\nHubungan logis antar clause\r\n\r\nExample:\r\n\r\nI stayed home ______ it was raining.\r\n\r\nA. because\r\nB. but\r\nC. and\r\nD. or\r\n\r\nAnswer: A\r\n\r\n3.3 Clause and Connector\r\n\r\nSebelum belajar connector, harus paham clause.\r\n\r\nClause = Subject + Verb\r\n\r\nExamples:\r\n\r\nShe studies\r\nHe works\r\nThey are playing\r\n\r\nContoh:\r\nBecause she was sick, she stayed home.\r\n\r\nClause:\r\n\r\nshe was sick\r\nshe stayed home\r\n\r\nConnector:\r\n\r\nbecause\r\n3.4 Types of Connectors\r\n\r\nSecara umum ada 3 jenis:\r\n\r\nCoordinating Connectors\r\nSubordinating Connectors\r\nPaired Connectors\r\nPART 1 — COORDINATING CONNECTORS\r\n\r\nMenghubungkan dua ide setara.\r\n\r\nConnector:\r\n\r\nand\r\nbut\r\nor\r\nso\r\nyet\r\n\r\nFormula:\r\n\r\nClause + connector + clause\r\n\r\nExample:\r\nShe studied hard, and she passed the exam.\r\n\r\nAND\r\n\r\nMenambahkan informasi.\r\n\r\nExample:\r\nJohn studies English, and Maria studies math.\r\n\r\nBUT\r\n\r\nMenunjukkan pertentangan.\r\n\r\nExample:\r\nShe is smart, but she is lazy.\r\n\r\nOR\r\n\r\nPilihan.\r\n\r\nExample:\r\nYou can stay here, or you can leave.\r\n\r\nSO\r\n\r\nHasil.\r\n\r\nExample:\r\nIt rained, so we stayed inside.\r\n\r\nTOEFL Trick\r\n\r\nKalau ada 2 clause lengkap, biasanya butuh connector.\r\n\r\nExample:\r\nShe studied hard ______ she passed.\r\n\r\nA. because\r\nB. so\r\nC. despite\r\nD. during\r\n\r\nAnswer: B\r\n\r\nPART 2 — SUBORDINATING CONNECTORS\r\n\r\nMenghubungkan independent clause dengan dependent clause.\r\n\r\nExamples:\r\n\r\nbecause\r\nsince\r\nalthough\r\nwhile\r\nwhen\r\nbefore\r\nafter\r\nif\r\nunless\r\nBECAUSE\r\n\r\nMenyatakan sebab.\r\n\r\nExample:\r\nI stayed home because I was tired.\r\n\r\nSINCE\r\n\r\nBisa berarti sebab atau waktu.\r\n\r\nExample:\r\nSince it was late, we left.\r\n\r\nALTHOUGH\r\n\r\nKontras.\r\n\r\nExample:\r\nAlthough he is rich, he is unhappy.\r\n\r\nWHILE\r\n\r\nSaat / kontras.\r\n\r\nExample:\r\nShe cooked while he cleaned.\r\n\r\nWHEN\r\n\r\nWaktu.\r\n\r\nExample:\r\nCall me when you arrive.\r\n\r\nBEFORE\r\n\r\nSebelum.\r\n\r\nExample:\r\nFinish your homework before you sleep.\r\n\r\nAFTER\r\n\r\nSesudah.\r\n\r\nExample:\r\nAfter he ate, he slept.\r\n\r\nIF\r\n\r\nKondisi.\r\n\r\nExample:\r\nIf it rains, we will stay home.\r\n\r\nUNLESS\r\n\r\nJika tidak.\r\n\r\nExample:\r\nI will go unless it rains.\r\n\r\n3.5 Common TOEFL Errors with Connectors\r\nError 1: Missing Connector\r\n\r\nIncorrect:\r\nShe was tired, she continued working.\r\n\r\nSalah karena ada 2 clause tanpa connector.\r\n\r\nCorrect:\r\nShe was tired, but she continued working.\r\n\r\nError 2: Extra Connector\r\n\r\nIncorrect:\r\nBecause she was sick, so she stayed home.\r\n\r\nSalah karena double connector.\r\n\r\nCorrect:\r\nBecause she was sick, she stayed home.\r\n\r\nOR\r\n\r\nShe was sick, so she stayed home.\r\n\r\nError 3: Wrong Connector\r\n\r\nIncorrect:\r\nI stayed home although it was raining heavily.\r\n\r\n(Kalau maksud sebab, harus because)\r\n\r\nCorrect:\r\nI stayed home because it was raining heavily.\r\n\r\nPART 3 — PAIRED CONNECTORS\r\n\r\nConnector berpasangan.\r\n\r\nExamples:\r\n\r\nboth ... and\r\neither ... or\r\nneither ... nor\r\nnot only ... but also\r\nBOTH ... AND\r\n\r\nExample:\r\nShe is both smart and diligent.\r\n\r\nEITHER ... OR\r\n\r\nExample:\r\nYou can either stay or leave.\r\n\r\nNEITHER ... NOR\r\n\r\nExample:\r\nNeither John nor Mike came.\r\n\r\nNOT ONLY ... BUT ALSO\r\n\r\nExample:\r\nShe is not only smart but also hardworking.\r\n\r\n3.6 Connector Patterns in TOEFL\r\n\r\nPattern 1:\r\nClause + connector + clause\r\n\r\nExample:\r\nShe slept because she was tired.\r\n\r\nPattern 2:\r\nConnector + clause + clause\r\n\r\nExample:\r\nBecause she was tired, she slept.\r\n\r\n3.7 TOEFL Strategies for Connector Questions\r\nStep 1\r\n\r\nCari subject dan verb.\r\n\r\nStep 2\r\n\r\nHitung jumlah clause.\r\n\r\nStep 3\r\n\r\nKalau ada 2 clause → cek connector.\r\n\r\nStep 4\r\n\r\nPilih connector berdasarkan hubungan makna.\r\n\r\n3.8 Practice Questions\r\nQuestion 1\r\n\r\nShe stayed home ______ she was sick.\r\n\r\nA. because\r\nB. but\r\nC. and\r\nD. or\r\n\r\nAnswer: A\r\n\r\nQuestion 2\r\n\r\nHe is poor ______ happy.\r\n\r\nA. because\r\nB. but\r\nC. if\r\nD. when\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\n______ it rains, we will stay inside.\r\n\r\nA. If\r\nB. But\r\nC. And\r\nD. So\r\n\r\nAnswer: A\r\n\r\nQuestion 4\r\n\r\nI studied hard, ______ I passed.\r\n\r\nA. so\r\nB. because\r\nC. while\r\nD. although\r\n\r\nAnswer: A\r\n\r\nQuestion 5\r\n\r\nShe is ______ intelligent but also hardworking.\r\n\r\nA. both\r\nB. neither\r\nC. not only\r\nD. either\r\n\r\nAnswer: C\r\n\r\n3.9 Mini TOEFL Exercise\r\n\r\nChoose the correct answer.\r\n\r\nHe stayed home ______ he was tired.\r\nA. because\r\nB. but\r\nC. so\r\nD. and\r\n\r\nAnswer: A\r\n\r\nShe is rich ______ unhappy.\r\nA. because\r\nB. but\r\nC. so\r\nD. if\r\n\r\nAnswer: B\r\n\r\n______ it rains, cancel the event.\r\nA. If\r\nB. But\r\nC. And\r\nD. Yet\r\n\r\nAnswer: A\r\n\r\nShe studied hard, ______ she passed.\r\nA. because\r\nB. so\r\nC. but\r\nD. while\r\n\r\nAnswer: B\r\n\r\n3.10 Summary Module 3\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan mampu:\r\n\r\n✓ Memahami connector\r\n✓ Mengenali clause\r\n✓ Memahami coordinating connectors\r\n✓ Memahami subordinating connectors\r\n✓ Memahami paired connectors\r\n✓ Mengerjakan soal TOEFL tentang connectors', NULL, NULL, '2026-06-22 09:20:04'),
(12, 'MODULE 4: WRITTEN EXPRESSION 1 – AGREEMENT', 'Written Expression', 'MODULE 4: WRITTEN EXPRESSION 1 – AGREEMENT\r\n4.1 Definition of Agreement\r\n\r\nAgreement adalah kesesuaian antara unsur-unsur dalam kalimat, terutama antara:\r\n\r\nSubject dan Verb\r\nPronoun dan Antecedent\r\nNoun dan Determiner\r\n\r\nYang paling sering keluar di TOEFL adalah Subject-Verb Agreement.\r\n\r\n4.2 Subject-Verb Agreement\r\n\r\nVerb harus sesuai dengan subject.\r\n\r\nExamples:\r\n\r\nShe works every day.\r\nThey work every day.\r\n\r\nPerhatikan:\r\n\r\nSingular subject → singular verb\r\nPlural subject → plural verb\r\n\r\n4.3 Singular Subject\r\n\r\nSubject tunggal memakai verb singular.\r\n\r\nExamples:\r\n\r\nHe works.\r\nShe studies.\r\nThe teacher teaches.\r\n\r\nExample:\r\nThe student studies every night.\r\n\r\nSubject = student (singular)\r\nVerb = studies (singular)\r\n\r\n4.4 Plural Subject\r\n\r\nSubject jamak memakai verb plural.\r\n\r\nExamples:\r\n\r\nThey study.\r\nStudents work hard.\r\nThe teachers teach English.\r\n\r\nExample:\r\nThe students study every night.\r\n\r\nSubject = students (plural)\r\nVerb = study (plural)\r\n\r\n4.5 Common Agreement Rules\r\nRule 1: Subject before Verb\r\n\r\nExample:\r\nThe boy plays football.\r\n\r\nboy = singular\r\nplays = singular\r\n\r\nRule 2: Two Subjects with AND = Plural\r\n\r\nExample:\r\nJohn and Mike are friends.\r\n\r\nSubject:\r\nJohn + Mike = plural\r\n\r\nVerb:\r\nare\r\n\r\nExample:\r\nTom and Jerry work together.\r\n\r\nRule 3: Singular Subjects with OR/NOR\r\n\r\nBiasanya mengikuti subject terdekat.\r\n\r\nExample:\r\nEither John or Mike is coming.\r\n\r\nExample:\r\nEither the students or the teacher is coming.\r\n\r\nDekat verb = teacher (singular)\r\n\r\nExample:\r\nEither the teacher or the students are coming.\r\n\r\nDekat verb = students (plural)\r\n\r\n4.6 Prepositional Phrase Trick\r\n\r\nTOEFL sering menjebak dengan phrase di tengah.\r\n\r\nExample:\r\nThe key to the rooms is missing.\r\n\r\nSubject asli = key\r\nBukan = rooms\r\n\r\nKey = singular\r\nVerb = is\r\n\r\nExample:\r\nThe students in the class are studying.\r\n\r\nSubject asli = students\r\nBukan = class\r\n\r\nStudents = plural\r\nVerb = are\r\n\r\n4.7 Indefinite Pronouns\r\n\r\nWords:\r\n\r\neveryone\r\neverybody\r\nsomeone\r\nsomebody\r\nnobody\r\neach\r\nevery\r\n\r\nSemua dianggap singular.\r\n\r\nExamples:\r\nEveryone is ready.\r\nEach student has a book.\r\n\r\nIncorrect:\r\nEveryone are ready.\r\n\r\nCorrect:\r\nEveryone is ready.\r\n\r\n4.8 Collective Nouns\r\n\r\nWords:\r\n\r\nteam\r\nfamily\r\ncommittee\r\ngroup\r\n\r\nBiasanya singular.\r\n\r\nExamples:\r\nThe team is winning.\r\nThe family lives here.\r\n\r\n4.9 Common TOEFL Errors in Agreement\r\nError 1: Singular Subject + Plural Verb\r\n\r\nIncorrect:\r\nThe teacher teach English.\r\n\r\nCorrect:\r\nThe teacher teaches English.\r\n\r\nError 2: Plural Subject + Singular Verb\r\n\r\nIncorrect:\r\nThe students studies hard.\r\n\r\nCorrect:\r\nThe students study hard.\r\n\r\nError 3: Wrong Verb with Compound Subject\r\n\r\nIncorrect:\r\nJohn and Mike is here.\r\n\r\nCorrect:\r\nJohn and Mike are here.\r\n\r\n4.10 Pronoun Agreement\r\n\r\nPronoun harus cocok dengan noun.\r\n\r\nIncorrect:\r\nEvery student must bring their book.\r\n\r\n(Dalam grammar TOEFL klasik sering dianggap salah)\r\n\r\nCorrect:\r\nEvery student must bring his or her book.\r\n\r\nExamples:\r\nThe girl lost her bag.\r\nThe boys brought their books.\r\n\r\n4.11 Agreement with There is / There are\r\n\r\nVerb mengikuti noun setelahnya.\r\n\r\nExample:\r\nThere is a book on the table.\r\n\r\nSingular → is\r\n\r\nExample:\r\nThere are many books on the table.\r\n\r\nPlural → are\r\n\r\n4.12 TOEFL Strategies for Agreement Questions\r\nStep 1\r\n\r\nCari verb.\r\n\r\nStep 2\r\n\r\nCari subject asli.\r\n\r\nStep 3\r\n\r\nAbaikan phrase pengganggu.\r\n\r\nStep 4\r\n\r\nCocokkan singular/plural.\r\n\r\n4.13 Practice Questions\r\nQuestion 1\r\n\r\nThe teacher ______ English.\r\n\r\nA. teach\r\nB. teaches\r\nC. teaching\r\nD. taught\r\n\r\nAnswer: B\r\n\r\nQuestion 2\r\n\r\nThe students ______ in class.\r\n\r\nA. is\r\nB. are\r\nC. was\r\nD. be\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\nEveryone ______ ready.\r\n\r\nA. are\r\nB. were\r\nC. is\r\nD. be\r\n\r\nAnswer: C\r\n\r\nQuestion 4\r\n\r\nJohn and Mike ______ friends.\r\n\r\nA. is\r\nB. are\r\nC. was\r\nD. be\r\n\r\nAnswer: B\r\n\r\nQuestion 5\r\n\r\nThere ______ many books on the table.\r\n\r\nA. is\r\nB. are\r\nC. was\r\nD. be\r\n\r\nAnswer: B\r\n\r\n4.14 Error Identification Practice\r\n\r\nPilih bagian yang salah.\r\n\r\nThe teacher\r\n(A) teaches\r\n(B) the students\r\n(C) every day\r\n(D) carefully\r\n\r\nJawaban: Tidak ada error.\r\n\r\nThe students\r\n(A) studies\r\n(B) English\r\n(C) every\r\n(D) morning\r\n\r\nError = A\r\n\r\nHarus:\r\nstudy\r\n\r\nEveryone\r\n(A) are\r\n(B) ready\r\n(C) for\r\n(D) class\r\n\r\nError = A\r\n\r\nHarus:\r\nis\r\n\r\nJohn and Mike\r\n(A) is\r\n(B) studying\r\n(C) in\r\n(D) class\r\n\r\nError = A\r\n\r\nHarus:\r\nare\r\n\r\n4.15 Mini TOEFL Exercise\r\nThe boy ______ playing outside.\r\nA. is\r\nB. are\r\nC. were\r\nD. be\r\n\r\nAnswer: A\r\n\r\nThe girls ______ happy.\r\nA. is\r\nB. are\r\nC. was\r\nD. be\r\n\r\nAnswer: B\r\n\r\nEach student ______ a book.\r\nA. have\r\nB. has\r\nC. having\r\nD. had\r\n\r\nAnswer: B\r\n\r\n4.16 Summary Module 4\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan mampu:\r\n\r\n✓ Memahami agreement\r\n✓ Menguasai subject-verb agreement\r\n✓ Mengenali TOEFL traps\r\n✓ Mengerjakan error identification dengan benar', NULL, NULL, '2026-06-22 09:21:16'),
(13, 'MODULE 5: WRITTEN EXPRESSION 2 – PARTICIPLES', 'Written Expression', 'MODULE 5: WRITTEN EXPRESSION 2 – PARTICIPLES\r\n5.1 Definition of Participles\r\n\r\nParticiple adalah bentuk verb yang digunakan sebagai:\r\n\r\nadjective\r\nbagian dari verb tense\r\nreduced clause\r\n\r\nAda 2 jenis utama:\r\n\r\nPresent Participle (V-ing)\r\nPast Participle (V3)\r\n\r\nExamples:\r\n\r\nboring\r\ninteresting\r\nbroken\r\nwritten\r\n5.2 Present Participle\r\n\r\nBentuk:\r\nVerb + ing\r\n\r\nExamples:\r\n\r\nstudy → studying\r\nwork → working\r\nread → reading\r\n\r\nPresent participle sering digunakan untuk adjective aktif.\r\n\r\nArtinya: sesuatu yang menyebabkan perasaan.\r\n\r\nExample:\r\nThe movie is interesting.\r\n\r\nArtinya:\r\nFilmnya menarik.\r\n\r\nMovie menyebabkan rasa tertarik.\r\n\r\nExamples:\r\n\r\nexciting game\r\nboring class\r\nconfusing question\r\n\r\nSentence:\r\nThe lecture is boring.\r\n\r\n5.3 Past Participle\r\n\r\nBentuk:\r\nVerb 3\r\n\r\nExamples:\r\n\r\nwrite → written\r\nbreak → broken\r\nconfuse → confused\r\n\r\nPast participle biasanya adjective pasif.\r\n\r\nArtinya: sesuatu yang menerima efek.\r\n\r\nExample:\r\nI am interested.\r\n\r\nSaya merasa tertarik.\r\n\r\nExamples:\r\n\r\nconfused student\r\nbroken chair\r\nwritten report\r\n\r\nSentence:\r\nThe student is confused.\r\n\r\n5.4 Present vs Past Participle\r\n\r\nIni bagian paling penting.\r\n\r\nExample:\r\n\r\nThe movie is boring.\r\nI am bored.\r\n\r\nMovie → menyebabkan bosan → boring\r\nI → merasakan bosan → bored\r\n\r\nExamples:\r\n\r\nThe lesson is confusing.\r\nThe students are confused.\r\n\r\nThe game is exciting.\r\nThe players are excited.\r\n\r\nRule:\r\n\r\nCause = Present Participle\r\nFeeling/Receiver = Past Participle\r\n\r\n5.5 Participles as Adjectives\r\n\r\nPresent participle dan past participle bisa jadi adjective.\r\n\r\nExamples:\r\n\r\nPresent participle:\r\n\r\ninteresting story\r\nboring lecture\r\n\r\nPast participle:\r\n\r\nbroken window\r\ntired worker\r\n\r\nExamples in sentences:\r\n\r\nThe crying baby needs milk.\r\nThe broken glass is dangerous.\r\n\r\n5.6 Participles in Continuous Tense\r\n\r\nPresent participle dipakai di continuous tense.\r\n\r\nPattern:\r\nBe + V-ing\r\n\r\nExamples:\r\n\r\nShe is studying.\r\nThey are playing.\r\nHe was sleeping.\r\n\r\nExample:\r\nThe students are studying TOEFL.\r\n\r\n5.7 Participles in Perfect Tense / Passive Voice\r\n\r\nPast participle dipakai di:\r\n\r\nPerfect tense\r\nPassive voice\r\n\r\nExamples:\r\n\r\nPerfect:\r\nShe has finished her work.\r\n\r\nPassive:\r\nThe work was completed.\r\n\r\nExamples:\r\nThe letter has been written.\r\nThe house was built last year.\r\n\r\n5.8 Reduced Clauses\r\n\r\nTOEFL sering menguji participle di reduced clauses.\r\n\r\nExample full clause:\r\nThe man who is sitting there is my teacher.\r\n\r\nReduced:\r\nThe man sitting there is my teacher.\r\n\r\nExample:\r\nThe car parked outside is mine.\r\n\r\nFull:\r\nThe car that is parked outside is mine.\r\n\r\nReduced:\r\nThe car parked outside is mine.\r\n\r\n5.9 Common TOEFL Errors with Participles\r\nError 1: Wrong Participle\r\n\r\nIncorrect:\r\nI am boring.\r\n\r\nSalah.\r\n\r\nCorrect:\r\nI am bored.\r\n\r\nError 2: Wrong Adjective Form\r\n\r\nIncorrect:\r\nThe class is bored.\r\n\r\nSalah jika maksud kelas membosankan.\r\n\r\nCorrect:\r\nThe class is boring.\r\n\r\nError 3: Wrong Verb Form\r\n\r\nIncorrect:\r\nThe students are study.\r\n\r\nCorrect:\r\nThe students are studying.\r\n\r\n5.10 TOEFL Traps\r\n\r\nTrap 1:\r\nConfuse cause vs feeling.\r\n\r\nExample:\r\nThe lecture was very bored.\r\n\r\nWrong.\r\n\r\nCorrect:\r\nThe lecture was very boring.\r\n\r\nTrap 2:\r\nConfuse V-ing and V3.\r\n\r\nExample:\r\nThe broken chair is old.\r\n\r\nBroken = adjective\r\n\r\n5.11 TOEFL Strategies for Participle Questions\r\nStep 1\r\n\r\nCari apakah kata berfungsi sebagai adjective atau verb.\r\n\r\nStep 2\r\n\r\nTentukan active atau passive meaning.\r\n\r\nStep 3\r\n\r\nPilih V-ing atau V3.\r\n\r\n5.12 Practice Questions\r\nQuestion 1\r\n\r\nThe movie is very ______.\r\n\r\nA. bored\r\nB. boring\r\nC. bore\r\nD. boredom\r\n\r\nAnswer: B\r\n\r\nQuestion 2\r\n\r\nThe students are ______.\r\n\r\nA. confusing\r\nB. confuse\r\nC. confused\r\nD. confusion\r\n\r\nAnswer: C\r\n\r\nQuestion 3\r\n\r\nThe baby is ______.\r\n\r\nA. crying\r\nB. cried\r\nC. cry\r\nD. cries\r\n\r\nAnswer: A\r\n\r\nQuestion 4\r\n\r\nThe window was ______ by the storm.\r\n\r\nA. break\r\nB. broke\r\nC. broken\r\nD. breaking\r\n\r\nAnswer: C\r\n\r\nQuestion 5\r\n\r\nShe is ______ for the exam.\r\n\r\nA. study\r\nB. studied\r\nC. studying\r\nD. studies\r\n\r\nAnswer: C\r\n\r\n5.13 Error Identification Practice\r\nThe movie\r\n(A) is\r\n(B) very\r\n(C) bored\r\n(D) today\r\n\r\nError = C\r\n\r\nHarus:\r\nboring\r\n\r\nThe students\r\n(A) are\r\n(B) confuse\r\n(C) about\r\n(D) the lesson\r\n\r\nError = B\r\n\r\nHarus:\r\nconfused\r\n\r\nShe\r\n(A) is\r\n(B) study\r\n(C) in\r\n(D) class\r\n\r\nError = B\r\n\r\nHarus:\r\nstudying\r\n\r\nThe broken\r\n(A) chair\r\n(B) is\r\n(C) near\r\n(D) door\r\n\r\nTidak ada error.\r\n\r\n5.14 Mini TOEFL Exercise\r\nThe game is ______.\r\nA. excited\r\nB. exciting\r\nC. excite\r\nD. excitement\r\n\r\nAnswer: B\r\n\r\nThe players are ______.\r\nA. exciting\r\nB. excited\r\nC. excite\r\nD. excitement\r\n\r\nAnswer: B\r\n\r\nShe is ______ a book.\r\nA. read\r\nB. reads\r\nC. reading\r\nD. readed\r\n\r\nAnswer: C\r\n\r\n5.15 Summary Module 5\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan mampu:\r\n\r\n✓ Memahami participles\r\n✓ Membedakan present & past participles\r\n✓ Mengenali TOEFL traps\r\n✓ Menjawab soal written expression tentang participles', NULL, NULL, '2026-06-22 09:22:00'),
(14, 'MODULE 6: READING STRATEGIES', 'Reading', 'MODULE 6: READING STRATEGIES\r\n6.1 Introduction to TOEFL Reading\r\n\r\nReading section menguji kemampuan untuk:\r\n\r\nmemahami isi bacaan\r\nmenemukan ide utama\r\nmemahami detail\r\nmenarik kesimpulan\r\nmemahami vocabulary dalam konteks\r\n\r\nBiasanya teks TOEFL membahas:\r\n\r\nScience\r\nHistory\r\nEducation\r\nCulture\r\nBiology\r\nTechnology\r\n6.2 Common Problems in TOEFL Reading\r\n\r\nMasalah umum mahasiswa:\r\n\r\nVocabulary kurang\r\nBacaan terlalu panjang\r\nKehabisan waktu\r\nSulit menemukan main idea\r\nBingung dengan inference questions\r\n6.3 Effective Reading Strategies\r\n\r\nStrategi TOEFL sangat penting.\r\n\r\nBukan membaca semua kata satu per satu.\r\n\r\nGunakan strategi berikut.\r\n\r\nStrategy 1 — Skimming\r\n\r\nSkimming = membaca cepat untuk mendapatkan ide utama.\r\n\r\nFokus pada:\r\n\r\ntitle\r\nfirst paragraph\r\ntopic sentence\r\nconclusion\r\n\r\nTujuan:\r\nMengetahui topik besar.\r\n\r\nExample:\r\n\r\nText about climate change.\r\n\r\nSaat skimming:\r\nCari kata penting:\r\n\r\ntemperature\r\nenvironment\r\nglobal warming\r\n\r\nKesimpulan:\r\nText membahas climate change.\r\n\r\nStrategy 2 — Scanning\r\n\r\nScanning = mencari informasi spesifik.\r\n\r\nMisalnya mencari:\r\n\r\ndate\r\nname\r\nplace\r\nnumber\r\n\r\nExample question:\r\nWhen was the company founded?\r\n\r\nTidak perlu baca semua.\r\nCari angka/tahun.\r\n\r\nStrategy 3 — Identify Main Idea\r\n\r\nMain idea = ide utama bacaan.\r\n\r\nBiasanya ada di:\r\n\r\nparagraph pertama\r\nkalimat awal paragraph\r\n\r\nExample:\r\n\r\nThe internet has changed communication in modern society. People can communicate faster and easier.\r\n\r\nMain idea:\r\nInternet changed communication.\r\n\r\nStrategy 4 — Guess Meaning from Context\r\n\r\nJika ada vocabulary sulit, jangan panik.\r\n\r\nLihat kata sekitar.\r\n\r\nExample:\r\n\r\nThe desert is arid and receives little rainfall.\r\n\r\nArid kemungkinan artinya:\r\ndry / kering\r\n\r\nKarena clue:\r\nlittle rainfall\r\n\r\nStrategy 5 — Time Management\r\n\r\nJangan habiskan waktu terlalu lama di 1 soal.\r\n\r\nIdeal:\r\n\r\n1 passage = 10–12 menit\r\n\r\nJika bingung:\r\n\r\ntandai\r\nlanjut\r\n6.4 Types of TOEFL Reading Questions\r\n\r\nAda beberapa tipe soal.\r\n\r\n1. Main Idea Questions\r\n\r\nContoh:\r\nWhat is the main idea of the passage?\r\n\r\nTujuan:\r\nCari topik utama.\r\n\r\nKeywords:\r\n\r\nmain idea\r\nmain topic\r\nbest title\r\n\r\nExample:\r\nThe passage discusses the effects of pollution on marine life.\r\n\r\nMain idea:\r\nEffects of pollution on marine life.\r\n\r\n2. Detail Questions\r\n\r\nMenanyakan informasi spesifik.\r\n\r\nKeywords:\r\n\r\naccording to the passage\r\nstated in paragraph\r\nmentioned in passage\r\n\r\nExample:\r\nAccording to the passage, whales are mammals.\r\n\r\n3. Vocabulary Questions\r\n\r\nMenanyakan arti kata.\r\n\r\nExample:\r\nThe word “rapid” in line 5 is closest in meaning to…\r\n\r\nA. slow\r\nB. fast\r\nC. weak\r\nD. hard\r\n\r\nAnswer: B\r\n\r\n4. Reference Questions\r\n\r\nMenanyakan kata ganti.\r\n\r\nExample:\r\nThe word “it” refers to…\r\n\r\nCari noun sebelumnya.\r\n\r\nExample:\r\nThe computer is useful because it saves time.\r\n\r\n“It” = computer\r\n\r\n5. Inference Questions\r\n\r\nMenarik kesimpulan.\r\n\r\nKeywords:\r\n\r\ninfer\r\nimply\r\nsuggest\r\n\r\nJawaban tidak tertulis langsung.\r\n\r\nExample:\r\nThe roads were wet, and people carried umbrellas.\r\n\r\nInference:\r\nIt had rained.\r\n\r\n6.5 How to Answer Reading Questions\r\n\r\nLangkah efektif:\r\n\r\nStep 1\r\n\r\nBaca question dulu.\r\n\r\nStep 2\r\n\r\nCari keyword.\r\n\r\nStep 3\r\n\r\nScan passage.\r\n\r\nStep 4\r\n\r\nEliminasi jawaban salah.\r\n\r\n6.6 Common TOEFL Traps in Reading\r\n\r\nTrap 1:\r\nPilihan terlihat benar tapi terlalu umum.\r\n\r\nTrap 2:\r\nPilihan menggunakan kata dari passage tapi maknanya salah.\r\n\r\nTrap 3:\r\nPilihan ekstrem.\r\n\r\nWords:\r\n\r\nalways\r\nnever\r\nonly\r\n\r\nSering salah.\r\n\r\n6.7 Reading Tips\r\n\r\nTips penting:\r\n\r\nBefore Reading\r\nlihat title\r\nlihat topic\r\nWhile Reading\r\ntandai keyword\r\nfokus main point\r\nAfter Reading\r\njawab mudah dulu\r\n6.8 Practice Passage\r\n\r\nRead the passage.\r\n\r\nTechnology has changed modern education significantly. Students can now access information quickly through the internet. Online learning has also become increasingly popular.\r\n\r\nQuestion 1\r\n\r\nWhat is the main idea?\r\n\r\nA. Students dislike technology\r\nB. Technology changed education\r\nC. Internet is dangerous\r\nD. Schools are outdated\r\n\r\nAnswer: B\r\n\r\nQuestion 2\r\n\r\nThe word “significantly” is closest in meaning to:\r\n\r\nA. slightly\r\nB. greatly\r\nC. poorly\r\nD. slowly\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\nWhat can be inferred?\r\n\r\nA. Technology has no impact\r\nB. Education benefits from technology\r\nC. Students avoid internet\r\nD. Schools ban online learning\r\n\r\nAnswer: B\r\n\r\n6.9 Mini TOEFL Exercise\r\n\r\nPassage:\r\n\r\nMany students prefer studying at night because the environment is quieter and more comfortable.\r\n\r\nQuestion 1:\r\nMain idea?\r\n\r\nA. Students dislike mornings\r\nB. Students prefer night study\r\nC. Students hate school\r\nD. Students avoid learning\r\n\r\nAnswer: B\r\n\r\nQuestion 2:\r\nWhy?\r\n\r\nA. Louder\r\nB. Brighter\r\nC. Quieter\r\nD. Hotter\r\n\r\nAnswer: C\r\n\r\n6.10 Summary Module 6\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan mampu:\r\n\r\n✓ Memahami strategi reading TOEFL\r\n✓ Menggunakan skimming & scanning\r\n✓ Menentukan main idea\r\n✓ Menjawab vocabulary questions\r\n✓ Menjawab inference questions', NULL, NULL, '2026-06-22 09:23:09'),
(15, 'MODULE 7: READING COMPREHENSION', 'Reading', 'MODULE 7: READING COMPREHENSION\r\n7.1 Introduction\r\n\r\nReading Comprehension menguji kemampuan untuk:\r\n\r\nmemahami isi bacaan\r\nmenemukan informasi spesifik\r\nmenentukan ide utama\r\nmemahami vocabulary\r\nmenarik inference\r\n\r\nPada TOEFL PBT, reading biasanya terdiri dari beberapa passage dengan total sekitar 50 soal.\r\n\r\n7.2 Strategies Review\r\n\r\nSebelum latihan:\r\n\r\n✔ Gunakan skimming\r\n✔ Gunakan scanning\r\n✔ Cari keyword\r\n✔ Jangan baca terlalu lambat\r\n\r\n7.3 Passage 1 – Biology\r\n\r\nRead the passage carefully.\r\n\r\nPlants are essential to life on Earth. They provide oxygen through photosynthesis, a process that converts sunlight into energy. In addition to producing oxygen, plants also serve as food sources for humans and animals. Without plants, life on Earth would be impossible.\r\n\r\nQuestion 1\r\n\r\nWhat is the main idea of the passage?\r\n\r\nA. Plants are dangerous\r\nB. Plants are important for life\r\nC. Plants only provide food\r\nD. Plants live underwater\r\n\r\nAnswer: B\r\n\r\nPembahasan:\r\nSeluruh paragraf membahas pentingnya plants.\r\n\r\nQuestion 2\r\n\r\nWhat do plants provide through photosynthesis?\r\n\r\nA. Water\r\nB. Oxygen\r\nC. Soil\r\nD. Heat\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\nThe word “essential” is closest in meaning to:\r\n\r\nA. unimportant\r\nB. necessary\r\nC. weak\r\nD. small\r\n\r\nAnswer: B\r\n\r\nQuestion 4\r\n\r\nWhat can be inferred?\r\n\r\nA. Plants are not useful\r\nB. Humans can live without plants\r\nC. Plants support life\r\nD. Animals avoid plants\r\n\r\nAnswer: C\r\n\r\n7.4 Passage 2 – Technology\r\n\r\nTechnology has transformed communication over the last century. In the past, people relied on letters and telephones. Today, smartphones and the internet allow instant communication worldwide. This has made information sharing much faster.\r\n\r\nQuestion 1\r\n\r\nWhat is the main topic?\r\n\r\nA. Transportation\r\nB. Communication changes\r\nC. History of letters\r\nD. Smartphone prices\r\n\r\nAnswer: B\r\n\r\nQuestion 2\r\n\r\nHow did people communicate in the past?\r\n\r\nA. Smartphones\r\nB. Internet\r\nC. Letters and telephones\r\nD. Social media\r\n\r\nAnswer: C\r\n\r\nQuestion 3\r\n\r\nThe word “instant” is closest in meaning to:\r\n\r\nA. immediate\r\nB. slow\r\nC. expensive\r\nD. difficult\r\n\r\nAnswer: A\r\n\r\nQuestion 4\r\n\r\nWhat does “This” refer to?\r\n\r\n“This has made information sharing much faster.”\r\n\r\nA. letters\r\nB. telephones\r\nC. modern communication technology\r\nD. past century\r\n\r\nAnswer: C\r\n\r\n7.5 Passage 3 – Education\r\n\r\nEducation plays a major role in shaping society. It helps individuals gain knowledge, develop skills, and improve critical thinking. Higher education often leads to better career opportunities.\r\n\r\nQuestion 1\r\n\r\nMain idea?\r\n\r\nA. Education shapes society\r\nB. Jobs are difficult\r\nC. Schools are expensive\r\nD. Society dislikes education\r\n\r\nAnswer: A\r\n\r\nQuestion 2\r\n\r\nEducation helps individuals develop:\r\n\r\nA. weakness\r\nB. skills\r\nC. confusion\r\nD. problems\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\nWhat can be inferred?\r\n\r\nA. Education has no value\r\nB. Education may improve career opportunities\r\nC. Education harms society\r\nD. Skills are unnecessary\r\n\r\nAnswer: B\r\n\r\n7.6 Common TOEFL Reading Question Patterns\r\nMain Idea\r\n\r\nWhat is the main idea of the passage?\r\n\r\nDetail\r\n\r\nAccording to the passage...\r\n\r\nVocabulary\r\n\r\nThe word “...” is closest in meaning to...\r\n\r\nReference\r\n\r\nThe word “it” refers to...\r\n\r\nInference\r\n\r\nIt can be inferred that...\r\n\r\n7.7 Longer TOEFL-style Passage\r\n\r\nRead the passage.\r\n\r\nThe Amazon rainforest is one of the largest rainforests in the world. It contains millions of species of plants, animals, and insects. Scientists continue to study the Amazon because of its biodiversity. However, deforestation has become a major concern in recent years.\r\n\r\nQuestion 1\r\n\r\nWhat is the passage mainly about?\r\n\r\nA. The Amazon rainforest\r\nB. Ocean pollution\r\nC. City development\r\nD. Farming methods\r\n\r\nAnswer: A\r\n\r\nQuestion 2\r\n\r\nWhy do scientists study the Amazon?\r\n\r\nA. Because it is cold\r\nB. Because of biodiversity\r\nC. Because of farming\r\nD. Because of cities\r\n\r\nAnswer: B\r\n\r\nQuestion 3\r\n\r\nThe word “major” is closest in meaning to:\r\n\r\nA. minor\r\nB. important\r\nC. weak\r\nD. old\r\n\r\nAnswer: B\r\n\r\nQuestion 4\r\n\r\nWhat is a concern in recent years?\r\n\r\nA. biodiversity\r\nB. insects\r\nC. deforestation\r\nD. species\r\n\r\nAnswer: C\r\n\r\n7.8 TOEFL Reading Tips\r\n\r\nTips:\r\n\r\n1\r\n\r\nBaca question dulu.\r\n\r\n2\r\n\r\nUnderline keyword.\r\n\r\n3\r\n\r\nEliminate wrong choices.\r\n\r\n4\r\n\r\nJangan terlalu lama di satu soal.\r\n\r\n7.9 Mini TOEFL Test\r\n\r\nPassage:\r\n\r\nExercise is important for maintaining good health. Regular physical activity improves cardiovascular health, strengthens muscles, and reduces stress.\r\n\r\nQuestion 1\r\n\r\nMain idea?\r\n\r\nA. Exercise benefits health\r\nB. Exercise is boring\r\nC. Stress is good\r\nD. Muscles are weak\r\n\r\nAnswer: A\r\n\r\nQuestion 2\r\n\r\nExercise improves:\r\n\r\nA. laziness\r\nB. stress\r\nC. cardiovascular health\r\nD. weakness\r\n\r\nAnswer: C\r\n\r\nQuestion 3\r\n\r\nThe word “reduces” is closest in meaning to:\r\n\r\nA. increases\r\nB. lowers\r\nC. breaks\r\nD. harms\r\n\r\nAnswer: B\r\n\r\n7.10 Summary Module 7\r\n\r\nSetelah mempelajari modul ini, mahasiswa diharapkan mampu:\r\n\r\n✓ Memahami reading comprehension\r\n✓ Mengerjakan passage TOEFL\r\n✓ Menjawab main idea questions\r\n✓ Menjawab detail questions\r\n✓ Menjawab vocabulary & inference questions', NULL, NULL, '2026-06-22 09:23:44');

INSERT INTO materials
(title, category, content, video_url, image_path, ppt_path, drive_file_id)
VALUES (?, ?, ?, ?, ?, ?, ?)

-- --------------------------------------------------------

--
-- Struktur dari tabel `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_answer` enum('a','b','c','d') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `questions`
--

INSERT INTO `questions` (`id`, `quiz_id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`) VALUES
(1, 1, 'The children ___ playing in the garden right now.', 'is', 'are', 'was', 'be', 'b'),
(2, 1, 'She bought three ___ at the supermarket.', 'apple', 'apples', 'apple\'s', 'apples\'', 'b'),
(3, 1, '___ he worked hard, he failed the exam.', 'Although', 'Because', 'Since', 'And', 'a'),
(4, 1, 'The information you gave me ___ very useful.', 'are', 'were', 'is', 'be', 'c'),
(5, 1, 'Neither the teacher nor the students ___ in the classroom.', 'is', 'was', 'are', 'be', 'c');

-- --------------------------------------------------------

--
-- Struktur dari tabel `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `category`, `created_at`) VALUES
(1, 'Structure Pre-Test', 'Structure', '2026-06-22 06:47:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `scores`
--

INSERT INTO `scores` (`id`, `user_id`, `quiz_id`, `score`, `created_at`) VALUES
(1, 3, 1, 20, '2026-06-22 09:01:09'),
(2, 3, 1, 33, '2026-06-22 09:05:37'),
(3, 3, 1, 0, '2026-06-22 09:10:02'),
(4, 5, 1, 1, '2026-06-22 10:35:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(2, 'John Doe', 'student@toefl.com', '$2y$10$eO./lA.B7rL0F6T7.915y.WpD9qHwE0Z4Yz1V8z2q1J9uZ3k7X.fO', 'student', '2026-06-22 06:47:28'),
(3, 'Aldian Kurniawan', 'aldian@gmail.com', '$2y$10$akHydp7HOIfwnUtFHb7OY.zs7mu./WLQyBOTDMOzzFSkMjWYHm/ue', 'admin', '2026-06-22 08:36:58'),
(5, 'siswa1', 'siswa1@gmail.com', '$2y$10$hIK9JxR1Ro12e/fcocpUIexzbl3xj/6LOoQN7dTYStdtrACiB0siG', 'student', '2026-06-22 09:34:04');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indeks untuk tabel `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
