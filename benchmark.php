<?php
declare(strict_types=1);
$start=hrtime(true);
require __DIR__.'/parse.php';
$wrapperLoaded=hrtime(true);
$wrapperMemory=memory_get_usage(false);
$times=[];$first=null;$count=0;
while (($line=fgets(STDIN))!==false) {
    $f=json_decode($line,true,512,JSON_THROW_ON_ERROR); $t=hrtime(true);
    try {
        $result=parse_astro($f['source']);
        $elapsed=(hrtime(true)-$t)/1e6;
        if($first===null)$first=$elapsed;else $times[]=$elapsed;
        echo '{"name":'.json_encode($f['name']).',"result":'.$result.'}',"\n";
    } catch(Throwable $e) {echo json_encode(['name'=>$f['name'],'error'=>get_class($e).': '.$e->getMessage()]),"\n";}
    $count++;
}
sort($times);
fwrite(STDERR,json_encode(['version'=>PHP_VERSION,'wrapper_load_ms'=>($wrapperLoaded-$start)/1e6,'wrapper_memory'=>$wrapperMemory,'first_parse_ms'=>$first,'median_warm_ms'=>$times?$times[(int)floor(count($times)/2)]:null,'peak_used'=>memory_get_peak_usage(false),'peak_allocated'=>memory_get_peak_usage(true),'cases'=>$count])."\n");
