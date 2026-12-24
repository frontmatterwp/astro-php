<?php
require __DIR__.'/../parse.php';
$source = '<section>'.str_repeat('<article class="card"><h2>{title}</h2><p>Hello {name}</p></article>',65).'</section>';
$start=hrtime(true);$result=parse_astro($source);$cold=(hrtime(true)-$start)/1e6;
$times=[];for($i=0;$i<(in_array('--short',$argv,true)?1:15);++$i){$start=hrtime(true);if(parse_astro($source)!==$result)throw new RuntimeException('nonrepeatable');$times[]=(hrtime(true)-$start)/1e6;}
sort($times);echo json_encode(['bytes'=>strlen($source),'cold_ms'=>$cold,'warm_ms'=>$times,'median_ms'=>$times[intdiv(count($times),2)],'peak_allocated'=>memory_get_peak_usage(true),'peak_used'=>memory_get_peak_usage(false),'result_sha256'=>hash('sha256',$result)]),PHP_EOL;
