<?php
namespace AstroPHP\Internal\Generated;
final class C916 {
public static function f916($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 308; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 304; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l1 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l6 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = ($l4 > $l6);
if ($t4) { break 1; }
$l7 = (int)(($l4 === $l6));
break 2;
} while (false);
$t5 = (($l5 + $l6) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967231)));
} while (false);
$t6 = $l7;
if ($t6) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l4 = ($l4 - $l6) & 0xFFFFFFFF;
$l5 = ($l5 + $l6) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
do {
do {
$l5 = $l5;
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$t8 = C1770::f1770($l5, $l4, 1079680, 3);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
do {
$t10 = ($l4 > 3);
if ($t10) { break 1; }
$l7 = (int)(($l4 === 3));
break 2;
} while (false);
$t11 = $l5 + 3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l7 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t11])))) > __s32(4294967231)));
} while (false);
do {
do {
do {
$t12 = ($l7 === 0);
if ($t12) { break 1; }
C1896::f1896(($l3 + 16) & 0xFFFFFFFF, ($l5 + 3) & 0xFFFFFFFF, ($l4 + 4294967293) & 0xFFFFFFFF, 1079700, 3);
C136::f136(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$l7 = 0;
$l8 = 255;
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== 1);
if ($t14) { break 5; }
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l9 = unpack('V', $__astroPHP_M, $t15)[1];
$l7 = ($l9 + 3) & 0xFFFFFFFF;
$t16 = ($l9 > 4294967292);
if ($t16) { break 2; }
$t17 = ($l7 > $l4);
if ($t17) { break 2; }
do {
$t18 = ($l4 === 3);
if ($t18) { break 1; }
$t19 = $l5 + 3; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (__s32((__s8_32(ord($__astroPHP_M[$t19])))) < __s32(4294967232));
if ($t20) { break 3; }
$t21 = ($l7 === $l4);
if ($t21) { break 1; }
$t22 = (($l5 + $l7) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (__s32((__s8_32(ord($__astroPHP_M[$t22])))) <= __s32(4294967231));
if ($t23) { break 3; }
} while (false);
do {
do {
$t24 = $l1 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l10 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l10 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l8 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l8 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l11 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l11 >= 16);
if ($t27) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l11 = (($l11 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t28 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l11 < (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
$t30 = $l8 + 16; $t31 = $l11; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l4 = $l11;
} while (false);
$l8 = $l4;
$l4 = $l8;
do {
$t32 = $l8;
if ($t32) { break 1; }
$t33 = C1786::f1786($l10, 4, 16);
$l4 = $t33;
} while (false);
$l8 = $l4;
$t34 = ($l8 === 0);
if ($t34) { break 3; }
$t35 = $l8 + 12; $t36 = $l9; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l8 + 8; $t38 = ($l5 + 3) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l6 = ((($l6 + $l7) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$t39 = $l8 + 4; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l8; $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 64; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 48; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 56; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l6) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = C461::f461($l1);
$l6 = $t48;
$t49 = $l1 + 208; $t50 = $l6; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l1 + 72; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l12 = ((unpack('P', $__astroPHP_M, $t51)[1]) & -256) | ($l6 & 255);
$t52 = $l1 + 72; $t53 = $l12; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 56; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 48; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l1 + 64; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l13 = unpack('P', $__astroPHP_M, $t56)[1];
$l14 = (((((unpack('V', $__astroPHP_M, $t54)[1]) - (unpack('V', $__astroPHP_M, $t55)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t57 = $l1 + 64; $t58 = $l14; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
do {
$t59 = $l1 + 200; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l6 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 184; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l2 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l6 >= $l2);
if ($t61) { break 1; }
$l7 = ($l13 & 0xFFFFFFFF);
$l6 = ($l6 << (4 & 31)) & 0xFFFFFFFF;
$l4 = ((($l2 << (4 & 31)) & 0xFFFFFFFF) - $l6) & 0xFFFFFFFF;
$t62 = $l1 + 180; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l6 = ((($l6 + (unpack('V', $__astroPHP_M, $t62)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t63 = $l6; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = (($l6 + 5) & 0xFFFFFFFF); $t66 = 0; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
$l5 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l4 = $l5;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$t67 = $l5;
if ($t67) { continue 1; }
break;
}
$t68 = $l1 + 200; $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
} while (false);
$t70 = $l1 + 288; $t71 = $l14; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l1 + 72; $t73 = 0; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l1 + 64; $t75 = 0; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l1 + 204; $t77 = 0; if ($t76 < 0 || $t76 + 2 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255);
$t78 = $l1 + 296; $t79 = $l12; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$l7 = $l8;
$l8 = 7;
break 5;
} while (false);
C1898::f1898($l5, $l4, 3, $l4, 1082368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l5, $l4, 3, $l7, 1082384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$l8 = 255;
} while (false);
$t80 = $l0 + 4; $t81 = $l7; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = $l8; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
