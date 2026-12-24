<?php
namespace AstroPHP\Internal\Generated;
final class C885 {
public static function f885($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l5 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l5 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l6 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l5; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$l4 = ($l6 & 0xFFFFFFFF);
$t14 = (($l4 & 255) === 130);
if ($t14) { break 1; }
do {
$t15 = (($l4 & 255) === 166);
if ($t15) { break 1; }
$t16 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t16) { break 1; }
$t17 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t17) { break 1; }
C138::f138($l1);
$t18 = $l1 + 544; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
C1621::f1621(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t18)[1]);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l4 = ord($__astroPHP_M[$t19]);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
break 3;
} while (false);
do {
do {
$l4 = ($l5 & 0xFFFFFFFF);
$t21 = ((((((__shru64($l5, 32)) & 0xFFFFFFFF)) - $l4) & 0xFFFFFFFF) !== 6);
if ($t21) { break 1; }
$t22 = $l1 + 304; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = ((unpack('V', $__astroPHP_M, $t22)[1]) + $l4) & 0xFFFFFFFF;
$t23 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (($l4 + 4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$t25 = ((((unpack('V', $__astroPHP_M, $t23)[1]) ^ 1769104243) | (((ord($__astroPHP_M[$t24]) | (ord($__astroPHP_M[$t24 + 1]) << 8))) ^ 29808)) === 0);
if ($t25) { break 2; }
} while (false);
$l4 = 32;
$t26 = C460::f460($l1, $l3, 0);
$l1 = $t26;
break 3;
} while (false);
C915::f915($l2, $l1, $l3, 0);
$l4 = 32;
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
break 2;
} while (false);
$l4 = 33;
$t28 = C454::f454($l1, $l3, 0);
$l1 = $t28;
} while (false);
$t29 = $l0; $t30 = $l4; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l0 + 4; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
