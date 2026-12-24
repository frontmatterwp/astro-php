<?php
namespace AstroPHP\Internal\Generated;
final class C277 {
public static function f277($l0, $l1, $l2, $l3, $l4) {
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
$l13 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l3 = 0;
$l4 = 0;
$l6 = 0;
$l7 = 1079152;
break 2;
} while (false);
do {
do {
$t1 = ($l3 < 15);
if ($t1) { break 1; }
do {
$t2 = ($l3 <= 536870911);
if ($t2) { break 1; }
$l6 = 1;
break 3;
} while (false);
$l3 = __divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7);
$l3 = (1 << (((32 - (__clz32((($l3 - ((int)(($l3 !== 0)))) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
$l6 = 0;
break 2;
} while (false);
$l3 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
$l6 = 0;
} while (false);
$l6 = $l6;
$l7 = $l3;
do {
do {
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l6;
if ($t4) { break 2; }
} while (false);
do {
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$l4 = $l7;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l7 = 0;
break 5;
} while (false);
$l13 = __mul64($l2, $l7);
$t6 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
if ($t6) { break 2; }
$l8 = ($l13 & 0xFFFFFFFF);
$t7 = ($l8 > 4294967288);
if ($t7) { break 2; }
$l9 = 0;
$l10 = ($l7 + 8) & 0xFFFFFFFF;
$l11 = (($l8 + 7) & 0xFFFFFFFF) & 4294967288;
$l8 = ($l10 + $l11) & 0xFFFFFFFF;
$t8 = ($l8 < $l10);
if ($t8) { break 3; }
$l6 = $l11;
$l3 = $l8;
$l9 = (($l8 > 2147483640)) ? 0 : 8;
break 3;
} while (false);
C1871::f1871(1079718, 57, 1079748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
} while (false);
$l3 = $l3;
$l8 = $l6;
do {
do {
do {
do {
$l9 = $l9;
$t9 = ($l9 === 0);
if ($t9) { break 1; }
$l6 = 0;
do {
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l12 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l12 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l10 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l11 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 > $l11);
if ($t13) { break 1; }
$l6 = 0;
$l11 = (($l11 - $l3) & 0xFFFFFFFF) & ((0 - $l9) & 0xFFFFFFFF);
$t14 = $l10; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l11 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l10 + 16; $t17 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l6 = $l11;
} while (false);
$l10 = $l6;
$l6 = $l10;
do {
$t18 = $l10;
if ($t18) { break 1; }
$t19 = C1786::f1786($l12, $l9, $l3);
$l6 = $t19;
} while (false);
$l6 = $l6;
$t20 = $l6;
if ($t20) { break 3; }
$t21 = $l4;
if ($t21) { break 2; }
$l4 = 0;
$l6 = $l9;
$l3 = $l3;
break 4;
} while (false);
do {
$t22 = $l4;
if ($t22) { break 1; }
$l4 = 0;
$l6 = 0;
break 4;
} while (false);
C1871::f1871(1079718, 57, 1079748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1855::f1855($l9, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l6 + $l8) & 0xFFFFFFFF;
$l3 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l6 = $l3;
$l3 = (($l3 < 8)) ? $l3 : (__mul32(($l7 >> (3 & 31)), 7));
} while (false);
$l3 = $l3;
$l6 = $l6;
do {
do {
$l4 = $l4;
$t23 = $l4;
if ($t23) { break 1; }
$l7 = $l3;
$l6 = $l6;
$l9 = 0;
break 2;
} while (false);
$t24 = $l5 + 28; $t25 = 0; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l5 + 24; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l5 + 20; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l5 + 16; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C1795::f1795(($l5 + 8) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
do {
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l3 === 0);
if ($t33) { break 1; }
$t34 = $l5 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
__fill($__astroPHP_M, unpack('V', $__astroPHP_M, $t34)[1], 255, $l3);
} while (false);
$t35 = $l5 + 28; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l5 + 24; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l7 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5 + 20; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l5 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l9 = unpack('V', $__astroPHP_M, $t38)[1];
} while (false);
$l3 = $l4;
$l4 = $l7;
$l6 = $l6;
$l7 = $l9;
} while (false);
$l6 = $l6;
$l4 = $l4;
$l3 = $l3;
do {
do {
$l7 = $l7;
$t39 = $l7;
if ($t39) { break 1; }
$t40 = $l0 + 8; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = 0; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = $l0 + 24; $t47 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 20; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 16; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 12; $t53 = $l7; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 8; $t55 = 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0 + 4; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
