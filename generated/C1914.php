<?php
namespace AstroPHP\Internal\Generated;
final class C1914 {
public static function f1914($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = (int)(($l0 > 8071));
$t0 = $l1;
$l1 = ($l1) ? 2 : 1;
$t1 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1159096; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = (($l0 < ((unpack('V', $__astroPHP_M, $t1)[1]) & 2097151))) ? $t0 : $l1;
$t2 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1159096; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1;
$l1 = ((unpack('V', $__astroPHP_M, $t2)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l2 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l2 = ((($t3 + ((int)(($l1 < $l2)))) & 0xFFFFFFFF) + ((int)(($l1 === $l2)))) & 0xFFFFFFFF;
$l1 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l3 = ($l1 + 1159096) & 0xFFFFFFFF;
$l4 = 21;
$t4 = $l1 + 1159096; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = (unpack('V', $__astroPHP_M, $t4)[1]) >> (21 & 31);
do {
do {
$t5 = ($l2 > 1);
if ($t5) { break 1; }
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = (unpack('V', $__astroPHP_M, $t6)[1]) >> (21 & 31);
$t7 = $l2;
if ($t7) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t8 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = (unpack('V', $__astroPHP_M, $t8)[1]) & 2097151;
} while (false);
do {
$t9 = ((($l4 + ($l1 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t9) { break 1; }
$l2 = ($l0 - $l2) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = (($l1 + 1155222) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l0 = ($l0 + (ord($__astroPHP_M[$t10]))) & 0xFFFFFFFF;
$t11 = ($l0 > $l2);
if ($t11) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t12 = ($l4 !== $l1);
if ($t12) { continue 1; }
break;
}
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
