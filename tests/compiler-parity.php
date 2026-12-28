<?php
declare(strict_types=1);
require __DIR__.'/../src/Compiler.php';
$c=new AstroPHP\Compiler();
$fixtures=json_decode(file_get_contents(__DIR__.'/compiler-cases.json'),true,512,JSON_THROW_ON_ERROR);
foreach($fixtures as $fixture){
  $result=$c->transform($fixture['source'],$fixture['filename']);
  foreach($fixture['expected'] as $key=>$value)if($result[$key]!==$value)throw new RuntimeException('Compiler parity mismatch: '.$fixture['filename'].' '.$key);
}
$css=$c->transform('<h1>Hello</h1><style>h1{color:red}</style>','index.astro');
if($css['diagnostics']!==[]||!str_contains($css['css'][0],'color: red')||!str_contains($css['code'],'astro-'))throw new RuntimeException('CSS scoping mismatch');
$error=$c->transform("---\nconst x=;\n---\n<p>x</p>");
if($error['code']!==''||$error['diagnostics']===[])throw new RuntimeException('Compiler accepted invalid input');
printf("%d native codegen fixture comparisons, scoped CSS and invalid syntax passed; %.1f MiB peak\n",count($fixtures),memory_get_peak_usage(true)/1048576);
