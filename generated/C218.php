<?php
namespace AstroPHP\Internal\Generated;
final class C218 {
public static function f218($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l0 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l3 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l1, $l0);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l4 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l3 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l3; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l4; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$t14 = (($l3 & 256) === 0);
if ($t14) { break 1; }
$l0 = 0;
break 2;
} while (false);
do {
$t15 = (((($l3 & 0xFFFFFFFF)) & 255) === 75);
if ($t15) { break 1; }
$l0 = 0;
break 2;
} while (false);
do {
$t16 = $l0 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t18 = $l0 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151($l1, $l0);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l4 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l3 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l0 + 296; $t24 = $l3; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0 + 288; $t26 = $l4; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
do {
do {
$l0 = ($l3 & 0xFFFFFFFF);
$t27 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t27) { break 1; }
$t28 = C212::f212($l0);
$t29 = ($t28 === 0);
if ($t29) { break 2; }
} while (false);
$l2 = $l0 & 255;
$t30 = ($l2 === 88);
if ($t30) { break 1; }
$l0 = 0;
$t31 = ($l2 !== 5);
if ($t31) { break 2; }
} while (false);
$l0 = (int)((($l3 & 256) === 0));
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
