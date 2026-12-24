<?php
namespace AstroPHP\Internal\Generated;
final class C1785 {
public static function f1785($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 !== $l4);
if ($t2) { break 1; }
$l1 = (($l1 > 8)) ? $l1 : 8;
$l5 = (int)((__s32($l1) > __s32(4294967295)));
$t3 = ($l5 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l6 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 <= $l7);
if ($t7) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l7 = ($l7 - $l1) & 0xFFFFFFFF;
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l7 < (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l3 + 16; $t11 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l4 = $l7;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t12 = $l3;
if ($t12) { break 1; }
$t13 = C1786::f1786($l6, $l5, $l1);
$l4 = $t13;
} while (false);
$l4 = $l4;
$t14 = ($l4 === 0);
if ($t14) { break 3; }
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l4 = ($l4 + $l1) & 0xFFFFFFFF;
break 8;
} while (false);
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? $l1 : $l3;
$l7 = (($l1 > 8)) ? $l1 : 8;
$l1 = ($l7 + $l3) & 0xFFFFFFFF;
$t19 = ($l1 < $l7);
if ($t19) { break 3; }
$l8 = (int)((__s32($l1) > __s32(4294967295)));
$t20 = ($l8 === 0);
if ($t20) { break 4; }
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l9 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l10 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l10 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l11 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l11 !== $l4);
if ($t25) { break 5; }
$l5 = 0;
$t26 = (__s32($l7) < __s32(0));
if ($t26) { break 6; }
do {
do {
$t27 = ($l7 <= $l11);
if ($t27) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l7 = ($l11 - $l7) & 0xFFFFFFFF;
$t28 = $l10; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l7 < (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
$t30 = $l10 + 16; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l5 = $l7;
} while (false);
$l7 = $l5;
$t32 = ($l7 === 0);
if ($t32) { break 5; }
do {
$t33 = $l3;
if ($t33) { break 1; }
$l5 = $l7;
break 7;
} while (false);
__copy($__astroPHP_M, $l7, $l4, $l3);
$l5 = $l7;
break 6;
} while (false);
C1904::f1904(1139700, 57, ($l2 + 15) & 0xFFFFFFFF, 1139840, 1139760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1903::f1903(1139700, 57, 1139776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1139700, 57, ($l2 + 15) & 0xFFFFFFFF, 1139840, 1139792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t34 = $l9 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l5 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l5 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l11 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l1 <= $l11);
if ($t36) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l11 = ($l11 - $l1) & 0xFFFFFFFF;
$t37 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l11 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l5 + 16; $t40 = $l11; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l7 = $l11;
} while (false);
$l5 = $l7;
$l7 = $l5;
do {
$t41 = $l5;
if ($t41) { break 1; }
$t42 = C1786::f1786($l9, $l8, $l1);
$l7 = $t42;
} while (false);
do {
$l7 = $l7;
$t43 = $l7;
if ($t43) { break 1; }
$l5 = 0;
break 2;
} while (false);
do {
$t44 = ($l3 === 0);
if ($t44) { break 1; }
__copy($__astroPHP_M, $l7, $l4, $l3);
} while (false);
$l5 = $l7;
} while (false);
$l3 = $l5;
$t45 = ($l3 === 0);
if ($t45) { break 2; }
$t46 = $l0; $t47 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = ($l3 + (($l6 - $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
} while (false);
$t50 = $l0 + 8; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1855::f1855($l8, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
