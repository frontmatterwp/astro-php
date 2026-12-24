<?php
declare(strict_types=1);
$root=dirname(__DIR__,3);
$mode=$_GET['wp']??'0';
if($mode==='1')require __DIR__.'/wp-load.php';
$before=memory_get_usage(true);
require $root.'/src/Parser.php';
$parser=new AstroPHP\Parser();
$source=isset($_GET['large']) ? ('---'."\n".'const title = "Fixture";'."\n".'---'."\n".str_repeat('<article class="card"><h2>{title}</h2><p>Example paragraph.</p></article>',60)) : '<h1>Hello {Astro.props.name}</h1>';
$start=hrtime(true);$result=$parser->parse($source);$cold=(hrtime(true)-$start)/1e6;
$times=[];for($i=0;$i<5;$i++){$t=hrtime(true);$r=$parser->parse($source);$times[]=(hrtime(true)-$t)/1e6;if($r!==$result)throw new RuntimeException('output changed');}
$status=@file_get_contents('/proc/self/status');preg_match('/^VmRSS:\s+(\d+)/m',$status?:'',$rss);
header('Content-Type: application/json');
echo json_encode(['wp'=>$mode==='1' ? get_bloginfo('version') : null,'pid'=>getmypid(),'pre_parser_allocated'=>$before,'peak_allocated'=>memory_get_peak_usage(true),'peak_used'=>memory_get_peak_usage(false),'rss_kib'=>(int)($rss[1]??0),'first_ms'=>$cold,'warm_ms'=>$times,'php'=>PHP_VERSION,'source_bytes'=>strlen($source)]);
