<?php
declare(strict_types=1);
require __DIR__.'/parse.php';
use AstroPHP\ResourceLimitException;
$trapped=false;
try {parse_astro(str_repeat('<p>x</p>',50000));}
catch(ResourceLimitException $e){$trapped=true;echo $e->getMessage(),"\n";}
catch(RuntimeException $e){$trapped=str_contains($e->getMessage(),'wasm trap');echo $e->getMessage(),"\n";}
if(!$trapped || $GLOBALS['__astroPHP_N']!==0)throw new RuntimeException('Expected a bounded trap and zero retained memory');
if(strlen(parse_astro('<p>recovered</p>'))===0)throw new RuntimeException('Recovery failed');
echo 'Recovered after resource exhaustion; peak allocated bytes=',memory_get_peak_usage(true),"\n";
