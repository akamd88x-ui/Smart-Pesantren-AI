<?php
// Multinomial Naive Bayes, equal class priors and Laplace smoothing.
// Only recognized terms contribute to classification. No questions are stored.
function classifyQuestion(string $question): ?string {
    $samples=[
        'Jumlah santri'=>'jumlah santri siswa murid terdaftar total populasi santri mondok peserta didik',
        'Hadir sekolah hari ini'=>'kehadiran presensi absen absensi masuk hadir hadir sekolah hari ini kehadiran',
        'Setoran 7 hari'=>'tahfiz tahfidz hafalan setoran setor mengaji ziyadah murajaah murojaah pekan minggu setoran',
        'Setoran perlu bimbingan 7 hari'=>'bimbingan tahfiz pendampingan belum lancar ulang perbaikan mengulang hafalan bimbingan kesulitan',
        'Izin lewat batas'=>'terlambat kembali pulang izin telat batas lewat kepulangan keluar kembali terlambat',
    ];
    $tokens=fn($s)=>preg_split('/[^a-z]+/',strtolower($s),-1,PREG_SPLIT_NO_EMPTY);
    $vocab=array_flip($tokens(implode(' ',$samples)));
    $words=array_intersect_key(array_count_values($tokens($question)),$vocab);
    unset($words['jumlah'],$words['santri'],$words['total']);
    if(!$words) return preg_match('/(jumlah|total|berapa).*santri/i',$question)?'Jumlah santri':null;
    $scores=[];
    foreach($samples as $key=>$sample){
        $terms=$tokens($sample);
        $counts=array_count_values($terms);
        $scores[$key]=0;
        foreach($words as $word=>$freq){
            $scores[$key]+=$freq*log((1+($counts[$word]??0))/(count($terms)+count($vocab)));
        }
    }
    arsort($scores);
    return array_key_first($scores);
}
