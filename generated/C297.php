<?php
namespace AstroPHP\Internal\Generated;
final class C297 {
public static function f297($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l2 = (ord($__astroPHP_M[$t1])) & 63;
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
$l4 = $l3 & 31;
do {
do {
$t3 = ($l3 >= 224);
if ($t3) { break 1; }
$l3 = ($l1 + 2) & 0xFFFFFFFF;
$l1 = (($l4 << (6 & 31)) & 0xFFFFFFFF) | $l2;
break 2;
} while (false);
$t4 = $l1 + 2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l2 = (($l2 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t4])) & 63);
do {
$t5 = ($l3 >= 240);
if ($t5) { break 1; }
$l3 = ($l1 + 3) & 0xFFFFFFFF;
$l1 = $l2 | (($l4 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = ($l1 + 4) & 0xFFFFFFFF;
$t6 = $l1 + 3; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l1 = ((($l2 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t6])) & 63)) | ((($l4 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$t7 = $l0 + 8; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
