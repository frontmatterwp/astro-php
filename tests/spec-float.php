<?php
declare(strict_types=1);
require $argv[1];
$width=(int)$argv[3];$ns='SpecFloat';
$fmt=$width===32?'G':'E';
$rows=json_decode(file_get_contents($argv[2]),true,512,JSON_THROW_ON_ERROR);
$pass=0;$fails=[];
foreach($rows as $row){
 $a=unpack($fmt,hex2bin($row['a']))[1];$b=unpack($fmt,hex2bin($row['b']))[1];
 $fn=$ns.'\\f'.SpecFloat\EXPORTS[$row['op']];
 $v=$fn($a,$b);$actual=bin2hex(pack($fmt,$v));$expected=$row['expected'];
 if($expected==='nan:canonical') {
    $ok=$width===32? in_array($actual,['7fc00000','ffc00000'],true):in_array($actual,['7ff8000000000000','fff8000000000000'],true);
 }elseif($expected==='nan:arithmetic') {
    $ok=is_nan($v)&&($width===32 ? (hexdec(substr($actual,0,3)) & 0x7fc)===0x7fc : (hexdec(substr($actual,0,4)) & 0x7ff8)===0x7ff8);
 }else{$ok=$actual===$expected;}
 if($ok)$pass++;else $fails[]=$row+['actual'=>$actual];
}
echo json_encode(['width'=>$width,'total'=>count($rows),'pass'=>$pass,'failures'=>$fails],JSON_PRETTY_PRINT),"\n";
