<?php
namespace AstroPHP\Internal\Generated;
final class C550 {
public static function f550($l0, $l1) {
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
C468::f468(($l2 + 8) & 0xFFFFFFFF, $l1, $l5, unpack('P', $__astroPHP_M, $t1)[1]);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = (((((((unpack('P', $__astroPHP_M, $t4)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t5) { break 1; }
$t6 = $l1 + 298; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (((ord($__astroPHP_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l6 = unpack('P', $__astroPHP_M, $t8)[1];
C150::f150($l1, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
} while (false);
$t9 = $l1 + 292; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 548; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l6 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 296; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 288; $t17 = $l6; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = C249::f249($l4, $l3);
$l1 = $t18;
$t19 = $l0 + 20; $t20 = 4294967295; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 16; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 12; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = __shru64($l5, 32); if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
