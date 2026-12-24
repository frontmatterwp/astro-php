<?php
namespace AstroPHP\Internal\Generated;
final class C182 {
public static function f182($l0, $l1) {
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
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l3 & 255) !== 102);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l10 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l11 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l11; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
C177::f177(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t12 = $l1 + 548; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l6 = ord($__astroPHP_M[$t14]);
do {
do {
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l7 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l8 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l8 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l9 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l9 >= 20);
if ($t18) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t19 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l9 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l8 + 16; $t22 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l1 = $l9;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t23 = $l8;
if ($t23) { break 1; }
$t24 = C1786::f1786($l7, 4, 20);
$l1 = $t24;
} while (false);
$l1 = $l1;
$t25 = ($l1 === 0);
if ($t25) { break 3; }
$t26 = $l1 + 16; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 8; $t31 = $l6; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 4; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = ($l10 & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l1 = $l1;
break 2;
} while (false);
$t36 = C708::f708($l1);
$l1 = $t36;
} while (false);
$t37 = $l0 + 4; $t38 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = (int)((($l3 & 255) === 102)); if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
