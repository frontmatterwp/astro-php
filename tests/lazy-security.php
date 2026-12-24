<?php
declare(strict_types=1);
require __DIR__.'/../src/Parser.php';
use AstroPHP\Internal\Budget;
use AstroPHP\Internal\Generated;
use AstroPHP\ParseLimits;
use AstroPHP\ResourceLimitException;
function verify(bool $condition, string $message): void { if (!$condition) throw new RuntimeException($message); }
function expectResource(callable $fn): void {
    try { $fn(); } catch (ResourceLimitException $e) { return; }
    throw new RuntimeException('Expected resource rejection');
}
function classesLoaded(): int {
    return count(array_filter(get_declared_classes(), static fn($c)=>str_starts_with($c,'AstroPHP\\Internal\\Generated\\C')));
}
verify(classesLoaded()===0,'generated class eagerly loaded');
$old=ini_get('memory_limit');
try {
    ini_set('memory_limit',(string)(memory_get_usage(true)+8*1048576));
    Budget::begin(new ParseLimits(),false);
    require_once __DIR__.'/../generated/generated.php';
    expectResource(fn()=>Generated\__wasm_load_init());
    verify(!function_exists('AstroPHP\\Internal\\Generated\\__init'),'init compiled despite guard');
} finally { Budget::end();ini_set('memory_limit',(string)$old); }
$parser=new AstroPHP\Parser();
$result=$parser->parse('<h1>Hello {name}</h1>');
$loaded=classesLoaded();
$files=glob(__DIR__.'/../generated/C*.php');
verify($loaded>0 && $loaded<count($files)/2,'not genuinely lazy');
verify($parser->parse('<h1>Hello {name}</h1>')===$result,'repeat changed output');
verify(classesLoaded()===$loaded,'repeat loaded unexpected code');
$class=null;
foreach($files as $file) {
    $candidate='AstroPHP\\Internal\\Generated\\'.basename($file,'.php');
    if(!class_exists($candidate,false)) {$class=$candidate;break;}
}
verify($class!==null,'no unused classes for guard test');
try {
    ini_set('memory_limit',(string)(memory_get_usage(true)+7*1048576));
    Budget::begin(new ParseLimits(),false);
    expectResource(fn()=>class_exists($class));
    verify(!class_exists($class,false),'class compiled despite guard');
} finally { Budget::end();ini_set('memory_limit',(string)$old); }
Budget::begin(new ParseLimits(),false);
try {
    verify(class_exists($class),'unable to retry after code load rejection');
    expectResource(fn()=>Budget::beforeCodeLoad(-1));
    expectResource(fn()=>Budget::beforeCodeLoad(1048577));
} finally { Budget::end(); }
verify($parser->parse('<h1>Hello {name}</h1>')===$result,'parse failed after recovery');
// Generic runtime memory.copy must preserve memmove semantics.
$original=implode('',array_map('chr',range(0,255))).str_repeat('x',512).str_repeat("\0",8);
$count=0;
foreach(array_merge(range(0,18),[32,64,512,513,768]) as $n) {
    foreach([0,1,2,8,17,768-$n] as $d) foreach([0,1,2,8,17,768-$n] as $s) {
        if($d+$n>768||$s+$n>768)continue;
        $mem=$original;$expected=substr_replace($original,substr($original,$s,$n),$d,$n);
        Generated\__copy($mem,$d,$s,$n);
        verify($mem===$expected,"copy mismatch: $d/$s/$n");++$count;
    }
}
foreach([PHP_INT_MIN,PHP_INT_MAX,-1,0,1,0x123456789abcdef] as $value) {
    foreach([0,1,7,760] as $offset){
        $mem=$original;Generated\__st64($mem,$offset,$value);
        verify($mem===substr_replace($original,pack('P',$value),$offset,8),'store mismatch');
    }
}
foreach([[-1,0,1],[0,-1,1],[0,0,-1],[768,0,1],[0,768,1]] as [$d,$s,$n]){
    $mem=$original;try{Generated\__copy($mem,$d,$s,$n);throw new LogicException('bad bounds');}catch(RuntimeException $e){verify(str_contains($e->getMessage(),'out of bounds'),'wrong trap');}
    verify($mem===$original,'invalid copy changed memory');
}
echo "Lazy init/class recovery, $loaded/".count($files)." classes loaded; $count overlapping copy cases passed.\n";
