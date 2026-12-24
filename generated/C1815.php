<?php
namespace AstroPHP\Internal\Generated;
final class C1815 {
public static function f1815($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = C1832::f1832(1);
$t1 = $t0 & 255;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 1; } else { break 2; }
} while (false);
$t2 = 0 + 1173764; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (__s32($l6) <= __s32(4294967295));
if ($t3) { break 4; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t4 = (__s32($l7) < __s32($l6));
if ($t4) { break 5; }
$t5 = 0 + 1173764; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = 0 + 1173768; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 2; }
$t9 = 0 + 1173764; $t10 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 3;
} while (false);
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
(__indirect(unpack('V', $__astroPHP_M, $t11)[1], 'I32,I32->'))($l5, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
(__indirect(unpack('V', $__astroPHP_M, $t12)[1], 'I32,I32->'))(($l5 + 8) & 0xFFFFFFFF, $l0);
$t13 = $l5 + 29; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l5 + 28; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l5 + 24; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l5 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = 0 + 1173768; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = 0 + 1173772; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (unpack('V', $__astroPHP_M, $t23)[1]) + 20; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
(__indirect(unpack('V', $__astroPHP_M, $t24)[1], 'I32,I32->'))(unpack('V', $__astroPHP_M, $t22)[1], ($l5 + 16) & 0xFFFFFFFF);
$t25 = 0 + 1173764; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = 0 + 1173764; $t27 = ($l5 + 4294967295) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = (__s32($l5) <= __s32(0));
if ($t28) { break 4; }
} while (false);
$t29 = 0 + 1173756; $t30 = 0; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l3;
if ($t31) { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1903::f1903(1151272, 28, 1151300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1151348, 77, 1151388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1817::f1817($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
