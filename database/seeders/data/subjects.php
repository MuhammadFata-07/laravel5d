<?php

/**
 * Data mata pelajaran untuk data contoh Ruang Kelas.
 * quizzes: [indeks modul kuis, indeks modul remedial, judul, nilai lulus, soal[ [pertanyaan, [opsi...], indeks jawaban benar] ]]
 * Indeks modul dimulai dari 0.
 */
return [
    [
        'teacher' => 'aristoteles', 'category' => ['Filsafat', 'filsafat'],
        'title' => 'Pengantar Filsafat',
        'description' => 'Mengenal cara berpikir kritis: dari filsuf Yunani kuno, logika, hingga etika.',
        'modules' => [
            ['Apa itu Filsafat?', 'Filsafat berasal dari bahasa Yunani philosophia yang berarti cinta akan kebijaksanaan. Filsafat mempertanyakan hal-hal mendasar seperti hakikat realitas, pengetahuan, dan kebaikan.'],
            ['Filsafat Yunani Kuno', 'Socrates dikenal dengan metode bertanya (dialektika). Muridnya, Plato, mendirikan Akademi di Athena, dan murid Plato yang bernama Aristoteles mendirikan Lyceum.'],
            ['Logika Dasar', 'Logika mempelajari cara berpikir yang benar. Contoh silogisme: semua manusia fana; Socrates adalah manusia; maka Socrates fana.'],
            ['Etika', 'Etika membahas baik dan buruk. Aliran utama: deontologi (menekankan kewajiban), utilitarianisme (manfaat terbesar bagi orang banyak), dan etika kebajikan.'],
            ['Epistemologi', 'Epistemologi mempelajari sumber dan batas pengetahuan. Dua aliran klasik: rasionalisme (bersumber dari akal) dan empirisme (bersumber dari pengalaman).'],
        ],
        'quizzes' => [
            [1, 0, 'Kuis Filsafat Yunani', 70, [
                ['Kata philosophia berarti...', ['Cinta kebijaksanaan', 'Ilmu alam', 'Seni berbicara', 'Hukum negara'], 0],
                ['Pendiri Akademi di Athena adalah...', ['Socrates', 'Plato', 'Aristoteles', 'Epikuros'], 1],
                ['Metode bertanya yang dipakai Socrates disebut...', ['Dialektika', 'Eksperimen', 'Induksi', 'Retorika'], 0],
                ['Murid Plato yang mendirikan Lyceum adalah...', ['Pythagoras', 'Aristoteles', 'Thales', 'Heraklitus'], 1],
            ]],
            [3, 2, 'Kuis Logika dan Etika', 70, [
                ['Semua manusia fana; Socrates manusia; maka...', ['Socrates fana', 'Socrates abadi', 'Manusia bukan Socrates', 'Tidak ada kesimpulan'], 0],
                ['Aliran etika yang menilai dari manfaat terbesar disebut...', ['Deontologi', 'Utilitarianisme', 'Skeptisisme', 'Stoikisme'], 1],
                ['Deontologi menekankan pada...', ['Kewajiban dan aturan', 'Keuntungan', 'Kesenangan', 'Kebebasan mutlak'], 0],
                ['Etika membahas tentang...', ['Baik dan buruk', 'Bentuk bumi', 'Sejarah kerajaan', 'Bilangan prima'], 0],
            ]],
        ],
        'classes' => [['Filsafat Reguler A', 'FIL2026A'], ['Filsafat Kelas Malam', 'FIL2026B']],
        'assignments' => [['Esai: Apa arti hidup yang baik?', 'Tulis esai 300 kata tentang hidup yang baik menurut salah satu filsuf yang kita pelajari.', 5], ['Latihan Silogisme', 'Buat tiga contoh silogisme dari kehidupan sehari-hari dan nilai apakah kesimpulannya sahih.', -2]],
    ],
    [
        'teacher' => 'aristoteles', 'category' => ['Sains', 'sains'],
        'title' => 'Sains Dasar',
        'description' => 'IPA dasar: metode ilmiah, materi dan energi, sel, dan tata surya.',
        'modules' => [
            ['Metode Ilmiah', 'Langkah metode ilmiah: observasi, rumusan masalah, hipotesis, eksperimen, analisis data, dan kesimpulan.'],
            ['Materi dan Wujudnya', 'Materi memiliki tiga wujud utama: padat, cair, dan gas. Air membeku pada 0 °C dan mendidih pada 100 °C pada tekanan normal.'],
            ['Energi', 'Energi tidak dapat diciptakan atau dimusnahkan, hanya berubah bentuk. Contoh: energi kimia pada makanan berubah menjadi energi gerak.'],
            ['Sel dan Makhluk Hidup', 'Sel adalah unit terkecil kehidupan. Fotosintesis pada tumbuhan mengubah cahaya, air, dan karbon dioksida menjadi gula dan oksigen.'],
            ['Tata Surya', 'Matahari adalah pusat tata surya. Ada delapan planet; Merkurius paling dekat dan Neptunus paling jauh dari Matahari.'],
        ],
        'quizzes' => [
            [2, 1, 'Kuis Materi dan Energi', 70, [
                ['Wujud materi yang utama ada...', ['Tiga', 'Dua', 'Lima', 'Satu'], 0],
                ['Air mendidih pada suhu... (tekanan normal)', ['50 °C', '75 °C', '100 °C', '150 °C'], 2],
                ['Energi tidak dapat diciptakan atau dimusnahkan, hanya...', ['Berubah bentuk', 'Hilang', 'Bertambah terus', 'Berhenti'], 0],
                ['Energi kimia pada makanan berubah menjadi...', ['Energi gerak', 'Energi nuklir', 'Energi gelap', 'Energi pasang'], 0],
            ]],
            [4, 3, 'Kuis Sel dan Tata Surya', 70, [
                ['Unit terkecil kehidupan adalah...', ['Atom', 'Sel', 'Organ', 'Jaringan'], 1],
                ['Fotosintesis menghasilkan gula dan...', ['Oksigen', 'Nitrogen', 'Helium', 'Metana'], 0],
                ['Planet terdekat dengan Matahari adalah...', ['Venus', 'Bumi', 'Merkurius', 'Mars'], 2],
                ['Jumlah planet di tata surya adalah...', ['Tujuh', 'Delapan', 'Sembilan', 'Sepuluh'], 1],
            ]],
        ],
        'classes' => [['Sains Dasar Kelas 1', 'SNS2026A'], ['Sains Dasar Kelas 2', 'SNS2026B']],
        'assignments' => [['Laporan Percobaan Sederhana', 'Lakukan percobaan wujud air (es, cair, uap) dan tuliskan pengamatanmu.', 6], ['Poster Tata Surya', 'Buat poster berisi delapan planet beserta urutannya dari Matahari.', -3]],
    ],
    [
        'teacher' => 'sari', 'category' => ['Matematika', 'matematika'],
        'title' => 'Matematika Dasar',
        'description' => 'Bilangan, pecahan, aljabar dasar, geometri, dan statistika sederhana.',
        'modules' => [
            ['Bilangan Bulat', 'Bilangan bulat mencakup bilangan negatif, nol, dan bilangan positif. Contoh: -3 + 5 = 2.'],
            ['Pecahan dan Persen', 'Pecahan 1/2 sama dengan 50%. Untuk menjumlahkan pecahan, samakan dulu penyebutnya.'],
            ['Aljabar Dasar', 'Variabel mewakili bilangan yang belum diketahui. Contoh: 2x + 3 = 11, sehingga x = 4.'],
            ['Persamaan Linear', 'Persamaan linear satu variabel diselesaikan dengan menjaga kedua ruas tetap seimbang.'],
            ['Geometri Dasar', 'Luas persegi panjang = panjang × lebar. Keliling persegi = 4 × sisi. Luas lingkaran = π × r².'],
            ['Statistika Dasar', 'Rata-rata = jumlah data dibagi banyak data. Median adalah nilai tengah, dan modus adalah nilai yang paling sering muncul.'],
        ],
        'quizzes' => [
            [2, 1, 'Kuis Aljabar', 70, [
                ['Jika x + 7 = 15, maka x = ...', ['6', '7', '8', '9'], 2],
                ['Pecahan 1/2 sama dengan...', ['25%', '50%', '75%', '100%'], 1],
                ['-3 + 5 = ...', ['-8', '-2', '2', '8'], 2],
                ['Pada 2x + 3 = 11, nilai x adalah...', ['3', '4', '5', '7'], 1],
            ]],
            [5, 4, 'Kuis Geometri dan Statistika', 70, [
                ['Luas persegi panjang 8 cm × 5 cm adalah...', ['13 cm²', '26 cm²', '40 cm²', '80 cm²'], 2],
                ['Keliling persegi dengan sisi 6 cm adalah...', ['12 cm', '24 cm', '36 cm', '18 cm'], 1],
                ['Rata-rata dari 4, 6, dan 8 adalah...', ['5', '6', '7', '8'], 1],
                ['Median dari 3, 5, 9 adalah...', ['3', '5', '9', '17'], 1],
            ]],
        ],
        'classes' => [['Matematika Kelas 7A', 'MAT2026A'], ['Matematika Kelas 7B', 'MAT2026B']],
        'assignments' => [['Latihan Soal Aljabar', 'Kerjakan 10 soal persamaan linear satu variabel dan tunjukkan langkahnya.', 4], ['Soal Cerita Geometri', 'Selesaikan tiga soal cerita tentang luas dan keliling bangun datar.', -4]],
    ],
    [
        'teacher' => 'david', 'category' => ['Bahasa', 'bahasa'],
        'title' => 'Bahasa Inggris untuk Pemula',
        'description' => 'English basics: greetings, simple present, simple past, and everyday vocabulary.',
        'modules' => [
            ['Greetings and Introductions', 'Hello, my name is Ana. Nice to meet you! Use "How are you?" to ask about someone\'s condition.'],
            ['Simple Present Tense', 'Use the simple present for habits and facts: She walks to school every day. Add -s or -es for he, she, and it.'],
            ['Simple Past Tense', 'Use the simple past for finished actions: I visited my grandmother yesterday. Regular verbs end with -ed; go becomes went.'],
            ['Everyday Vocabulary', 'Useful words: breakfast, library, neighbor, weather, and ticket. Try to use each word in a sentence.'],
            ['Reading Short Texts', 'To read well, find the main idea first, then look for the supporting details.'],
        ],
        'quizzes' => [
            [1, 0, 'Quiz: Simple Present', 70, [
                ['She ___ to school every day.', ['go', 'goes', 'going', 'went'], 1],
                ['I ___ breakfast at seven.', ['eat', 'eats', 'eating', 'ate'], 0],
                ['Which sentence is correct?', ['He work here.', 'He works here.', 'He working here.', 'He worked here now.'], 1],
                ['They ___ football on Sundays.', ['plays', 'playing', 'play', 'played'], 2],
            ]],
            [2, 1, 'Quiz: Simple Past', 70, [
                ['The past form of "go" is...', ['goed', 'went', 'gone', 'going'], 1],
                ['Last week we ___ to Bali.', ['go', 'goes', 'went', 'going'], 2],
                ['Which is a regular past verb?', ['walked', 'went', 'ate', 'saw'], 0],
                ['The past form of "visit" is...', ['visits', 'visited', 'visiting', 'visitten'], 1],
            ]],
        ],
        'classes' => [['English Class A', 'ING2026A'], ['English Class B', 'ING2026B']],
        'assignments' => [['Write a Short Self-Introduction', 'Write 5 sentences to introduce yourself: name, age, school, hobby, and dream.', 3], ['Daily Routine Paragraph', 'Write a paragraph about your daily routine using the simple present tense.', -5]],
    ],
    [
        'teacher' => 'david', 'category' => ['Bahasa', 'bahasa'],
        'title' => 'Bahasa Mandarin Dasar',
        'description' => 'Pengenalan bahasa Mandarin: pinyin, nada, salam, angka, keluarga, dan makanan.',
        'modules' => [
            ['Pinyin dan Nada', 'Pinyin adalah sistem penulisan bunyi bahasa Mandarin dengan huruf Latin. Mandarin memiliki empat nada utama dan satu nada netral, misalnya mā, má, mǎ, mà.'],
            ['Salam dan Ucapan', '你好 (nǐ hǎo) berarti halo. 谢谢 (xièxie) berarti terima kasih. 再见 (zàijiàn) berarti sampai jumpa.'],
            ['Angka 1 sampai 10', '一 yī, 二 èr, 三 sān, 四 sì, 五 wǔ, 六 liù, 七 qī, 八 bā, 九 jiǔ, 十 shí.'],
            ['Keluarga', '爸爸 (bàba) ayah, 妈妈 (māma) ibu, 哥哥 (gēge) kakak laki-laki, 姐姐 (jiějie) kakak perempuan.'],
            ['Makanan dan Minuman', '米饭 (mǐfàn) nasi, 水 (shuǐ) air, 茶 (chá) teh. 我想喝茶 (wǒ xiǎng hē chá) berarti saya ingin minum teh.'],
        ],
        'quizzes' => [
            [1, 0, 'Kuis Salam', 70, [
                ['Arti 你好 (nǐ hǎo) adalah...', ['Halo', 'Terima kasih', 'Sampai jumpa', 'Maaf'], 0],
                ['Arti 谢谢 (xièxie) adalah...', ['Halo', 'Terima kasih', 'Selamat malam', 'Silakan'], 1],
                ['Arti 再见 (zàijiàn) adalah...', ['Halo', 'Sampai jumpa', 'Terima kasih', 'Selamat pagi'], 1],
                ['Mandarin memiliki berapa nada utama?', ['Dua', 'Tiga', 'Empat', 'Enam'], 2],
            ]],
            [2, 1, 'Kuis Angka', 70, [
                ['Angka 三 (sān) bernilai...', ['2', '3', '4', '5'], 1],
                ['Angka 五 dibaca...', ['wǔ', 'liù', 'qī', 'bā'], 0],
                ['Pinyin untuk 十 (sepuluh) adalah...', ['shí', 'sì', 'jiǔ', 'yī'], 0],
                ['Angka 八 dibaca...', ['bā', 'sān', 'èr', 'liù'], 0],
            ]],
        ],
        'classes' => [['Mandarin Pemula A', 'MAN2026A'], ['Mandarin Pemula B', 'MAN2026B']],
        'assignments' => [['Latihan Menyebut Angka 1-10', 'Rekam suaramu menyebut angka 1 sampai 10 dalam bahasa Mandarin lalu kirim linknya.', 5], ['Perkenalan Diri Singkat', 'Tulis perkenalan diri (nama dan asal) dalam pinyin dan artinya.', -2]],
    ],
    [
        'teacher' => 'hendra', 'category' => ['Ekonomi', 'ekonomi'],
        'title' => 'Ekonomi Dasar',
        'description' => 'Konsep dasar ekonomi: kelangkaan, permintaan dan penawaran, inflasi, dan pembukuan sederhana.',
        'modules' => [
            ['Kebutuhan dan Kelangkaan', 'Kebutuhan manusia tidak terbatas, sedangkan sumber daya terbatas. Karena itu kita harus memilih dan menghitung biaya peluang, yaitu nilai pilihan terbaik yang dikorbankan.'],
            ['Permintaan dan Penawaran', 'Jika harga naik, jumlah barang yang diminta cenderung turun. Jika harga naik, jumlah barang yang ditawarkan cenderung naik.'],
            ['Pasar dan Harga Keseimbangan', 'Harga keseimbangan terjadi ketika jumlah permintaan sama dengan jumlah penawaran.'],
            ['Uang dan Inflasi', 'Inflasi adalah kenaikan harga barang secara umum dan terus-menerus, sehingga daya beli uang menurun.'],
            ['Pembukuan Sederhana', 'Persamaan dasar akuntansi: Aset = Kewajiban + Modal. Laba = pendapatan dikurangi biaya.'],
        ],
        'quizzes' => [
            [1, 0, 'Kuis Kelangkaan dan Permintaan', 70, [
                ['Jika harga naik, jumlah barang yang diminta cenderung...', ['Naik', 'Turun', 'Tetap', 'Tak terhingga'], 1],
                ['Jika harga naik, jumlah barang yang ditawarkan cenderung...', ['Naik', 'Turun', 'Hilang', 'Sama dengan nol'], 0],
                ['Kelangkaan terjadi karena...', ['Kebutuhan terbatas dan sumber daya melimpah', 'Kebutuhan tidak terbatas dan sumber daya terbatas', 'Harga selalu murah', 'Uang tidak beredar'], 1],
                ['Biaya peluang adalah...', ['Biaya produksi', 'Nilai pilihan terbaik yang dikorbankan', 'Pajak', 'Keuntungan bersih'], 1],
            ]],
            [3, 2, 'Kuis Uang dan Akuntansi', 70, [
                ['Inflasi adalah...', ['Penurunan harga umum', 'Kenaikan harga umum yang terus-menerus', 'Kenaikan upah', 'Penurunan pajak'], 1],
                ['Persamaan dasar akuntansi adalah...', ['Aset = Kewajiban + Modal', 'Aset = Modal - Kewajiban', 'Laba = Aset', 'Modal = Biaya'], 0],
                ['Laba dihitung dari...', ['Pendapatan dikurangi biaya', 'Pendapatan ditambah biaya', 'Aset dikurangi modal', 'Biaya dikurangi pajak'], 0],
                ['Harga keseimbangan terjadi saat...', ['Permintaan sama dengan penawaran', 'Harga paling tinggi', 'Barang habis', 'Pajak naik'], 0],
            ]],
        ],
        'classes' => [['Ekonomi Dasar A', 'EKO2026A'], ['Ekonomi Dasar B', 'EKO2026B']],
        'assignments' => [['Analisis Kasus Harga Cabai', 'Jelaskan mengapa harga cabai naik saat musim hujan memakai konsep permintaan dan penawaran.', 7], ['Catatan Keuangan Harian', 'Catat pemasukan dan pengeluaranmu selama 3 hari lalu hitung selisihnya.', -3]],
    ],
    [
        'teacher' => 'ratna', 'category' => ['Sejarah', 'sejarah'],
        'title' => 'Sejarah Indonesia',
        'description' => 'Perjalanan sejarah Indonesia: kerajaan, masa kolonial, pergerakan nasional, hingga proklamasi.',
        'modules' => [
            ['Kerajaan Hindu-Buddha', 'Kutai di Kalimantan Timur adalah kerajaan Hindu tertua di Indonesia. Sriwijaya berpusat di Sumatra Selatan sebagai kerajaan maritim. Majapahit di Jawa Timur mencapai puncaknya pada masa Hayam Wuruk dengan patih Gajah Mada.'],
            ['Kerajaan Islam', 'Samudra Pasai di Aceh adalah kerajaan Islam pertama di Indonesia. Demak adalah kerajaan Islam pertama di Jawa.'],
            ['Masa Kolonial', 'VOC didirikan tahun 1602 untuk memonopoli perdagangan rempah. VOC dibubarkan tahun 1799, lalu kekuasaan beralih ke pemerintah Hindia Belanda.'],
            ['Pergerakan Nasional', 'Budi Utomo berdiri pada 20 Mei 1908 dan dianggap awal kebangkitan nasional. Sumpah Pemuda diikrarkan pada 28 Oktober 1928.'],
            ['Proklamasi Kemerdekaan', 'Soekarno dan Hatta memproklamasikan kemerdekaan Indonesia pada 17 Agustus 1945 di Jakarta.'],
        ],
        'quizzes' => [
            [1, 0, 'Kuis Kerajaan Nusantara', 70, [
                ['Kerajaan Hindu tertua di Indonesia adalah...', ['Kutai', 'Majapahit', 'Sriwijaya', 'Mataram'], 0],
                ['Kerajaan Islam pertama di Indonesia adalah...', ['Demak', 'Samudra Pasai', 'Ternate', 'Banten'], 1],
                ['Sriwijaya berpusat di...', ['Sumatra Selatan', 'Jawa Timur', 'Bali', 'Sulawesi'], 0],
                ['Majapahit mencapai puncak pada masa raja...', ['Hayam Wuruk', 'Airlangga', 'Purnawarman', 'Sultan Agung'], 0],
            ]],
            [4, 3, 'Kuis Perjuangan Kemerdekaan', 70, [
                ['VOC didirikan pada tahun...', ['1500', '1602', '1799', '1908'], 1],
                ['Budi Utomo berdiri pada tahun...', ['1908', '1928', '1945', '1602'], 0],
                ['Sumpah Pemuda diikrarkan pada...', ['20 Mei 1908', '28 Oktober 1928', '17 Agustus 1945', '1 Juni 1945'], 1],
                ['Kemerdekaan Indonesia diproklamasikan pada...', ['17 Agustus 1945', '28 Oktober 1928', '20 Mei 1908', '10 November 1945'], 0],
            ]],
        ],
        'classes' => [['Sejarah Indonesia A', 'SEJ2026A'], ['Sejarah Indonesia B', 'SEJ2026B']],
        'assignments' => [['Linimasa Kerajaan Nusantara', 'Buat linimasa lima kerajaan yang kita pelajari beserta lokasi dan tokohnya.', 4], ['Ringkasan Sumpah Pemuda', 'Tulis ringkasan 150 kata tentang isi dan makna Sumpah Pemuda.', -6]],
    ],
];
