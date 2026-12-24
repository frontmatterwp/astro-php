<?php
namespace AstroPHP\Internal\Generated;
final class C520 {
public static function f520($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$l4 = ($l8 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 108);
if ($t2) { break 1; }
C149::f149($l1, 108);
} while (false);
$t3 = $l1 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 32; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l8 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 553; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l5 = ord($__astroPHP_M[$t12]);
$t13 = $l1 + 553; $t14 = $l5 | 1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
C173::f173(($l2 + 8) & 0xFFFFFFFF, $l1, 131, 100, $l4, $l3);
$t15 = $l1 + 553; $t16 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
do {
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) !== 1);
if ($t18) { break 1; }
$t19 = $l2 + 28; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 548; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
C521::f521(($l2 + 32) & 0xFFFFFFFF, ($l1 + 268) & 0xFFFFFFFF, $l4, unpack('V', $__astroPHP_M, $t19)[1], unpack('V', $__astroPHP_M, $t20)[1]);
} while (false);
do {
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) === 131);
if ($t22) { break 1; }
C149::f149($l1, 131);
} while (false);
$t23 = $l1 + 292; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 548; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t26 = $l2 + 32; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l8 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 40; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 296; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l8; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 548; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l5 = unpack('V', $__astroPHP_M, $t32)[1];
do {
do {
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l6 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l3 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l7 >= 28);
if ($t36) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l7 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l3 + 16; $t40 = $l7; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l1 = $l7;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t41 = $l3;
if ($t41) { break 1; }
$t42 = C1786::f1786($l6, 4, 28);
$l1 = $t42;
} while (false);
do {
$l1 = $l1;
$t43 = $l1;
if ($t43) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = $l1 + 4; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1 + 24; $t49 = 4294967295; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 8; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 8; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l2 + 16; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 16; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l0 + 4; $t57 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0; $t59 = 10; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
