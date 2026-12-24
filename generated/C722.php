<?php
namespace AstroPHP\Internal\Generated;
final class C722 {
public static function f722($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l8 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l15 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l8 + 32) & 0xFFFFFFFF, $l1);
$t8 = $l8 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l15 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l8 + 40; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l15; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C177::f177(($l8 + 24) & 0xFFFFFFFF, $l1, 1);
$t14 = $l8 + 28; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l9 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l8 + 24; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l10 = ord($__astroPHP_M[$t15]);
do {
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l11 = ((unpack('P', $__astroPHP_M, $t16)[1]) & 0xFFFFFFFF);
$t17 = (($l11 & 255) === 133);
if ($t17) { break 1; }
C154::f154(($l8 + 16) & 0xFFFFFFFF, $l11);
$t18 = $l8 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l8 + 20; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l15 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = C155::f155(1081287, 1, unpack('V', $__astroPHP_M, $t18)[1], unpack('V', $__astroPHP_M, $t19)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
C144::f144($l1, $t21);
} while (false);
$t22 = $l1 + 292; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; $t24 = unpack('V', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C151::f151(($l8 + 32) & 0xFFFFFFFF, $l1);
$t25 = $l8 + 32; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l15 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l8 + 40; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 296; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l1 + 288; $t30 = $l15; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
C152::f152(($l8 + 8) & 0xFFFFFFFF, $l1, 6);
$t31 = $l1 + 548; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l8 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l11 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l8 + 8; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l12 = ord($__astroPHP_M[$t33]);
do {
do {
$t34 = $l1 + 544; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l13 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l13 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l4 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l14 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l14 >= 44);
if ($t37) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l14 = (($l14 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t38 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l14 < (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
$t40 = $l4 + 16; $t41 = $l14; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = $l14;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t42 = $l4;
if ($t42) { break 1; }
$t43 = C1786::f1786($l13, 4, 44);
$l1 = $t43;
} while (false);
do {
$l1 = $l1;
$t44 = $l1;
if ($t44) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = $l1 + 40; $t46 = $l5; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l1 + 32; $t48 = 4294967295; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l1 + 24; $t50 = $l12; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l1 + 16; $t52 = $l10; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l1 + 12; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 8; $t56 = $l6; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$t57 = $l1 + 4; $t58 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1; $t60 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1 + 28; $t62 = $l11; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 20; $t64 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 4; $t66 = $l1; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0; $t68 = 8; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$__astroPHP_G0 = ($l8 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
