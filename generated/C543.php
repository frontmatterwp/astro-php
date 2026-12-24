<?php
namespace AstroPHP\Internal\Generated;
final class C543 {
public static function f543($l0, $l1) {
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
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t2) { break 1; }
$t3 = C212::f212($l3);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
} while (false);
$l4 = $l3 & 255;
$t5 = ($l4 === 5);
if ($t5) { break 2; }
$t6 = ($l4 === 88);
if ($t6) { break 3; }
C138::f138($l1);
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
C1594::f1594($l0, unpack('V', $__astroPHP_M, $t7)[1]);
break 4;
} while (false);
$t8 = (($l3 & 255) !== 5);
if ($t8) { break 2; }
} while (false);
$t9 = $l1 + 553; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (ord($__astroPHP_M[$t9])) & 4;
if ($t10) { break 1; }
$t11 = $l1 + 284; $t12 = 1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
} while (false);
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
C495::f495($l1, $l3, ord($__astroPHP_M[$t13]), ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
$t14 = $l1 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l5 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
C468::f468(($l2 + 8) & 0xFFFFFFFF, $l1, $l5, unpack('P', $__astroPHP_M, $t15)[1]);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l6 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 288; $t26 = $l6; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = C249::f249($l4, $l3);
$l1 = $t27;
$t28 = $l0 + 20; $t29 = 4294967295; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l0 + 16; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 12; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 8; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = __shru64($l5, 32); if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
