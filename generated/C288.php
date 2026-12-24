<?php
namespace AstroPHP\Internal\Generated;
final class C288 {
public static function f288($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = (__s32((($l2 - $l5) & 0xFFFFFFFF)) >= __s32(1));
if ($t1) { break 1; }
$l6 = ($l5 - $l2) & 0xFFFFFFFF;
$l5 = ($l6 << (1 & 31)) & 0xFFFFFFFF;
$l5 = (($l5 > 16)) ? $l5 : 16;
$l7 = (int)((__s32($l5) > __s32(4294967295)));
$t2 = ($l7 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = $l1 + 216; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l8 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l9 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l10 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 <= $l10);
if ($t6) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l10 = ($l10 - $l5) & 0xFFFFFFFF;
$t7 = $l9; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l10 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l9 + 16; $t10 = $l10; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l11 = $l10;
} while (false);
$l9 = $l11;
$l11 = $l9;
do {
$t11 = $l9;
if ($t11) { break 1; }
$t12 = C1786::f1786($l8, $l7, $l5);
$l11 = $t12;
} while (false);
$l11 = $l11;
$t13 = ($l11 === 0);
if ($t13) { break 3; }
$t14 = $l4 + 20; $t15 = $l8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 12; $t17 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 8; $t19 = $l11; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 16; $t21 = ($l11 + $l5) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
do {
$t22 = ($l5 >= $l6);
if ($t22) { break 1; }
C1785::f1785(($l4 + 8) & 0xFFFFFFFF, $l6);
} while (false);
do {
$t23 = ($l6 === 0);
if ($t23) { break 1; }
$t24 = $l4 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t24)[1], $l2, $l6);
} while (false);
$t25 = $l4 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l4 + 12; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l6) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l4 + 32; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l4 + 24; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
C293::f293($l4, $l1, ($l4 + 24) & 0xFFFFFFFF, $l3);
$t34 = $l4; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1079900, 30, ($l4 + 47) & 0xFFFFFFFF, 1080008, 1079932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
