<?php
namespace AstroPHP\Internal\Generated;
final class C499 {
public static function f499($l0, $l1) {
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
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ((($l10 & 0xFFFFFFFF)) + 100) & 0xFFFFFFFF;
$t1 = (($l3 & 255) < 4);
if ($t1) { break 1; }
C138::f138($l1);
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1601::f1601($l0, unpack('V', $__astroPHP_M, $t2)[1]);
break 2;
} while (false);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l11 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 16; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 16; $t8 = 110; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$l5 = ($l11 & 0xFFFFFFFF);
$l4 = ($l4 + $l5) & 0xFFFFFFFF;
$l6 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$l7 = ($l6 - $l5) & 0xFFFFFFFF;
$t9 = C1771::f1771($l4, $l7, ($l2 + 16) & 0xFFFFFFFF, 1);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C500::f500(($l2 + 8) & 0xFFFFFFFF, $l4, ($l7 + 4294967295) & 0xFFFFFFFF, 2576914325 >> (((($l3 << (3 & 31)) & 0xFFFFFFFF) & 248) & 31), (int)((($l10 & 4294967296) !== 0)), unpack('V', $__astroPHP_M, $t11)[1]);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l8 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l9 = unpack('V', $__astroPHP_M, $t13)[1];
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = (((((((unpack('P', $__astroPHP_M, $t14)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t15) { break 1; }
$t16 = $l1 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (((ord($__astroPHP_M[$t16])) & 1) === 0);
if ($t17) { break 1; }
$t18 = $l1 + 288; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l11 = unpack('P', $__astroPHP_M, $t18)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t19 = $l1 + 292; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 548; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l11 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 24; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 296; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 288; $t27 = $l11; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l0 + 28; $t29 = $l3; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l0 + 24; $t31 = 4294967295; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 20; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 16; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 12; $t37 = $l8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 8; $t39 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1902::f1902(1080088);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
