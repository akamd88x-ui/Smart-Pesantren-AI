<?php
$tasks=['Susun agenda rapat mingguan','Buat rencana pendampingan tahfiz','Rancang evaluasi presensi'];
// The model receives only totals and a predefined task.
function advise(array $stats,string $task): string {
    global $tasks;
    if(!in_array($task,$tasks,true)) throw new DomainException('Pilih agenda.');
    $url=getenv('OLLAMA_URL');
    if(!$url) return 'Model belum aktif. Atur OLLAMA_URL dan OLLAMA_MODEL pada server.';
    $body=json_encode([
      'model'=>getenv('OLLAMA_MODEL') ?: 'qwen2.5:3b',
      'stream'=>false,'options'=>['num_predict'=>450,'temperature'=>0.2],
      'prompt'=>"Anda asisten pengurus pesantren. $task dalam bahasa Indonesia. Beri tiga langkah praktis dan indikator evaluasi. Jangan membuat data baru atau menyimpulkan penyebab. Sebutkan data yang belum tersedia. Statistik: ".json_encode($stats)
    ]);
    $ctx=stream_context_create(['http'=>['method'=>'POST','header'=>"Content-Type: application/json\r\n",
      'content'=>$body,'timeout'=>60,'follow_location'=>0]]);
    $result=@file_get_contents(rtrim($url,'/').'/api/generate',false,$ctx);
    return json_decode($result ?: '{}',true)['response'] ?? 'Model tidak merespons. Periksa layanan dan nama model.';
}
