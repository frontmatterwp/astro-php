<?php
namespace AstroPHP\Internal\Generated;
final class C1732 {
public static function f1732($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
do {
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 7);
if ($t3) { break 1; }
$l2 = 0;
break 3;
} while (false);
$l2 = 0;
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (($l3 + 3) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) ^ 1634100580) | ((unpack('V', $__astroPHP_M, $t6)[1]) ^ 1953264993);
if ($t7) { break 2; }
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 4; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$l2 = 1;
} while (false);
$t11 = $l0; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
