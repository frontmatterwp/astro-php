<?php
declare(strict_types=1);
require __DIR__.'/parse.php';
use AstroPHP\Internal\Generated;
use AstroPHP\Internal\Budget;
use AstroPHP\ParseLimits;
use AstroPHP\Parser;
use AstroPHP\ResourceLimitException;
function demand(bool $condition,string $message): void { if(!$condition) throw new RuntimeException($message); }
$parser = new Parser();
$GLOBALS['__hbM']='unrelated memory';$GLOBALS['__hbT']=['unrelated'];
$expected=$parser->parse('<h1>hello</h1>');
demand($GLOBALS['__hbM']==='unrelated memory' && $GLOBALS['__hbT']===['unrelated'],'unrelated wasm2php globals overwritten');
demand($GLOBALS['__astroPHP_N']===0 && $GLOBALS['__astroPHP_M']==='','linear memory retained');
function rejected(callable $callback, string $type): void {
    try {$callback();} catch (Throwable $e) {demand($e instanceof $type,'Unexpected exception: '.get_class($e));return;}
    throw new RuntimeException('Expected rejection');
}
rejected(fn()=> $parser->parse(str_repeat('x',524289)),ResourceLimitException::class);
rejected(fn()=> $parser->parse("\xff"),InvalidArgumentException::class);
rejected(fn()=> $parser->parse('<p>x</p>',new ParseLimits(inputBytes:1)),ResourceLimitException::class);
rejected(fn()=> $parser->parse('<p>x</p>',new ParseLimits(outputBytes:1)),ResourceLimitException::class);
rejected(fn()=> $parser->parse('<p>x</p>',new ParseLimits(steps:1)),ResourceLimitException::class);
rejected(fn()=> $parser->parse('<p>x</p>',new ParseLimits(callDepth:1)),ResourceLimitException::class);
rejected(fn()=> $parser->parse(str_repeat('<div>',2000).str_repeat('</div>',2000)),ResourceLimitException::class);
demand($parser->parse('<h1>hello</h1>')===$expected,'recovery failed');
Budget::begin(new ParseLimits(), false);
try {
    Generated\__init();
    global $__astroPHP_M,$__astroPHP_N;
    $old=$__astroPHP_N;
    demand(Generated\__grow($__astroPHP_M,64)===0xFFFFFFFF,'memory max ignored');
    demand($__astroPHP_N===$old,'failed growth changed memory');
    try {Generated\__copy($__astroPHP_M,$__astroPHP_N,0,1);throw new LogicException('out of bounds accepted');}
    catch(RuntimeException $e){demand(str_contains($e->getMessage(),'out of bounds'),'unexpected error');}
} finally {$GLOBALS['__astroPHP_M']='';$GLOBALS['__astroPHP_N']=0;$GLOBALS['__astroPHP_T']=[];Budget::end();}
demand($parser->parse('<h1>hello</h1>')===$expected,'recovery after OOB failed');
echo "Input, UTF-8, output, steps, recursion, growth, OOB, cleanup, isolation and recovery passed.\n";
