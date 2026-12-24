<?php
namespace AstroPHP\Internal\Generated;
final class C527 {
public static function f527($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l7 = unpack('P', $__astroPHP_M, $t1)[1];
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l4 = ((unpack('P', $__astroPHP_M, $t2)[1]) & 0xFFFFFFFF);
$t3 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t3) { break 1; }
$t4 = C212::f212($l4);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
$l5 = $l3 & 4;
do {
do {
do {
do {
$t6 = $l3 & 2;
if ($t6) { break 1; }
do {
$l6 = (int)((($l4 & 255) === 88));
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$l6 = $l6;
break 4;
} while (false);
$l6 = $l6;
$t8 = ($l5 === 0);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = $l5;
if ($t9) { break 3; }
} while (false);
$l6 = (int)((($l4 & 255) === 5));
} while (false);
$t10 = $l6;
if ($t10) { break 2; }
} while (false);
C138::f138($l1);
$t11 = $l1 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C1589::f1589($l0, unpack('V', $__astroPHP_M, $t11)[1]);
break 2;
} while (false);
C495::f495($l1, $l4, $l3, ($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l7 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
C468::f468(($l2 + 8) & 0xFFFFFFFF, $l1, $l7, unpack('P', $__astroPHP_M, $t13)[1]);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 292; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 548; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l8 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 296; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 288; $t24 = $l8; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = C249::f249($l4, $l3);
$l1 = $t25;
$t26 = $l0 + 20; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 16; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 12; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 8; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = __shru64($l7, 32); if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = $l7; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
