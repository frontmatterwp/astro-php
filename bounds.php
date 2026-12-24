<?php
declare(strict_types=1);
require __DIR__.'/parse.php';
function demand(bool $condition,string $message): void {if(!$condition) throw new RuntimeException($message);}
$before=memory_get_usage(false);
demand(strlen(parse_astro('<h1>hello</h1>'))>0,'parse failed');
demand($GLOBALS['__hbN']===0 && $GLOBALS['__hbM']==='','linear memory retained');
try {parse_astro(str_repeat('x',524289));throw new RuntimeException('oversize accepted');}
catch(LengthException $e){}
try {parse_astro("\xff");throw new RuntimeException('invalid UTF-8 accepted');}
catch(InvalidArgumentException $e){}
\AstroValidation\__init();
global $__hbM,$__hbN;
$old=$__hbN;
demand(\AstroValidation\__grow($__hbM,64)===0xFFFFFFFF,'memory max ignored');
demand($__hbN===$old,'failed growth changed memory');
try { \AstroValidation\__copy($__hbM,$__hbN,0,1);throw new LogicException('out of bounds accepted'); }
catch(RuntimeException $e){demand(str_contains($e->getMessage(),'out of bounds'),'unexpected error');}
$GLOBALS['__hbM']='';$GLOBALS['__hbN']=0;$GLOBALS['__hbT']=[];
demand(strlen(parse_astro('<h1>hello</h1>'))>0,'parse failed after trap');
echo "Input size, UTF-8, growth cap, OOB trap, cleanup and recovery passed.\n";
