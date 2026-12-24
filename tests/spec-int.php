<?php
declare(strict_types=1);
require $argv[1];
$width=(int)$argv[3];
$rows=json_decode(file_get_contents($argv[2]),true,512,JSON_THROW_ON_ERROR);
$pass=0;$fails=[];
foreach($rows as $row){
 $args=array_map(static fn($x)=>unpack($width===32?'N':'J',hex2bin($x))[1],$row['args']);
 $fn='SpecInt\\f'.SpecInt\EXPORTS[$row['op']];
 try{$v=$fn(...$args);$actual=bin2hex(pack($row['width']===32?'N':'J',$v));}
 catch(Throwable $e){$actual=str_contains($e->getMessage(),'wasm trap')?'trap':get_class($e).':'.$e->getMessage();}
 if($actual===$row['expected'])$pass++;else $fails[]=$row+['actual'=>$actual];
}
echo json_encode(['width'=>$width,'total'=>count($rows),'pass'=>$pass,'failures'=>$fails],JSON_PRETTY_PRINT),"\n";
