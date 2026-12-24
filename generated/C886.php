<?php
namespace AstroPHP\Internal\Generated;
final class C886 {
public static function f886($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('V', $__astroPHP_M, $t0)[1]) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
C476::f476(($l2 + 16) & 0xFFFFFFFF, $l1, $l3);
do {
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (((unpack('V', $__astroPHP_M, $t3)[1]) & 1) === 0);
if ($t4) { break 1; }
$t5 = $l2 + 40; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 296; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l2 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 288; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
} while (false);
do {
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = (((((((unpack('P', $__astroPHP_M, $t11)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t12) { break 1; }
$t13 = $l1 + 298; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (((ord($__astroPHP_M[$t13])) & 1) === 0);
if ($t14) { break 1; }
$t15 = $l1 + 288; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l5 = unpack('P', $__astroPHP_M, $t15)[1];
C150::f150($l1, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t16 = $l1 + 292; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 548; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l5 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 296; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 288; $t24 = $l5; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 548; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1 + 304; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 308; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
C1741::f1741(($l2 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroPHP_M, $t26)[1], unpack('V', $__astroPHP_M, $t27)[1]);
$t28 = $l2 + 8; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l5 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 16; $t30 = 4294967295; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 8; $t32 = $l5; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l0 + 4; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 2;
} while (false);
C138::f138($l1);
$t37 = $l1 + 544; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
C1610::f1610($l0, unpack('V', $__astroPHP_M, $t37)[1]);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
