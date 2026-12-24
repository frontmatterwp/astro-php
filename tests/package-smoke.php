<?php
declare(strict_types=1);
require __DIR__.'/../vendor/autoload.php';
if (function_exists('AstroPHP\\Internal\\Generated\\__init')) throw new RuntimeException('Generated parser loaded eagerly');
if (!class_exists(AstroPHP\ResourceLimitException::class)) throw new RuntimeException('Exception autoload failed');
$p=new AstroPHP\Parser();
$result=json_decode($p->parse('<h1>Hello {name}</h1>'),true,512,JSON_THROW_ON_ERROR);
if($result['ast']['type']!=='AstroRoot'||$result['diagnostics']!==[])throw new RuntimeException('Invalid AST');
try{$p->parse('too long',new AstroPHP\ParseLimits(inputBytes:1));throw new RuntimeException('Missing resource check');}
catch(AstroPHP\ResourceLimitException $e){}
echo PHP_VERSION," Composer API and lazy load passed\n";
