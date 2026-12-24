<?php
namespace AstroPHP\Internal\Generated;
final class C644 {
public static function f644($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l6 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l7 & 255) !== 143);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; $t4 = __shru64((unpack('P', $__astroPHP_M, $t2)[1]), 32); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t5 = $l6 + 48; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l16 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 56; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l16; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
} while (false);
C648::f648(($l6 + 48) & 0xFFFFFFFF, $l1, $l4);
$t11 = $l6 + 52; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l8 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l6 + 44; $t13 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l6 + 48; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l9 = ord($__astroPHP_M[$t14]);
$t15 = $l6 + 40; $t16 = $l9; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l6 + 56; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l10 = ord($__astroPHP_M[$t17]);
do {
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l11 = ((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF);
$t19 = (($l11 & 255) === 126);
if ($t19) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l16 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 292; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 548; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t24 = $l6 + 48; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l17 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l6 + 56; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 296; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l1 + 288; $t29 = $l17; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$l13 = ($l16 & 0xFFFFFFFF);
$l14 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$l12 = 1;
} while (false);
$l12 = $l12;
$l14 = $l14;
$l13 = $l13;
do {
do {
do {
$t30 = (($l7 & 255) === 143);
if ($t30) { break 1; }
$t31 = $l1 + 296; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l15 = ((unpack('P', $__astroPHP_M, $t31)[1]) & 0xFFFFFFFF);
$t32 = (($l15 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t32 === 0) { break 1; } elseif ($t32 === 1) { break 2; } elseif ($t32 === 2) { break 2; } elseif ($t32 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t33 = $l4 + 16; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = (((ord($__astroPHP_M[$t33])) & 33) === 0);
if ($t34) { break 1; }
C393::f393($l1, $l4, 61406, 0);
} while (false);
C651::f651($l6, $l1, $l2, $l3, (int)((($l7 & 255) === 143)), $l9, $l8, $l10 & 1, (int)((($l11 & 255) === 126)), $l4, $l5);
$t35 = $l6 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
$l4 = 1;
break 2;
} while (false);
do {
$l7 = (int)((($l15 & 255) !== 96));
$t36 = $l7;
if ($t36) { break 1; }
$t37 = $l1 + 288; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 548; $t39 = __shru64((unpack('P', $__astroPHP_M, $t37)[1]), 32); if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t40 = $l6 + 48; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l16 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l6 + 56; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 296; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l1 + 288; $t45 = $l16; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
} while (false);
do {
$t46 = $l7;
if ($t46) { break 1; }
$t47 = ($l12 === 0);
if ($t47) { break 1; }
C1742::f1742(($l6 + 32) & 0xFFFFFFFF, $l13, $l14, 1);
$t48 = $l6 + 32; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l6 + 36; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = C665::f665(unpack('V', $__astroPHP_M, $t48)[1], unpack('V', $__astroPHP_M, $t49)[1]);
$l3 = $t50;
do {
$t51 = $l1 + 328; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 320; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l7 !== (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t54 = $l1 + 324; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = (((unpack('V', $__astroPHP_M, $t54)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t56 = $l3; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 328; $t58 = ($l7 + 1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
do {
$t59 = $l4 + 17; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = (ord($__astroPHP_M[$t59])) & 64;
if ($t60) { break 1; }
$t61 = $l6 + 56; $t62 = $l14; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l6 + 52; $t64 = $l13; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l6 + 48; $t66 = $l12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C654::f654(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l10 & 1, ($l6 + 48) & 0xFFFFFFFF, (int)((($l15 & 255) === 96)), $l4, $l5);
$t67 = $l6 + 12; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l6 + 8; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$l4 = ord($__astroPHP_M[$t68]);
break 2;
} while (false);
do {
$t69 = ($l12 === 0);
if ($t69) { break 1; }
$t70 = C666::f666($l13, $l14);
$l13 = $t70;
do {
$t71 = $l1 + 328; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l7 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l1 + 320; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l7 !== (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t74 = $l1 + 324; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = (((unpack('V', $__astroPHP_M, $t74)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t76 = $l13; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 328; $t78 = ($l7 + 1) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
$t79 = C1571::f1571(($l6 + 40) & 0xFFFFFFFF, 1079538, 11);
$l13 = $t79;
do {
$l7 = $l10 & 1;
$t80 = $l7;
if ($t80) { break 1; }
$t81 = ($l13 === 0);
if ($t81) { break 1; }
C1504::f1504(($l6 + 24) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
$t82 = $l6 + 24; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l6 + 28; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = C667::f667(unpack('V', $__astroPHP_M, $t82)[1], unpack('V', $__astroPHP_M, $t83)[1]);
$l14 = $t84;
do {
$t85 = $l1 + 328; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l13 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l1 + 320; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l13 !== (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t88 = $l1 + 324; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = (((unpack('V', $__astroPHP_M, $t88)[1]) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t90 = $l14; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1 + 328; $t92 = ($l13 + 1) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
C657::f657(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l7, (int)((($l15 & 255) === 96)), $l4, $l5);
$t93 = $l6 + 20; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l1 = unpack('V', $__astroPHP_M, $t93)[1];
$l4 = 3;
} while (false);
$t94 = $l0 + 4; $t95 = $l1; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0; $t97 = $l4; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255);
$__astroPHP_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
