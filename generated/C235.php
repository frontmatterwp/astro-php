<?php
namespace AstroPHP\Internal\Generated;
final class C235 {
public static function f235($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = (((($l10 & 0xFFFFFFFF)) & 255) === 160);
if ($t1) { break 1; }
C138::f138($l1);
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1601::f1601($l0, unpack('V', $__astroPHP_M, $t2)[1]);
break 2;
} while (false);
$t3 = $l1 + 304; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l11 = unpack('P', $__astroPHP_M, $t4)[1];
C468::f468(($l2 + 8) & 0xFFFFFFFF, $l1, $l11, $l10);
$l4 = ($l11 & 0xFFFFFFFF);
$l3 = ($l3 + $l4) & 0xFFFFFFFF;
$l5 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$l6 = ($l5 - $l4) & 0xFFFFFFFF;
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l11 = unpack('P', $__astroPHP_M, $t5)[1];
$l7 = ((__shru64($l11, 24)) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
do {
$t8 = (((((($l11 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t8) { break 1; }
$t9 = $l1 + 298; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((ord($__astroPHP_M[$t9])) & 1) === 0);
if ($t10) { break 1; }
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l11 = unpack('P', $__astroPHP_M, $t11)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t12 = $l1 + 292; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 548; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l11 = unpack('P', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 24; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 296; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 288; $t20 = $l11; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 28; $t22 = $l7; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l0 + 24; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 20; $t26 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 16; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 12; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 8; $t32 = $l9; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 4; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
