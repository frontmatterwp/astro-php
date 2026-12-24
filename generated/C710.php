<?php
namespace AstroPHP\Internal\Generated;
final class C710 {
public static function f710($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 103);
if ($t1) { break 1; }
$l1 = $l4;
$l4 = $l3;
break 2;
} while (false);
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; $t4 = __shru64((unpack('P', $__astroPHP_M, $t2)[1]), 32); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l5 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l5 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l12 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 24; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l12; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
C177::f177(($l5 + 8) & 0xFFFFFFFF, $l1, 1);
$t11 = $l1 + 548; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l5 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l8 = ord($__astroPHP_M[$t13]);
do {
do {
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l9 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l9 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l10 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l10 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l11 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l11 >= 28);
if ($t17) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t18 = $l10; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l11 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l10 + 16; $t21 = $l11; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l1 = $l11;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t22 = $l10;
if ($t22) { break 1; }
$t23 = C1786::f1786($l9, 4, 28);
$l1 = $t23;
} while (false);
$l1 = $l1;
$t24 = ($l1 === 0);
if ($t24) { break 2; }
$t25 = $l1 + 24; $t26 = 4294967295; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 20; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 16; $t30 = $l8; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l1 + 12; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 8; $t34 = $l3; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l1 + 4; $t36 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l1 = $l1;
$l4 = 3;
} while (false);
$t39 = $l0 + 4; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = $l4; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
