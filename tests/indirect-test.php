<?php
declare(strict_types=1);
require $argv[1];
\SpecIndirect\__init();
$f='SpecIndirect\\f'.SpecIndirect\EXPORTS['invoke'];
if($f(42,0)!==42)throw new RuntimeException('valid call failed');
foreach([1,2,3,0xffffffff] as $i){
 try{$f(42,$i);throw new LogicException('invalid indirect call accepted');}
 catch(RuntimeException $e){if(!str_contains($e->getMessage(),'wasm trap: invalid indirect call'))throw $e;}
}
echo "5 indirect-call checks passed (type mismatch, null, bounds, valid).\n";
