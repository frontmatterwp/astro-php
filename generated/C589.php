<?php
namespace AstroPHP\Internal\Generated;
final class C589 {
public static function f589($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 39);
if ($t1) { break 1; }
$l4 = 0;
$l5 = 255;
break 2;
} while (false);
$l4 = 0;
$l5 = 255;
$t2 = C211::f211($l1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l8 = unpack('P', $__astroPHP_M, $t4)[1];
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = (((((((unpack('P', $__astroPHP_M, $t5)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t6) { break 1; }
$t7 = $l1 + 298; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (((ord($__astroPHP_M[$t7])) & 1) === 0);
if ($t8) { break 1; }
C150::f150($l1, $l5, ((__shru64($l8, 32)) & 0xFFFFFFFF));
} while (false);
$t9 = $l1 + 292; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 548; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l1);
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l8 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 24; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 296; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 288; $t17 = $l8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
C560::f560(($l3 + 8) & 0xFFFFFFFF, $l1, 1);
do {
$t18 = $l3 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) !== 7);
if ($t19) { break 1; }
do {
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) !== 5);
if ($t22) { break 1; }
$t23 = $l4 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (($l6 + 4) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) ^ 1767995233) | ((ord($__astroPHP_M[$t25])) ^ 116);
if ($t26) { break 1; }
$t27 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l4 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = C554::f554(1080268, 5, unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1]);
$l7 = $t29;
do {
$t30 = $l1 + 328; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 320; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l6 !== (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t33 = $l1 + 324; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (((unpack('V', $__astroPHP_M, $t33)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 328; $t37 = ($l6 + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
C590::f590($l3, $l1, $l5, $l4, 1, $l2);
$t38 = $l3 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
$l5 = 11;
break 2;
} while (false);
C138::f138($l1);
$l5 = 255;
} while (false);
$t39 = $l0 + 4; $t40 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = $l5; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
