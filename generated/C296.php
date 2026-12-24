<?php
namespace AstroPHP\Internal\Generated;
final class C296 {
public static function f296($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l1 = (ord($__astroPHP_M[$t1])) & 63;
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l2 = ord($__astroPHP_M[$t2]);
$l3 = $l2 & 31;
do {
$t3 = ($l2 >= 224);
if ($t3) { break 1; }
$s0 = (($l3 << (6 & 31)) & 0xFFFFFFFF) | $l1;
return $s0;
} while (false);
$t4 = $l0 + 2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t4])) & 63);
do {
$t5 = ($l2 >= 240);
if ($t5) { break 1; }
$s0 = $l1 | (($l3 << (12 & 31)) & 0xFFFFFFFF);
return $s0;
} while (false);
$t6 = $l0 + 3; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
return ((($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t6])) & 63)) | ((($l3 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
