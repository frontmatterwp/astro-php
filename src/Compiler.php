<?php
declare(strict_types=1);
namespace AstroPHP;

require_once __DIR__.'/ParseLimits.php';
require_once __DIR__.'/CompileLimits.php';
require_once __DIR__.'/CompilerBudget.php';
require_once __DIR__.'/CompilerHost.php';

use AstroPHP\Internal\CompilerBudget;
use AstroPHP\Internal\CompilerGenerated as VM;

final class Compiler
{
    /** Official Astro codegen output, configured for the standalone Astro runtime. */
    public function transform(string $source,string $filename='index.astro',?CompileLimits $limits=null): array
    {
        $limits??=new CompileLimits();
        $len=strlen($source);$n=strlen($filename);
        if($len>$limits->inputBytes||$n<1||$n>4096)throw new ResourceLimitException('Compiler input limit reached');
        if(preg_match('//u',$source)!==1||preg_match('//u',$filename)!==1||str_contains($filename,"\0"))throw new \InvalidArgumentException('Expected valid UTF-8 source and filename');
        CompilerBudget::begin($limits,!function_exists('AstroPHP\\Internal\\CompilerGenerated\\__init'));
        try {
            require_once dirname(__DIR__).'/generated-compiler/generated.php';
            VM\__wasm_load_init();CompilerBudget::checkpoint();VM\__init();
            CompilerBudget::checkGrowth($GLOBALS['__astroCompiler_N']);
            VM\initialize();
            $p=VM\allocate_input($len);$q=VM\allocate_input($n);
            if(!VM\__host_range($p,$len)||!VM\__host_range($q,$n))throw new ResourceLimitException('Compiler allocation failed');
            VM\__mem_write($p,$source);VM\__mem_write($q,$filename);
            $out=VM\compile_input($p,$len,$q,$n);
            $size=$GLOBALS['__astroCompiler_N'];
            if($out<0||$out>=$size)throw new ResourceLimitException('Invalid compiler output');
            $end=strpos($GLOBALS['__astroCompiler_M'],"\0",$out);
            if($end===false||$end>=$size)throw new ResourceLimitException('Invalid compiler output terminator');
            CompilerBudget::checkOutput($end-$out);
            return json_decode(VM\__mem_read($out,$end-$out),true,512,JSON_THROW_ON_ERROR);
        } finally {
            foreach(array_keys($GLOBALS) as $key)if(str_starts_with($key,'__astroCompiler_'))unset($GLOBALS[$key]);
            CompilerBudget::end();
        }
    }
}
