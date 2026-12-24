<?php
namespace AstroPHP\Internal\Generated;
final class C505 {
public static function f505($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
C469::f469($l2, $l1, ord($__astroPHP_M[$t0]));
$t1 = $l2 + 21; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l13 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l14 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 296; $t7 = $l14; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l1 + 288; $t9 = $l13; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
do {
do {
$t10 = $l1 + 160; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 1; }
C138::f138($l1);
$t12 = $l1 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C1602::f1602($l0, unpack('V', $__astroPHP_M, $t12)[1]);
break 2;
} while (false);
$t13 = $l1 + 308; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 304; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
do {
do {
do {
do {
do {
$l8 = ($l13 & 0xFFFFFFFF);
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$t15 = ($l5 < $l9);
if ($t15) { break 1; }
$t16 = ($l5 > $l6);
if ($t16) { break 1; }
do {
$t17 = ($l9 === $l6);
if ($t17) { break 1; }
do {
$t18 = ($l9 === 0);
if ($t18) { break 1; }
$t19 = (($l7 + $l9) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (__s32((__s8_32(ord($__astroPHP_M[$t19])))) <= __s32(4294967231));
if ($t20) { break 3; }
} while (false);
$t21 = ($l5 === $l6);
if ($t21) { break 1; }
$t22 = (($l7 + $l5) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (__s32((__s8_32(ord($__astroPHP_M[$t22])))) <= __s32(4294967231));
if ($t23) { break 2; }
} while (false);
$l10 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
$l11 = ($l5 + 1) & 0xFFFFFFFF;
$t24 = ($l10 < $l11);
if ($t24) { break 5; }
$t25 = ($l6 < $l10);
if ($t25) { break 5; }
$t26 = ($l11 === $l6);
if ($t26) { break 4; }
$t27 = $l11;
if ($t27) { break 2; }
break 3;
} while (false);
C1898::f1898($l7, $l6, $l9, $l5, 1080120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = (($l7 + $l11) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (__s32((__s8_32(ord($__astroPHP_M[$t28])))) <= __s32(4294967231));
if ($t29) { break 3; }
} while (false);
$t30 = ($l6 === $l10);
if ($t30) { break 1; }
$t31 = (($l7 + $l10) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (__s32((__s8_32(ord($__astroPHP_M[$t31])))) <= __s32(4294967231));
if ($t32) { break 2; }
} while (false);
do {
$t33 = (((((($l14 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t33) { break 1; }
$t34 = $l1 + 298; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (((ord($__astroPHP_M[$t34])) & 1) === 0);
if ($t35) { break 1; }
C150::f150($l1, $l8, $l10);
} while (false);
$l6 = ($l5 - $l9) & 0xFFFFFFFF;
$l5 = ($l7 + $l9) & 0xFFFFFFFF;
$t36 = $l1 + 292; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 548; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C151::f151($l2, $l1);
$t39 = $l2; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l13 = unpack('P', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 296; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 288; $t44 = $l13; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
do {
do {
$t45 = (($l3 & 1) === 0);
if ($t45) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$t46 = $l1 + 356; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = (((ord($__astroPHP_M[$t46])) & 1) === 0);
if ($t47) { break 1; }
$t48 = C497::f497($l1, $l9, $l5, $l6, $l11, ($l7 + $l11) & 0xFFFFFFFF, ($l10 - $l11) & 0xFFFFFFFF);
$l3 = $t48;
} while (false);
$l9 = $l3;
$l7 = ($l7 + $l8) & 0xFFFFFFFF;
$l11 = ($l10 - $l8) & 0xFFFFFFFF;
do {
$t49 = (($l4 & 144) !== 144);
if ($t49) { break 1; }
$t50 = C506::f506($l8, $l10);
$l12 = $t50;
do {
$t51 = $l1 + 328; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 320; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l3 !== (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t54 = $l1 + 324; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = (((unpack('V', $__astroPHP_M, $t54)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t56 = $l12; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 328; $t58 = ($l3 + 1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
$t59 = $l0 + 32; $t60 = 4294967295; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 28; $t62 = $l11; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 24; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 20; $t66 = $l4; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
$t67 = $l0 + 16; $t68 = $l9; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 12; $t70 = $l6; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 8; $t72 = $l5; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 4; $t74 = $l10; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = $l8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 2;
} while (false);
C1898::f1898($l7, $l6, $l11, $l10, 1080136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
