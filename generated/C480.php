<?php
namespace AstroPHP\Internal\Generated;
final class C480 {
public static function f480($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) !== 134);
if ($t1) { break 1; }
$t2 = $l0 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 548; $t4 = __shru64((unpack('P', $__astroPHP_M, $t2)[1]), 32); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l3 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0 + 288; $t10 = $l3; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
break 2;
} while (false);
do {
do {
$t11 = $l0 + 296; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l3 = unpack('P', $__astroPHP_M, $t11)[1];
$l2 = (($l3 & 0xFFFFFFFF)) & 255;
$t12 = ($l2 + 4294967164) & 0xFFFFFFFF;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 3; } else { break 1; }
} while (false);
$t13 = ($l2 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = (((int)((($l3 & 256) === 0))) === 0);
if ($t14) { break 1; }
$t15 = $l0 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C1743::f1743(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t15)[1]);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = C481::f481(unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1]);
C144::f144($l0, $t18);
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
