<?php
namespace AstroPHP\Internal\Generated;
final class C958 {
public static function f958($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
C114::f114(($l2 + 20) & 0xFFFFFFFF, $l4, 0, 4, 24);
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 1);
if ($t4) { break 1; }
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$l7 = ($l3 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$l1 = $l3;
$l3 = $l5;
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l9 = $l3;
$l1 = $l1;
$t7 = ($l1 === $l7);
if ($t7) { break 2; }
$t8 = ($l8 >= $l5);
if ($t8) { break 4; }
$l10 = (int)(($l1 !== $l7));
$l11 = ($l10) ? 24 : 0;
$l3 = ($l6 + (__mul32($l8, 24))) & 0xFFFFFFFF;
do {
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) === 4294967295);
if ($t10) { break 1; }
C1859::f1859(($l2 + 20) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t11 = $l2 + 20; $t12 = 4294967295; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$t13 = $l1 + 12; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l14 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 20; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l12 = ord($__astroPHP_M[$t14]);
$t15 = $l2 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l13 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 16; $t17 = $l13; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l15 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 8; $t20 = $l15; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l3 + 8; $t22 = $l13; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3; $t24 = $l15; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l3 + 20; $t26 = $l12; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l3 + 12; $t28 = $l14; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$l1 = ($l1 + $l11) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l3 = $l9;
$l8 = ($l8 + $l10) & 0xFFFFFFFF;
$t29 = $l9;
if ($t29) { continue 1; }
break;
}
} while (false);
$t30 = $l0 + 8; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t36 = $l2 + 28; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
C1851::f1851($l5, unpack('V', $__astroPHP_M, $t36)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l8, $l5, 1079508);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
