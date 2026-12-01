-- Jalankan opsional setelah impor skema ke database kosong.
INSERT INTO poli (nama_poli,lokasi,tarif_periksa) VALUES ('Poli Umum','Lantai 1',50000),('Poli Gigi','Lantai 1',75000),('Poli Anak','Lantai 2',65000);
INSERT INTO dokter (id_poli,nama_dokter,jenis_kelamin,no_sip,no_telepon) VALUES (1,'dr. Andi Saputra','L','SIP-001/KLINIK','081234567801'),(2,'drg. Maya Lestari','P','SIP-002/KLINIK','081234567802'),(3,'dr. Rina Amelia','P','SIP-003/KLINIK','081234567803');
INSERT INTO jadwal_praktik (id_dokter,no_jadwal,hari,jam_mulai,jam_selesai) VALUES (1,1,'Senin','08:00','12:00'),(1,2,'Rabu','08:00','12:00'),(2,1,'Selasa','09:00','13:00'),(3,1,'Kamis','08:00','12:00');
INSERT INTO golongan_obat (nama_golongan,keterangan) VALUES ('Analgesik','Obat pereda nyeri'),('Vitamin','Suplemen vitamin'),('Antasida','Obat asam lambung');
INSERT INTO obat (id_golongan,nama_obat,satuan,stok,harga) VALUES (1,'Paracetamol 500 mg','Tablet',100,1500),(2,'Vitamin C 500 mg','Tablet',80,2000),(3,'Antasida Doen','Tablet',60,1200);
INSERT INTO pasien (no_rm,nama_pasien,tanggal_lahir,jenis_kelamin,alamat_jalan,kelurahan,kota) VALUES ('RM0001','Budi Santoso','1995-04-12','L','Jl. Melati No. 10','Sungai Jingah','Banjarmasin'),('RM0002','Siti Rahma','2000-08-23','P','Jl. Mawar No. 5','Antasan Kecil','Banjarmasin');
INSERT INTO pasien_telepon (no_rm,nomor_telepon) VALUES ('RM0001','081234000001'),('RM0002','081234000002');
INSERT INTO kepesertaan_bpjs (no_bpjs,no_rm,kelas_rawat,status_peserta) VALUES ('0000000000001','RM0002','2','Aktif');
