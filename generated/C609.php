<?php
namespace AstroPHP\Internal\Generated;
final class C609 {
public static function f609($l0) {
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
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 109);
if ($t2) { break 1; }
C149::f149($l0, 109);
} while (false);
$l2 = ($l7 & 0xFFFFFFFF);
$t3 = $l0 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t6 = $l1 + 64; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l8 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 72; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l0 + 288; $t11 = $l8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 553; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l3 = ord($__astroPHP_M[$t12]);
$t13 = $l0 + 553; $t14 = ($l3 & 119) | 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
C750::f750(($l1 + 32) & 0xFFFFFFFF, $l0);
$t15 = $l0 + 553; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l1 + 56; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 24; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 48; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 16; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
do {
$t23 = $l0 + 296; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l3 = ((unpack('P', $__astroPHP_M, $t23)[1]) & 0xFFFFFFFF);
$t24 = (($l3 & 255) === 132);
if ($t24) { break 1; }
C154::f154(($l1 + 8) & 0xFFFFFFFF, $l3);
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l0 + 288; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l8 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = C155::f155(1081286, 1, unpack('V', $__astroPHP_M, $t25)[1], unpack('V', $__astroPHP_M, $t26)[1], ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), $l2, ((__shru64($l7, 32)) & 0xFFFFFFFF));
C144::f144($l0, $t28);
} while (false);
$t29 = $l0 + 292; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 548; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t32 = $l1 + 64; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l7 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 72; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l0 + 296; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l0 + 288; $t37 = $l7; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l0 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
do {
do {
$t39 = $l0 + 544; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l5 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l3 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l6 >= 44);
if ($t42) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l6 = (($l6 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t43 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l6 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
$t45 = $l3 + 16; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l0 = $l6;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t47 = $l3;
if ($t47) { break 1; }
$t48 = C1786::f1786($l5, 4, 44);
$l0 = $t48;
} while (false);
do {
$l0 = $l0;
$t49 = $l0;
if ($t49) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = $l0 + 4; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 32; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l0 + 40; $t58 = 4294967295; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 40; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 16; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 16; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0 + 24; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l1 + 24; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l0 + 32; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
