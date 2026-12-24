<?php
declare(strict_types=1);
require $argv[1].'/src/Parser.php';
$source=($argv[2]??'large')==='small'?'<h1>Hello {name}</h1>':'<section>'.str_repeat('<article class="card"><h2>{title}</h2><p>Hello {name}</p></article>',65).'</section>';
$parser=new \AstroPHP\Parser();
$start=hrtime(true);$result=$parser->parse($source);$cold=(hrtime(true)-$start)/1e6;
$times=[];for($i=0;$i<(int)($argv[3]??15);++$i){$t=hrtime(true);if($parser->parse($source)!==$result)throw new RuntimeException('nonrepeatable');$times[]=(hrtime(true)-$t)/1e6;}
sort($times);
$status=function_exists('opcache_get_status')?opcache_get_status(false):false;
echo json_encode(['php'=>PHP_VERSION,'bytes'=>strlen($source),'cold_ms'=>$cold,'warm_ms'=>$times[intdiv(count($times),2)]??null,'peak_allocated'=>memory_get_peak_usage(true),'peak_used'=>memory_get_peak_usage(false),'result_sha256'=>hash('sha256',$result),'opcache_memory'=>is_array($status)?($status['memory_usage']??null):null,'jit'=>is_array($status)?($status['jit']??null):null]),PHP_EOL;
