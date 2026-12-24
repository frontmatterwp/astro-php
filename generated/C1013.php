<?php
namespace AstroPHP\Internal\Generated;
final class C1013 {
public static function f1013($l0, $l1, $l2) {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$l6 = (int)(($l5 === 4294967294));
$l7 = ($l6) ? $l4 : $l1;
$t2 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l7 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) < 129);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) > 64);
if ($t9) { break 2; }
} while (false);
do {
$t10 = $l6;
if ($t10) { break 1; }
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l3 + 48; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 44; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l1 = $l1;
break 15;
} while (false);
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
do {
do {
$t17 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 4294967295);
if ($t18) { break 1; }
$t19 = $l4 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$l6 = $l1;
$l9 = 4294967295;
do {
do {
$t20 = $l1;
if ($t20 === 0) { break 17; } elseif ($t20 === 1) { break 1; } else { break 2; }
} while (false);
$t21 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l10 = unpack('V', $__astroPHP_M, $t21)[1];
$l6 = 1;
break 3;
} while (false);
do {
do {
do {
$t22 = $l1;
if ($t22) { break 1; }
$l6 = 4;
$l9 = 0;
break 2;
} while (false);
C87::f87();
do {
$l9 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t23 = C83::f83($l9, 4);
$l6 = $t23;
$t24 = $l6;
if ($t24) { break 1; }
$l6 = $l9;
$l9 = 4;
$l10 = 1;
break 3;
} while (false);
$l6 = $l6;
$l9 = $l1;
} while (false);
$l10 = 0;
} while (false);
$l9 = $l9;
$l6 = $l6;
$t25 = $l10;
if ($t25) { break 4; }
do {
$t26 = $l1;
if ($t26) { break 1; }
$l10 = 0;
break 15;
} while (false);
$l10 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t27 = ($l10 === 0);
if ($t27) { break 13; }
__copy($__astroPHP_M, $l6, $l8, $l10);
break 13;
} while (false);
$l10 = $l1;
$t28 = $l4 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
} while (false);
$l9 = 4294967295;
break 13;
} while (false);
$t29 = $l7 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l8 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l2 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l11 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l7 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l12 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l7 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l10 = unpack('V', $__astroPHP_M, $t32)[1];
$l13 = $l10;
$l6 = $l13;
$l9 = 4294967295;
do {
do {
do {
$t33 = $l10;
if ($t33 === 0) { break 3; } elseif ($t33 === 1) { break 1; } else { break 2; }
} while (false);
$t34 = $l12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$l6 = 1;
$l9 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t35 = $l13;
if ($t35) { break 1; }
$l1 = 4;
$l6 = 0;
break 2;
} while (false);
C87::f87();
do {
$l6 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$t36 = C83::f83($l6, 4);
$l1 = $t36;
$t37 = $l1;
if ($t37) { break 1; }
$l1 = $l6;
$l6 = 4;
$l9 = 1;
break 3;
} while (false);
$l1 = $l1;
$l6 = $l13;
} while (false);
$l9 = 0;
} while (false);
$l14 = $l6;
$l6 = $l1;
$t38 = $l9;
if ($t38) { break 3; }
do {
do {
$t39 = $l13;
if ($t39) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
$l1 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$t40 = ($l1 === 0);
if ($t40) { break 1; }
__copy($__astroPHP_M, $l6, $l12, $l1);
} while (false);
$l1 = $l13;
} while (false);
$l6 = $l6;
$l9 = $l14;
} while (false);
$t41 = $l3 + 52; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 48; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 44; $t46 = $l9; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l1 = __clz32($l8);
$t47 = (2 << ((($l1 & 31) ^ 31) & 31)) & 0xFFFFFFFF;
$l1 = 2147483648 >> ($l1 & 31);
$l15 = (($l11 > $l1)) ? $t47 : $l1;
C1014::f1014(($l3 + 8) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, $l15);
$t48 = $l3 + 8; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l26 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = $l3 + 32; $t50 = $l26; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l3 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l3 + 40; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
do {
do {
$l16 = ($l26 & 0xFFFFFFFF);
$t54 = ($l16 === 4294967295);
if ($t54) { break 1; }
$t55 = $l3 + 40; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 36; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l6 = unpack('V', $__astroPHP_M, $t56)[1];
break 2;
} while (false);
do {
$t57 = $l3 + 36; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) === 1);
if ($t58) { break 1; }
$l1 = 0;
$l6 = 4;
break 2;
} while (false);
$l1 = 1;
$l6 = ($l3 + 40) & 0xFFFFFFFF;
} while (false);
$l17 = $l6;
do {
do {
$l6 = $l1;
$t59 = $l2 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l6 === $l1);
if ($t60) { break 1; }
$l6 = (((int)(($l6 > $l1))) - ((int)(($l6 < $l1)))) & 0xFFFFFFFF;
break 2;
} while (false);
$t61 = $l2 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l18 = unpack('V', $__astroPHP_M, $t61)[1];
$l1 = ($l18 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = $l1;
$l1 = $l1;
$l6 = ($l17 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l11 = $l11;
do {
$l9 = $l6;
$l13 = (int)(($l17 === $l9));
$t62 = ($l13 === 0);
if ($t62) { break 1; }
$l10 = $l11;
break 3;
} while (false);
$l8 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l1 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l10 = (int)(($l18 === $l1));
$t63 = ($l10 === 0);
if ($t63) { break 1; }
$l12 = 1;
$l14 = 0;
break 2;
} while (false);
$t64 = $l8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l12 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l6; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l14 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = (((int)(($l12 > $l14))) - ((int)(($l12 < $l14)))) & 0xFFFFFFFF;
$l14 = (int)(($l12 === $l14));
$l12 = ($l14) ? 4294967294 : $t66;
$l14 = $l14;
} while (false);
$l19 = ($l10) ? $l11 : $l6;
$l11 = $l19;
$l1 = ($l10) ? $l1 : $l6;
$l6 = ($l13) ? $l9 : $l8;
$l10 = $l19;
$l8 = $l12;
$t67 = $l14;
if ($t67) { continue 1; }
break;
}
} while (false);
$l1 = $l10;
$l6 = $l8;
$t68 = ($l17 !== $l9);
if ($t68) { break 1; }
$l6 = (($l18 !== $l1)) ? 4294967295 : 0;
} while (false);
$t69 = $l3 + 20; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l1 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l3 + 24; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l9 = unpack('V', $__astroPHP_M, $t70)[1];
do {
$t71 = (__s32((__s8_32($l6 & 255))) > __s32(4294967295));
if ($t71) { break 1; }
$t72 = $l3 + 28; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l3 + 52; $t74 = unpack('V', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 48; $t76 = $l9; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 44; $t78 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l8 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l2 + 8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l9 = unpack('V', $__astroPHP_M, $t80)[1];
$l10 = $l9;
$l2 = $l10;
$l6 = 4294967295;
do {
do {
do {
$t81 = $l9;
if ($t81 === 0) { break 3; } elseif ($t81 === 1) { break 1; } else { break 2; }
} while (false);
$t82 = $l8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l1 = unpack('V', $__astroPHP_M, $t82)[1];
$l2 = 1;
$l6 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t83 = $l10;
if ($t83) { break 1; }
$l1 = 4;
$l2 = 0;
break 2;
} while (false);
C87::f87();
do {
$l2 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t84 = C83::f83($l2, 4);
$l1 = $t84;
$t85 = $l1;
if ($t85) { break 1; }
$l1 = $l2;
$l2 = 4;
$l6 = 1;
break 3;
} while (false);
$l1 = $l1;
$l2 = $l10;
} while (false);
$l6 = 0;
} while (false);
$l11 = $l2;
$l2 = $l1;
$t86 = $l6;
if ($t86) { break 5; }
do {
do {
$t87 = $l10;
if ($t87) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
$l1 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t88 = ($l1 === 0);
if ($t88) { break 1; }
__copy($__astroPHP_M, $l2, $l8, $l1);
} while (false);
$l1 = $l10;
} while (false);
$l2 = $l2;
$l6 = $l11;
} while (false);
$t89 = $l3 + 16; $t90 = $l1; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 12; $t92 = $l2; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 8; $t94 = $l6; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
C1015::f1015($l0, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l15);
break 9;
} while (false);
$t95 = $l7 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l6 = unpack('V', $__astroPHP_M, $t95)[1];
do {
do {
$t96 = $l7; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ((unpack('V', $__astroPHP_M, $t96)[1]) === 4294967295);
if ($t97) { break 1; }
$t98 = $l7 + 4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l13 = unpack('V', $__astroPHP_M, $t98)[1];
$l8 = $l6;
$l11 = 4294967295;
do {
do {
$t99 = $l6;
if ($t99 === 0) { break 11; } elseif ($t99 === 1) { break 1; } else { break 2; }
} while (false);
$t100 = $l13; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l10 = unpack('V', $__astroPHP_M, $t100)[1];
$l8 = 1;
break 3;
} while (false);
do {
do {
do {
$t101 = $l6;
if ($t101) { break 1; }
$l10 = 4;
$l8 = 0;
break 2;
} while (false);
C87::f87();
do {
$l8 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t102 = C83::f83($l8, 4);
$l10 = $t102;
$t103 = $l10;
if ($t103) { break 1; }
$l10 = $l8;
$l8 = 4;
$l11 = 1;
break 3;
} while (false);
$l10 = $l10;
$l8 = $l6;
} while (false);
$l11 = 0;
} while (false);
$l12 = $l8;
$l8 = $l10;
$t104 = $l11;
if ($t104) { break 6; }
do {
$t105 = $l6;
if ($t105) { break 1; }
$l10 = 0;
break 9;
} while (false);
$l10 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t106 = ($l10 === 0);
if ($t106) { break 7; }
__copy($__astroPHP_M, $l8, $l13, $l10);
break 7;
} while (false);
$l10 = $l6;
$t107 = $l7 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l8 = unpack('V', $__astroPHP_M, $t107)[1];
} while (false);
$l11 = 4294967295;
break 7;
} while (false);
C1851::f1851($l9, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l14, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l11, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l12, $l8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l6;
} while (false);
$l8 = $l8;
$l11 = $l12;
} while (false);
$t108 = $l3 + 52; $t109 = $l10; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l3 + 48; $t111 = $l8; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 44; $t113 = $l11; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 4; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l13 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = $l2 + 8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l8 = unpack('V', $__astroPHP_M, $t115)[1];
$l11 = $l8;
$l2 = $l11;
$l10 = 4294967295;
do {
do {
do {
$t116 = $l8;
if ($t116 === 0) { break 3; } elseif ($t116 === 1) { break 1; } else { break 2; }
} while (false);
$t117 = $l13; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l6 = unpack('V', $__astroPHP_M, $t117)[1];
$l2 = 1;
$l10 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t118 = $l11;
if ($t118) { break 1; }
$l2 = 4;
$l6 = 0;
break 2;
} while (false);
C87::f87();
do {
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t119 = C83::f83($l6, 4);
$l2 = $t119;
$t120 = $l2;
if ($t120) { break 1; }
$l2 = $l6;
$l6 = 4;
$l10 = 1;
break 3;
} while (false);
$l2 = $l2;
$l6 = $l11;
} while (false);
$l10 = 0;
} while (false);
$l12 = $l6;
$l2 = $l2;
$t121 = $l10;
if ($t121) { break 3; }
do {
do {
$t122 = $l11;
if ($t122) { break 1; }
$l6 = 0;
break 2;
} while (false);
do {
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t123 = ($l6 === 0);
if ($t123) { break 1; }
__copy($__astroPHP_M, $l2, $l13, $l6);
} while (false);
$l6 = $l11;
} while (false);
$l2 = $l2;
$l10 = $l12;
} while (false);
$t124 = $l3 + 16; $t125 = $l6; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3 + 12; $t127 = $l2; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l3 + 8; $t129 = $l10; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
C1015::f1015($l0, 1105352, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, ($l15 << (1 & 31)) & 0xFFFFFFFF);
do {
$t130 = ((($l1 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t130) { break 1; }
C84::f84($l9, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t131 = ((($l16 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t131) { break 1; }
$t132 = $l3 + 36; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
C84::f84(unpack('V', $__astroPHP_M, $t132)[1], ($l16 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t133 = (__s32($l5) < __s32(1));
if ($t133) { break 6; }
C84::f84($l4, ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
break 6;
} while (false);
C1851::f1851($l12, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l1;
} while (false);
$l6 = $l6;
$l9 = $l9;
} while (false);
$t134 = $l3 + 48; $t135 = $l6; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l3 + 44; $t137 = $l9; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$l1 = $l10;
} while (false);
$t138 = $l3 + 52; $t139 = $l1; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
do {
do {
$t140 = $l2; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = ((unpack('V', $__astroPHP_M, $t140)[1]) === 4294967295);
if ($t141) { break 1; }
$t142 = $l2 + 8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l1 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l2 + 4; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l2 = unpack('V', $__astroPHP_M, $t143)[1];
break 2;
} while (false);
do {
$t144 = $l2 + 4; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = ((unpack('V', $__astroPHP_M, $t144)[1]) === 1);
if ($t145) { break 1; }
$l1 = 0;
$l2 = 4;
break 2;
} while (false);
$l1 = 1;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l17 = $l2;
$l5 = $l1;
$l1 = ($l5 + 4294967295) & 0xFFFFFFFF;
do {
do {
$t146 = ($l5 === 0);
if ($t146) { break 1; }
$l2 = ($l5 + 4294967294) & 0xFFFFFFFF;
$t147 = ($l5 !== 1);
if ($t147) { break 2; }
C1881::f1881($l2, 1, 1106440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l1, 0, 1106424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l17 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = ($l17 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t148 = $l3 + 44; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = ((unpack('V', $__astroPHP_M, $t148)[1]) === 4294967295);
if ($t149) { break 1; }
$t150 = $l3 + 52; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l6 = unpack('V', $__astroPHP_M, $t150)[1];
break 2;
} while (false);
$t151 = $l3 + 48; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l6 = unpack('V', $__astroPHP_M, $t151)[1];
} while (false);
$t152 = $l1; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l18 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = $l2; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l27 = unpack('V', $__astroPHP_M, $t153)[1];
do {
do {
$l1 = ((($l6 - $l5) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t154 = ($l1 > 1073741823);
if ($t154) { break 1; }
$l10 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t155 = ($l10 > 2147483644);
if ($t155) { break 1; }
do {
$t156 = $l10;
if ($t156) { break 1; }
$l2 = 0;
$l6 = 0;
$l9 = 4;
break 3;
} while (false);
C87::f87();
$l2 = 4;
$l6 = 1;
$l9 = $l10;
$t157 = C86::f86($l10, 4);
$l10 = $t157;
$t158 = ($l10 === 0);
if ($t158) { break 2; }
$l2 = $l1;
$l6 = 0;
$l9 = $l10;
break 2;
} while (false);
$l2 = 0;
$l6 = 1;
} while (false);
$l9 = $l9;
$l2 = $l2;
do {
$t159 = $l6;
if ($t159) { break 1; }
$t160 = $l3 + 16; $t161 = $l1; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l3 + 12; $t163 = $l9; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l3 + 8; $t165 = $l2; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$l20 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l21 = (0 - $l20) & 0xFFFFFFFF;
$l28 = $l18;
$l29 = $l28 << (32 & 63);
$l30 = __sub64(0, $l29);
$l19 = ((($l3 + 44) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ((($l3 + 8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l31 = $l28;
$l1 = $l1;
$l2 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l2;
do {
do {
do {
do {
do {
do {
do {
$l13 = $l1;
$t166 = ($l13 === 0);
if ($t166) { break 1; }
do {
do {
$t167 = $l3 + 44; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l6 = (int)(((unpack('V', $__astroPHP_M, $t167)[1]) === 4294967295));
$t168 = $l6;
if ($t168) { break 1; }
$t169 = $l3 + 48; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = $l3 + 52; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l1 = unpack('V', $__astroPHP_M, $t170)[1];
$l1 = ($l1) ? (((((unpack('V', $__astroPHP_M, $t169)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$t171 = $l3 + 48; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l1 = (unpack('V', $__astroPHP_M, $t171)[1]) ? $l19 : 0;
} while (false);
$l2 = $l1;
$t172 = ($l2 === 0);
if ($t172) { break 5; }
$t173 = $l3 + 48; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l1 = unpack('V', $__astroPHP_M, $t173)[1];
$t174 = $l3 + 52; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l9 = ($l6) ? $l1 : (unpack('V', $__astroPHP_M, $t174)[1]);
do {
do {
$t175 = $l6;
if ($t175) { break 1; }
$t176 = $l3 + 52; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l10 = unpack('V', $__astroPHP_M, $t176)[1];
break 2;
} while (false);
$t177 = $l3 + 48; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l10 = unpack('V', $__astroPHP_M, $t177)[1];
} while (false);
$l10 = ($l10 + 4294967294) & 0xFFFFFFFF;
$t178 = ($l10 >= $l9);
if ($t178) { break 2; }
$t179 = $l2; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l2 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = (((($l6) ? (($l1 & 1) ? $l19 : 4) : $l1) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l32 = unpack('V', $__astroPHP_M, $t180)[1];
$l26 = $l8;
$t181 = ($l8 < $l18);
if ($t181) { break 3; }
$l26 = __add64($l2, $l26);
$l1 = 4294967295;
break 4;
} while (false);
do {
do {
$t182 = $l8;
if ($t182) { break 1; }
C984::f984(($l3 + 44) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t183 = $l3 + 44; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l2 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = ($l2 === 4294967295);
if ($t184) { break 1; }
do {
$t185 = $l3 + 52; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l1 = unpack('V', $__astroPHP_M, $t185)[1];
$t186 = ($l1 !== $l2);
if ($t186) { break 1; }
C976::f976(($l3 + 44) & 0xFFFFFFFF);
} while (false);
$t187 = $l3 + 48; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$t188 = (((unpack('V', $__astroPHP_M, $t187)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t189 = $l8; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t190 = $l3 + 48; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = ((unpack('V', $__astroPHP_M, $t190)[1]) !== 1);
if ($t191) { break 1; }
$t192 = $l3 + 52; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l9 = unpack('V', $__astroPHP_M, $t192)[1];
C87::f87();
$t193 = C83::f83(8, 4);
$l1 = $t193;
$l6 = ($l1) ? 2 : 4;
$l2 = ($l1) ? $l1 : 8;
$t194 = ($l1 === 0);
if ($t194) { break 8; }
$t195 = $l2 + 4; $t196 = $l8; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255); $__astroPHP_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroPHP_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroPHP_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l2; $t198 = $l9; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l3 + 48; $t200 = $l2; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l3 + 44; $t202 = $l6; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$l1 = 2;
break 2;
} while (false);
$t203 = $l3 + 48; $t204 = 1; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$l1 = $l8;
} while (false);
$t205 = $l3 + 52; $t206 = $l1; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
C988::f988(($l3 + 44) & 0xFFFFFFFF);
} while (false);
C984::f984(($l3 + 8) & 0xFFFFFFFF);
$t207 = $l3 + 16; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$t208 = $l0 + 8; $t209 = unpack('V', $__astroPHP_M, $t207)[1]; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l3 + 8; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
$t211 = $l0; $t212 = unpack('P', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
__st64($__astroPHP_M, $t211, $t212);
$t213 = $l3 + 44; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
$t214 = $l0 + 12; $t215 = unpack('P', $__astroPHP_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
__st64($__astroPHP_M, $t214, $t215);
$t216 = $l3 + 52; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$t217 = $l0 + 20; $t218 = unpack('V', $__astroPHP_M, $t216)[1]; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255); $__astroPHP_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroPHP_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroPHP_M[$t217 + 3] = chr(($t218 >> 24) & 255);
break 13;
} while (false);
C1881::f1881($l10, $l9, 1106472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = ($l26 << (32 & 63)) | $l2;
$l33 = __divu64($l26, $l31);
$l26 = __sub64($l26, (__mul64($l33, $l28)));
$l1 = ($l33 & 0xFFFFFFFF);
} while (false);
$l1 = $l1;
do {
$l33 = $l26;
$t219 = !__ltu64(4294967295, $l33);
if ($t219) { break 1; }
$l2 = $l1;
break 4;
} while (false);
$l26 = __add64((__add64($l30, ($l33 << (32 & 63)))), $l32);
$l1 = $l1;
$l33 = $l33;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l33 = $l33;
do {
$l26 = __add64($l26, $l29);
$l1 = $l1;
$t220 = __ltu64($l26, (__mul64($l1, $l27)));
if ($t220) { break 1; }
$l2 = $l1;
break 5;
} while (false);
$l26 = $l26;
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l2;
$l32 = __add64($l33, $l28);
$l33 = $l32;
$l2 = $l2;
$t221 = __ltu64($l32, 4294967296);
if ($t221) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1106456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l6, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l2;
$l12 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t222 = $l3 + 48; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$l1 = unpack('V', $__astroPHP_M, $t222)[1];
$t223 = $l3 + 52; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$l2 = ($l6) ? $l1 : (unpack('V', $__astroPHP_M, $t223)[1]);
$t224 = ($l12 > $l2);
if ($t224) { break 3; }
$l1 = ($l6) ? (($l1 & 1) ? $l19 : 4) : $l1;
$t225 = $l3 + 60; $t226 = ($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$l7 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l11 = ($l1 + $l7) & 0xFFFFFFFF;
$t227 = $l3 + 56; $t228 = $l11; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
do {
do {
$t229 = C1849::f1849(($l3 + 56) & 0xFFFFFFFF);
$l1 = $t229;
$t230 = $l1;
if ($t230) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$l26 = $l4;
do {
do {
do {
$t231 = ($l1 !== 1);
if ($t231) { break 1; }
$l34 = 4294967295;
$l1 = 0;
break 2;
} while (false);
$l1 = (($l1 < $l5)) ? $l1 : $l5;
$l14 = $l1 & 1;
$l10 = $l1 & 4294967294;
$l2 = $l17;
$l1 = $l11;
$l33 = 4294967295;
$l6 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t232 = $l1; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l2 = $l2;
$t233 = $l2; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$l33 = __add64((__sub64((__add64($l33, (unpack('V', $__astroPHP_M, $t232)[1]))), (__mul64($l26, (unpack('V', $__astroPHP_M, $t233)[1]))))), -8589934591);
$t234 = $l1; $t235 = $l33; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$l9 = ($l1 + 4) & 0xFFFFFFFF;
$t236 = $l9; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$t237 = (($l2 + 4) & 0xFFFFFFFF); if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$l33 = __add64((__sub64((__add64((__shru64($l33, 32)), (unpack('V', $__astroPHP_M, $t236)[1]))), (__mul64($l26, (unpack('V', $__astroPHP_M, $t237)[1]))))), -8589934591);
$t238 = $l9; $t239 = $l33; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l32 = __shru64($l33, 32);
$l33 = $l32;
$l9 = ($l6 + 2) & 0xFFFFFFFF;
$l6 = $l9;
$t240 = ($l10 !== $l9);
if ($t240) { continue 1; }
break;
}
$l34 = $l32;
$l1 = $l9;
$l33 = $l32;
$t241 = ($l14 === 0);
if ($t241) { break 2; }
} while (false);
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l2 = ($l11 + $l1) & 0xFFFFFFFF;
$t242 = $l2; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$t243 = (($l17 + $l1) & 0xFFFFFFFF); if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l26 = __add64((__sub64((__add64($l34, (unpack('V', $__astroPHP_M, $t242)[1]))), (__mul64($l26, (unpack('V', $__astroPHP_M, $t243)[1]))))), -8589934591);
$t244 = $l2; $t245 = $l26; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$__astroPHP_M[$t244] = chr($t245 & 255); $__astroPHP_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroPHP_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroPHP_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$l33 = __shru64($l26, 32);
} while (false);
do {
$t246 = ($l8 < ((($l33 & 0xFFFFFFFF)) ^ 4294967295));
if ($t246) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$t247 = $l3 + 48; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l1 = unpack('V', $__astroPHP_M, $t247)[1];
$t248 = $l3 + 52; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$t249 = $l3 + 44; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$l2 = (int)(((unpack('V', $__astroPHP_M, $t249)[1]) === 4294967295));
$l22 = ($l2) ? $l1 : (unpack('V', $__astroPHP_M, $t248)[1]);
$t250 = ($l22 < $l12);
if ($t250) { break 5; }
$t251 = ($l5 > (($l22 - $l12) & 0xFFFFFFFF));
if ($t251) { break 6; }
$l23 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l16 = ((($l2) ? (($l1 & 1) ? $l19 : 4) : $l1) + $l7) & 0xFFFFFFFF;
$t252 = $l3 + 56; $t253 = $l16; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255); $__astroPHP_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroPHP_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroPHP_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$l24 = ($l16 + $l20) & 0xFFFFFFFF;
$t254 = $l3 + 60; $t255 = $l24; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$__astroPHP_M[$t254] = chr($t255 & 255); $__astroPHP_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroPHP_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroPHP_M[$t254 + 3] = chr(($t255 >> 24) & 255);
do {
$t256 = C1849::f1849(($l3 + 56) & 0xFFFFFFFF);
$l1 = $t256;
$t257 = ($l1 === 0);
if ($t257) { break 1; }
$l2 = 0;
$l6 = 0;
do {
do {
$t258 = ($l1 === 1);
if ($t258) { break 1; }
$l1 = (($l1 < $l5)) ? $l1 : $l5;
$l25 = $l1 & 1;
$l14 = $l1 & 4294967294;
$l2 = $l17;
$l6 = $l16;
$l9 = 0;
$l10 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l6;
$l2 = $l2;
$t259 = $l2; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$l8 = unpack('V', $__astroPHP_M, $t259)[1];
$t260 = $l1; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$l6 = ($l8 + (unpack('V', $__astroPHP_M, $t260)[1])) & 0xFFFFFFFF;
$l4 = ($l6 + $l9) & 0xFFFFFFFF;
$t261 = $l1; $t262 = $l4; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255); $__astroPHP_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroPHP_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroPHP_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$l9 = ($l1 + 4) & 0xFFFFFFFF;
$t263 = (($l2 + 4) & 0xFFFFFFFF); if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$l11 = unpack('V', $__astroPHP_M, $t263)[1];
$t264 = $l9; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$t265 = $l9;
$l9 = ($l11 + (unpack('V', $__astroPHP_M, $t264)[1])) & 0xFFFFFFFF;
$l8 = ($l9 + ((((int)(($l6 < $l8))) | ((int)(($l4 < $l6)))) & 1)) & 0xFFFFFFFF;
$t266 = $t265; $t267 = $l8; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$__astroPHP_M[$t266] = chr($t267 & 255); $__astroPHP_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroPHP_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroPHP_M[$t266 + 3] = chr(($t267 >> 24) & 255);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l6 = ($l1 + 8) & 0xFFFFFFFF;
$l8 = ((int)(($l9 < $l11))) | ((int)(($l8 < $l9)));
$l4 = $l8 & 1;
$l9 = $l4;
$l1 = ($l10 + 2) & 0xFFFFFFFF;
$l10 = $l1;
$t268 = ($l14 !== $l1);
if ($t268) { continue 1; }
break;
}
$l2 = $l4;
$l6 = $l1;
$l1 = $l8;
$t269 = ($l25 === 0);
if ($t269) { break 2; }
} while (false);
$l1 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ($l16 + $l1) & 0xFFFFFFFF;
$t270 = (($l17 + $l1) & 0xFFFFFFFF); if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$l9 = unpack('V', $__astroPHP_M, $t270)[1];
$t271 = $l6; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l1 = ($l9 + (unpack('V', $__astroPHP_M, $t271)[1])) & 0xFFFFFFFF;
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$t272 = $l6; $t273 = $l2; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$l1 = ((int)(($l1 < $l9))) | ((int)(($l2 < $l1)));
} while (false);
$t274 = ($l1 === 0);
if ($t274) { break 1; }
$l1 = ($l22 << (2 & 31)) & 0xFFFFFFFF;
$t275 = ((($l7 + $l20) & 0xFFFFFFFF) === $l1);
if ($t275) { break 1; }
$l6 = ((($l21 + $l1) & 0xFFFFFFFF) - (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = $l24;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l6;
$l1 = $l1;
$t276 = $l1; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$l6 = unpack('V', $__astroPHP_M, $t276)[1];
$t277 = $l1; $t278 = ($l6 + 1) & 0xFFFFFFFF; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$__astroPHP_M[$t277] = chr($t278 & 255); $__astroPHP_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroPHP_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroPHP_M[$t277 + 3] = chr(($t278 >> 24) & 255);
$t279 = ($l6 !== 4294967295);
if ($t279) { break 2; }
$l6 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t280 = $l2;
if ($t280) { continue 1; }
break;
}
} while (false);
$l1 = $l23;
} while (false);
$l2 = $l1;
$t281 = $l3 + 12; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$l1 = unpack('V', $__astroPHP_M, $t281)[1];
$t282 = $l3 + 16; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$t283 = $l3 + 8; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$l6 = (int)(((unpack('V', $__astroPHP_M, $t283)[1]) === 4294967295));
$l9 = ($l6) ? $l1 : (unpack('V', $__astroPHP_M, $t282)[1]);
$t284 = ($l12 >= $l9);
if ($t284) { break 2; }
$t285 = (((($l6) ? (($l1 & 1) ? $l15 : 4) : $l1) + $l7) & 0xFFFFFFFF); $t286 = $l2; if ($t285 < 0 || $t285 + 4 > $__astroPHP_N) __oob($t285);
$__astroPHP_M[$t285] = chr($t286 & 255); $__astroPHP_M[$t285 + 1] = chr(($t286 >> 8) & 255); $__astroPHP_M[$t285 + 2] = chr(($t286 >> 16) & 255); $__astroPHP_M[$t285 + 3] = chr(($t286 >> 24) & 255);
do {
do {
$t287 = $l3 + 44; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$t288 = ((unpack('V', $__astroPHP_M, $t287)[1]) === 4294967295);
if ($t288) { break 1; }
do {
$t289 = $l3 + 52; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l1 = unpack('V', $__astroPHP_M, $t289)[1];
$t290 = $l1;
if ($t290) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t291 = $l3 + 52; $t292 = $l1; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$__astroPHP_M[$t291] = chr($t292 & 255); $__astroPHP_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroPHP_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroPHP_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$l6 = 1;
$t293 = $l3 + 48; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$t294 = (((unpack('V', $__astroPHP_M, $t293)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t294 < 0 || $t294 + 4 > $__astroPHP_N) __oob($t294);
$l2 = unpack('V', $__astroPHP_M, $t294)[1];
break 2;
} while (false);
$t295 = $l3 + 48; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$l1 = unpack('V', $__astroPHP_M, $t295)[1];
$t296 = $l3 + 48; $t297 = 0; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$__astroPHP_M[$t296] = chr($t297 & 255); $__astroPHP_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroPHP_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroPHP_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$l6 = $l1;
$t298 = $l3 + 52; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$l2 = unpack('V', $__astroPHP_M, $t298)[1];
} while (false);
$l1 = ($l13 - ((int)(($l13 !== 0)))) & 0xFFFFFFFF;
$l2 = $l2;
$t299 = $l6;
if ($t299) { continue 1; }
break;
}
C1902::f1902(1106536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l12, $l9, 1106520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l12, $l2, $l2, 1106488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l12, $l22, $l22, 1106504);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l2, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
