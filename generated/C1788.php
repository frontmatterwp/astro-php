<?php
namespace AstroPHP\Internal\Generated;
final class C1788 {
public static function f1788($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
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
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 !== $l3);
if ($t2) { break 1; }
do {
do {
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 >= 8);
if ($t6) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l5 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l2 + 16; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l3 = $l5;
} while (false);
$l2 = $l3;
$l3 = $l2;
do {
$t11 = $l2;
if ($t11) { break 1; }
$t12 = C1786::f1786($l4, 1, 8);
$l3 = $t12;
} while (false);
$l3 = $l3;
$t13 = ($l3 === 0);
if ($t13) { break 2; }
$t14 = $l0 + 4; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
break 7;
} while (false);
$l5 = ($l2 - $l3) & 0xFFFFFFFF;
$l4 = (($l5 > 8)) ? $l5 : 8;
$l2 = ($l4 + $l5) & 0xFFFFFFFF;
$t18 = ($l2 < $l4);
if ($t18) { break 2; }
$l6 = (int)((__s32($l2) > __s32(4294967295)));
$t19 = ($l6 === 0);
if ($t19) { break 3; }
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l8 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l9 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l10 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l10 !== $l3);
if ($t24) { break 4; }
$l11 = 0;
$t25 = (__s32($l4) < __s32(0));
if ($t25) { break 5; }
do {
do {
$t26 = ($l4 <= $l10);
if ($t26) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l4 = ($l10 - $l4) & 0xFFFFFFFF;
$t27 = $l9; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l4 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l9 + 16; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l11 = $l4;
} while (false);
$l4 = $l11;
$t31 = ($l4 === 0);
if ($t31) { break 4; }
do {
$t32 = $l5;
if ($t32) { break 1; }
$l11 = $l4;
break 6;
} while (false);
__copy($__astroPHP_M, $l4, $l3, $l5);
$l11 = $l4;
break 5;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1903::f1903(1139700, 57, 1139808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1139700, 57, ($l1 + 15) & 0xFFFFFFFF, 1139840, 1139824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t33 = $l8 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l11 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l11 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l10 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l2 <= $l10);
if ($t35) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l10 = ($l10 - $l2) & 0xFFFFFFFF;
$t36 = $l11; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l10 < (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l11 + 16; $t39 = $l10; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l4 = $l10;
} while (false);
$l11 = $l4;
$l4 = $l11;
do {
$t40 = $l11;
if ($t40) { break 1; }
$t41 = C1786::f1786($l8, $l6, $l2);
$l4 = $t41;
} while (false);
do {
$l4 = $l4;
$t42 = $l4;
if ($t42) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t43 = ($l5 === 0);
if ($t43) { break 1; }
__copy($__astroPHP_M, $l4, $l3, $l5);
} while (false);
$l11 = $l4;
} while (false);
$l5 = $l11;
$t44 = ($l5 === 0);
if ($t44) { break 2; }
$t45 = $l0; $t46 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 4; $t48 = ($l5 + (($l7 - $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l3 = ($l5 + $l2) & 0xFFFFFFFF;
} while (false);
$t49 = $l0 + 8; $t50 = $l3; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1855::f1855($l6, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
