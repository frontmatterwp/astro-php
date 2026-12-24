<?php
declare(strict_types=1);
require __DIR__.'/parse.php';
$inputs=[];
foreach (file(__DIR__.'/fixtures.jsonl', FILE_IGNORE_NEW_LINES) as $line) {
    $f=json_decode($line,true,512,JSON_THROW_ON_ERROR);
    if ($f['group'] !== 'compiler-fixtures') $inputs[]=$f['source'];
}
$hashes=[];
foreach($inputs as $source) $hashes[]=hash('sha256',parse_astro($source));
function memory_sample(): array {
    gc_collect_cycles();
    return ['used'=>memory_get_usage(false), 'allocated'=>memory_get_usage(true),'peak'=>memory_get_peak_usage(false)];
}
function cycle(array $inputs,array $hashes): void {
    foreach ($inputs as $i=>$source) {
        if (hash('sha256',parse_astro($source)) !== $hashes[$i]) throw new RuntimeException('State corruption at input '.$i);
    }
}
for($i=0;$i<3;$i++) cycle($inputs,$hashes);
$baseline=memory_sample();
memory_reset_peak_usage();
$checkpoints=[];
for($i=1;$i<=50;$i++) {
    cycle($inputs,$hashes);
    if ($i%10===0) $checkpoints[$i]=memory_sample();
}
echo json_encode(['php'=>PHP_VERSION,'inputs'=>count($inputs),'repeat_parses'=>count($inputs)*50,'baseline'=>$baseline,'checkpoints'=>$checkpoints],JSON_PRETTY_PRINT),"\n";
