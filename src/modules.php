<?php
// Label, hak tulis tambahan, kolom formulir
return [
 'students'=>['Santri','Admin',['nis'=>30,'nama'=>100,'kelas'=>60,'kamar'=>60,'wali'=>100,'kontak'=>30]],
 'attendance'=>['Presensi','Pengajar',['student_id'=>'santri','tanggal'=>'date','kegiatan'=>['Sekolah','Subuh','Zuhur','Asar','Magrib','Isya','Halaqah'],'status'=>['Hadir','Izin','Sakit','Alpa']]],
 'tahfiz'=>['Tahfiz','Pengajar',['student_id'=>'santri','tanggal'=>'date','surah'=>60,'awal'=>'1-286','akhir'=>'1-286','jenis'=>['Ziyadah','Murajaah'],'mutu'=>['Lancar','Cukup','Perlu bimbingan']]],
 'grades'=>['Nilai','Pengajar',['student_id'=>'santri','tanggal'=>'date','pelajaran'=>80,'ujian'=>60,'nilai'=>'0-100']],
 'permits'=>['Izin keluar','Pengajar',['student_id'=>'santri','tanggal'=>'date','batas'=>'date','tujuan'=>100,'status'=>['Di luar','Kembali']]],
 'bills'=>['SPP','Bendahara',['student_id'=>'santri','periode'=>'month','nominal'=>'1-1000000000','status'=>['Belum lunas','Lunas']]]
];
