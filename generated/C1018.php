<?php
namespace AstroPHP\Internal\Generated;
final class C1018 {
public static function f1018($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l7 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l9 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 1);
if ($t5) { break 1; }
$l8 = 0;
$l9 = 4;
break 2;
} while (false);
$l8 = 1;
$l9 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l10 = $l9;
$l9 = $l8;
do {
do {
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l11 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l11 === 4294967295);
if ($t7) { break 1; }
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l12 = unpack('V', $__astroPHP_M, $t9)[1];
break 2;
} while (false);
do {
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 1);
if ($t11) { break 1; }
$l8 = 0;
$l12 = 4;
break 2;
} while (false);
$l8 = 1;
$l12 = ($l4 + 8) & 0xFFFFFFFF;
} while (false);
$l13 = $l12;
do {
do {
$l8 = $l8;
$t12 = ($l9 === $l8);
if ($t12) { break 1; }
$l8 = (((int)(($l9 > $l8))) - ((int)(($l9 < $l8)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l13 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = $l8;
$l8 = $l8;
$l9 = ($l10 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l14 = $l14;
do {
$l12 = $l9;
$l15 = (int)(($l10 === $l12));
$t13 = ($l15 === 0);
if ($t13) { break 1; }
$l16 = $l14;
break 3;
} while (false);
$l17 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l8 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l16 = (int)(($l13 === $l8));
$t14 = ($l16 === 0);
if ($t14) { break 1; }
$l18 = 1;
$l19 = 0;
break 2;
} while (false);
$t15 = $l17; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l20 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l9; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l18 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = (((int)(($l20 > $l18))) - ((int)(($l20 < $l18)))) & 0xFFFFFFFF;
$l20 = (int)(($l20 === $l18));
$l18 = ($l20) ? 4294967294 : $t17;
$l19 = $l20;
} while (false);
$l20 = ($l16) ? $l14 : $l9;
$l14 = $l20;
$l8 = ($l16) ? $l8 : $l9;
$l9 = ($l15) ? $l12 : $l17;
$l16 = $l20;
$l17 = $l18;
$t18 = $l19;
if ($t18) { continue 1; }
break;
}
} while (false);
$l9 = $l16;
$l8 = $l17;
$t19 = ($l10 !== $l12);
if ($t19) { break 1; }
$l8 = (($l13 !== $l9)) ? 4294967295 : 0;
} while (false);
do {
do {
do {
do {
do {
$l8 = $l8;
$t20 = (($l8 & 255) === 254);
if ($t20) { break 1; }
$t21 = (__s32((__s8_32($l8 & 255))) < __s32(0));
if ($t21) { break 2; }
} while (false);
$l8 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t22 = ($l6 > 1073741823);
if ($t22) { break 2; }
$t23 = ($l8 > 2147483644);
if ($t23) { break 2; }
C87::f87();
$l9 = $l8;
$l12 = 4;
$l16 = 1;
$t24 = C83::f83($l8, 4);
$l17 = $t24;
$t25 = ($l17 === 0);
if ($t25) { break 3; }
$l9 = $l17;
$l12 = $l6;
$l16 = 0;
break 3;
} while (false);
$t26 = $l4 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l8 = unpack('V', $__astroPHP_M, $t26)[1];
do {
do {
do {
do {
do {
do {
$t27 = ($l11 === 4294967295);
if ($t27) { break 1; }
$t28 = $l4 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l17 = unpack('V', $__astroPHP_M, $t28)[1];
$l12 = $l8;
$l16 = 4294967295;
do {
do {
$t29 = $l8;
if ($t29 === 0) { break 8; } elseif ($t29 === 1) { break 1; } else { break 2; }
} while (false);
$t30 = $l17; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l9 = unpack('V', $__astroPHP_M, $t30)[1];
$l12 = 1;
break 3;
} while (false);
do {
do {
do {
$t31 = $l8;
if ($t31) { break 1; }
$l9 = 4;
$l12 = 0;
break 2;
} while (false);
C87::f87();
do {
$l12 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t32 = C83::f83($l12, 4);
$l9 = $t32;
$t33 = $l9;
if ($t33) { break 1; }
$l9 = $l12;
$l12 = 4;
$l16 = 1;
break 3;
} while (false);
$l9 = $l9;
$l12 = $l8;
} while (false);
$l16 = 0;
} while (false);
$l14 = $l12;
$l12 = $l9;
$t34 = $l16;
if ($t34) { break 3; }
do {
$t35 = $l8;
if ($t35) { break 1; }
$l9 = 0;
break 6;
} while (false);
$l9 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t36 = ($l9 === 0);
if ($t36) { break 4; }
__copy($__astroPHP_M, $l12, $l17, $l9);
break 4;
} while (false);
$l9 = $l8;
$t37 = $l4 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l12 = unpack('V', $__astroPHP_M, $t37)[1];
} while (false);
$l16 = 4294967295;
break 4;
} while (false);
C1851::f1851($l14, $l12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l8;
} while (false);
$l12 = $l12;
$l16 = $l14;
} while (false);
$t38 = $l7 + 136; $t39 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l7 + 132; $t41 = $l12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 128; $t43 = $l16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C1015::f1015(($l7 + 56) & 0xFFFFFFFF, $l1, $l2, ($l7 + 128) & 0xFFFFFFFF, $l6);
$t44 = $l7 + 56; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l7 + 8; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l7 + 64; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l7 + 16; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l7 + 68; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l7 + 24; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l7 + 76; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l7 + 32; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C980::f980(($l7 + 40) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF, $l5);
break 3;
} while (false);
$l12 = 0;
$l16 = 1;
} while (false);
$l12 = $l12;
$l9 = $l9;
do {
do {
do {
do {
do {
do {
$t56 = $l16;
if ($t56) { break 1; }
do {
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$t57 = ($l8 === 0);
if ($t57) { break 1; }
__fill($__astroPHP_M, $l9, 255, $l8);
} while (false);
$t58 = (($l9 + $l8) & 0xFFFFFFFF); $t59 = 4294967295; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l7 + 16; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l7 + 12; $t63 = $l9; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l7 + 8; $t65 = $l12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l7 + 64; $t68 = unpack('V', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l7 + 56; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
C995::f995(($l7 + 56) & 0xFFFFFFFF, $l4);
$t72 = $l7 + 64; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l7 + 136; $t74 = unpack('V', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l7 + 56; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l7 + 128; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
C1016::f1016(($l7 + 56) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, $l2, $l6);
C983::f983(($l7 + 56) & 0xFFFFFFFF, $l4);
$t78 = $l7 + 64; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l7 + 32; $t80 = unpack('V', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l7 + 56; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l7 + 24; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
do {
$t84 = $l7 + 128; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l8 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l8 === 4294967295);
if ($t85) { break 1; }
$t86 = ($l8 === 0);
if ($t86) { break 1; }
$t87 = $l7 + 132; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
C84::f84(unpack('V', $__astroPHP_M, $t87)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t88 = $l7 + 56; $t89 = 4294967294; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l7 + 60; $t91 = $l5; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
do {
do {
$t92 = $l5; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l9 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = ($l9 === 4294967295);
if ($t93) { break 1; }
$t94 = $l5 + 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l8 = (int)(((unpack('V', $__astroPHP_M, $t94)[1]) === 0));
break 2;
} while (false);
$t95 = $l5 + 4; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l8 = (unpack('V', $__astroPHP_M, $t95)[1]) ^ 1;
} while (false);
do {
$t96 = $l8;
if ($t96) { break 1; }
C982::f982(($l7 + 128) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF, $l6 & 134217727, 0);
break 7;
} while (false);
$t97 = $l5 + 8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l8 = unpack('V', $__astroPHP_M, $t97)[1];
do {
do {
$t98 = ($l9 === 4294967295);
if ($t98) { break 1; }
$t99 = $l5 + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l17 = unpack('V', $__astroPHP_M, $t99)[1];
$l12 = $l8;
$l16 = 4294967295;
do {
do {
$t100 = $l8;
if ($t100 === 0) { break 9; } elseif ($t100 === 1) { break 1; } else { break 2; }
} while (false);
$t101 = $l17; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l9 = unpack('V', $__astroPHP_M, $t101)[1];
$l12 = 1;
break 3;
} while (false);
do {
do {
do {
$t102 = $l8;
if ($t102) { break 1; }
$l9 = 4;
$l12 = 0;
break 2;
} while (false);
C87::f87();
do {
$l12 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t103 = C83::f83($l12, 4);
$l9 = $t103;
$t104 = $l9;
if ($t104) { break 1; }
$l9 = $l12;
$l12 = 4;
$l16 = 1;
break 3;
} while (false);
$l9 = $l9;
$l12 = $l8;
} while (false);
$l16 = 0;
} while (false);
$l14 = $l12;
$l12 = $l9;
$t105 = $l16;
if ($t105) { break 4; }
do {
$t106 = $l8;
if ($t106) { break 1; }
$l9 = 0;
break 7;
} while (false);
$l9 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t107 = ($l9 === 0);
if ($t107) { break 5; }
__copy($__astroPHP_M, $l12, $l17, $l9);
break 5;
} while (false);
$l9 = $l8;
$t108 = $l5 + 4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l12 = unpack('V', $__astroPHP_M, $t108)[1];
} while (false);
$l16 = 4294967295;
break 5;
} while (false);
C1851::f1851($l12, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l14, $l12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l8;
} while (false);
$l12 = $l12;
$l16 = $l14;
} while (false);
$t109 = $l7 + 136; $t110 = $l9; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l7 + 132; $t112 = $l12; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l7 + 128; $t114 = $l16; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
} while (false);
C995::f995(($l7 + 128) & 0xFFFFFFFF, $l5);
$t115 = $l7 + 136; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l7 + 48; $t117 = unpack('V', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l7 + 128; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l7 + 40; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
} while (false);
C1016::f1016(($l7 + 84) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l3, $l6);
do {
do {
$t121 = $l7 + 84; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = ((unpack('V', $__astroPHP_M, $t121)[1]) === 4294967295);
if ($t122) { break 1; }
$t123 = $l7 + 92; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l8 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l7 + 88; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l9 = unpack('V', $__astroPHP_M, $t124)[1];
break 2;
} while (false);
do {
$t125 = $l7 + 88; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = ((unpack('V', $__astroPHP_M, $t125)[1]) === 1);
if ($t126) { break 1; }
$l8 = 0;
$l9 = 4;
break 2;
} while (false);
$l8 = 1;
$l9 = ($l7 + 92) & 0xFFFFFFFF;
} while (false);
$l10 = $l9;
$l9 = $l8;
do {
do {
$t127 = $l7 + 40; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l1 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = ($l1 === 4294967295);
if ($t128) { break 1; }
$t129 = $l7 + 48; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l8 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l7 + 44; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l12 = unpack('V', $__astroPHP_M, $t130)[1];
break 2;
} while (false);
do {
$t131 = $l7 + 44; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = ((unpack('V', $__astroPHP_M, $t131)[1]) === 1);
if ($t132) { break 1; }
$l8 = 0;
$l12 = 4;
break 2;
} while (false);
$l8 = 1;
$l12 = ($l7 + 48) & 0xFFFFFFFF;
} while (false);
$l13 = $l12;
do {
do {
$l8 = $l8;
$t133 = ($l9 === $l8);
if ($t133) { break 1; }
$l8 = (((int)(($l9 > $l8))) - ((int)(($l9 < $l8)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l13 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = $l8;
$l8 = $l8;
$l9 = ($l10 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l14 = $l14;
do {
$l12 = $l9;
$l15 = (int)(($l10 === $l12));
$t134 = ($l15 === 0);
if ($t134) { break 1; }
$l16 = $l14;
break 3;
} while (false);
$l17 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l8 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l16 = (int)(($l13 === $l8));
$t135 = ($l16 === 0);
if ($t135) { break 1; }
$l20 = 1;
$l18 = 0;
break 2;
} while (false);
$t136 = $l17; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l20 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = $l9; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l18 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = (((int)(($l20 > $l18))) - ((int)(($l20 < $l18)))) & 0xFFFFFFFF;
$l18 = (int)(($l20 === $l18));
$l20 = ($l18) ? 4294967294 : $t138;
$l18 = $l18;
} while (false);
$l19 = ($l16) ? $l14 : $l9;
$l14 = $l19;
$l8 = ($l16) ? $l8 : $l9;
$l9 = ($l15) ? $l12 : $l17;
$l16 = $l19;
$l17 = $l20;
$t139 = $l18;
if ($t139) { continue 1; }
break;
}
} while (false);
$l9 = $l16;
$l8 = $l17;
$t140 = ($l10 !== $l12);
if ($t140) { break 1; }
$l8 = (($l13 !== $l9)) ? 4294967295 : 0;
} while (false);
do {
do {
do {
$l8 = $l8;
$t141 = (($l8 & 255) === 254);
if ($t141) { break 1; }
$t142 = (__s32((__s8_32($l8 & 255))) < __s32(0));
if ($t142) { break 2; }
} while (false);
$t143 = $l7 + 16; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = $l7 + 104; $t145 = unpack('V', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l7 + 8; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$t147 = $l7 + 96; $t148 = unpack('P', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
__st64($__astroPHP_M, $t147, $t148);
$t149 = $l7 + 92; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = $l7 + 136; $t151 = unpack('V', $__astroPHP_M, $t149)[1]; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l7 + 84; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
$t153 = $l7 + 128; $t154 = unpack('P', $__astroPHP_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
__st64($__astroPHP_M, $t153, $t154);
$t155 = $l7 + 48; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = $l7 + 64; $t157 = unpack('V', $__astroPHP_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l7 + 40; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
$t159 = $l7 + 56; $t160 = unpack('P', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
__st64($__astroPHP_M, $t159, $t160);
C995::f995(($l7 + 128) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
$t161 = $l7 + 136; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = $l7 + 120; $t163 = unpack('V', $__astroPHP_M, $t161)[1]; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l7 + 128; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
$t165 = $l7 + 112; $t166 = unpack('P', $__astroPHP_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
__st64($__astroPHP_M, $t165, $t166);
do {
$t167 = $l7 + 56; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l8 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = ($l8 === 4294967295);
if ($t168) { break 1; }
$t169 = ($l8 === 0);
if ($t169) { break 1; }
$t170 = $l7 + 60; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
C84::f84(unpack('V', $__astroPHP_M, $t170)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t171 = $l7 + 104; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$t172 = $l0 + 8; $t173 = unpack('V', $__astroPHP_M, $t171)[1]; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l7 + 96; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
$t175 = $l0; $t176 = unpack('P', $__astroPHP_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
__st64($__astroPHP_M, $t175, $t176);
$t177 = $l7 + 112; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$t178 = $l0 + 12; $t179 = unpack('P', $__astroPHP_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
__st64($__astroPHP_M, $t178, $t179);
$t180 = $l7 + 120; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = $l0 + 20; $t182 = unpack('V', $__astroPHP_M, $t180)[1]; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
do {
$t183 = $l7 + 24; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l8 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = ($l8 === 4294967295);
if ($t184) { break 1; }
$t185 = ($l8 === 0);
if ($t185) { break 1; }
$t186 = $l7 + 28; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
C84::f84(unpack('V', $__astroPHP_M, $t186)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t187 = $l5; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l8 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = ($l8 === 4294967295);
if ($t188) { break 2; }
$t189 = ($l8 === 0);
if ($t189) { break 2; }
$t190 = $l5 + 4; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
C84::f84(unpack('V', $__astroPHP_M, $t190)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
break 2;
} while (false);
$t191 = $l5 + 8; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$t192 = $l7 + 64; $t193 = unpack('V', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l5; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
$t195 = $l7 + 56; $t196 = unpack('P', $__astroPHP_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
C1016::f1016(($l7 + 128) & 0xFFFFFFFF, $l4, ($l7 + 56) & 0xFFFFFFFF, $l6);
C1019::f1019(($l7 + 8) & 0xFFFFFFFF, 1);
C983::f983(($l7 + 84) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
do {
do {
$t197 = $l7 + 84; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$t198 = ((unpack('V', $__astroPHP_M, $t197)[1]) === 4294967295);
if ($t198) { break 1; }
$t199 = $l7 + 92; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l8 = unpack('V', $__astroPHP_M, $t199)[1];
$t200 = $l7 + 88; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l9 = unpack('V', $__astroPHP_M, $t200)[1];
break 2;
} while (false);
do {
$t201 = $l7 + 88; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$t202 = ((unpack('V', $__astroPHP_M, $t201)[1]) === 1);
if ($t202) { break 1; }
$l8 = 0;
$l9 = 4;
break 2;
} while (false);
$l8 = 1;
$l9 = ($l7 + 92) & 0xFFFFFFFF;
} while (false);
$l10 = $l9;
$l9 = $l8;
do {
do {
$t203 = ($l1 === 4294967295);
if ($t203) { break 1; }
$t204 = $l7 + 48; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l8 = unpack('V', $__astroPHP_M, $t204)[1];
$t205 = $l7 + 44; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l12 = unpack('V', $__astroPHP_M, $t205)[1];
break 2;
} while (false);
do {
$t206 = $l7 + 44; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = ((unpack('V', $__astroPHP_M, $t206)[1]) === 1);
if ($t207) { break 1; }
$l8 = 0;
$l12 = 4;
break 2;
} while (false);
$l8 = 1;
$l12 = ($l7 + 48) & 0xFFFFFFFF;
} while (false);
$l13 = $l12;
do {
do {
$l8 = $l8;
$t208 = ($l9 === $l8);
if ($t208) { break 1; }
$l8 = (((int)(($l9 > $l8))) - ((int)(($l9 < $l8)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l13 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = $l8;
$l8 = $l8;
$l9 = ($l10 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l14 = $l14;
do {
$l12 = $l9;
$l15 = (int)(($l10 === $l12));
$t209 = ($l15 === 0);
if ($t209) { break 1; }
$l16 = $l14;
break 3;
} while (false);
$l17 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l8 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l16 = (int)(($l13 === $l8));
$t210 = ($l16 === 0);
if ($t210) { break 1; }
$l20 = 1;
$l18 = 0;
break 2;
} while (false);
$t211 = $l17; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l20 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = $l9; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$l18 = unpack('V', $__astroPHP_M, $t212)[1];
$t213 = (((int)(($l20 > $l18))) - ((int)(($l20 < $l18)))) & 0xFFFFFFFF;
$l18 = (int)(($l20 === $l18));
$l20 = ($l18) ? 4294967294 : $t213;
$l18 = $l18;
} while (false);
$l19 = ($l16) ? $l14 : $l9;
$l14 = $l19;
$l8 = ($l16) ? $l8 : $l9;
$l9 = ($l15) ? $l12 : $l17;
$l16 = $l19;
$l17 = $l20;
$t214 = $l18;
if ($t214) { continue 1; }
break;
}
} while (false);
$l9 = $l16;
$l8 = $l17;
$t215 = ($l10 !== $l12);
if ($t215) { break 1; }
$l8 = (($l13 !== $l9)) ? 4294967295 : 0;
} while (false);
do {
$l8 = $l8;
$t216 = (($l8 & 255) === 254);
if ($t216) { break 1; }
$t217 = (__s32((__s8_32($l8 & 255))) >= __s32(0));
if ($t217) { break 1; }
C1019::f1019(($l7 + 8) & 0xFFFFFFFF, 1);
C983::f983(($l7 + 84) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
} while (false);
do {
$t218 = $l7 + 128; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l8 = unpack('V', $__astroPHP_M, $t218)[1];
$t219 = ($l8 === 4294967295);
if ($t219) { break 1; }
$t220 = ($l8 === 0);
if ($t220) { break 1; }
$t221 = $l7 + 132; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
C84::f84(unpack('V', $__astroPHP_M, $t221)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t222 = $l7 + 16; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = $l7 + 104; $t224 = unpack('V', $__astroPHP_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l7 + 8; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
$t226 = $l7 + 96; $t227 = unpack('P', $__astroPHP_M, $t225)[1]; if ($t226 < 0 || $t226 + 8 > $__astroPHP_N) __oob($t226);
__st64($__astroPHP_M, $t226, $t227);
$t228 = $l7 + 92; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$t229 = $l7 + 136; $t230 = unpack('V', $__astroPHP_M, $t228)[1]; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l7 + 84; if ($t231 < 0 || $t231 + 8 > $__astroPHP_N) __oob($t231);
$t232 = $l7 + 128; $t233 = unpack('P', $__astroPHP_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroPHP_N) __oob($t232);
__st64($__astroPHP_M, $t232, $t233);
$t234 = $l7 + 48; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$t235 = $l7 + 64; $t236 = unpack('V', $__astroPHP_M, $t234)[1]; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroPHP_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroPHP_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l7 + 40; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
$t238 = $l7 + 56; $t239 = unpack('P', $__astroPHP_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroPHP_N) __oob($t238);
__st64($__astroPHP_M, $t238, $t239);
C995::f995(($l7 + 128) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
$t240 = $l7 + 136; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$t241 = $l7 + 120; $t242 = unpack('V', $__astroPHP_M, $t240)[1]; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l7 + 128; if ($t243 < 0 || $t243 + 8 > $__astroPHP_N) __oob($t243);
$t244 = $l7 + 112; $t245 = unpack('P', $__astroPHP_M, $t243)[1]; if ($t244 < 0 || $t244 + 8 > $__astroPHP_N) __oob($t244);
__st64($__astroPHP_M, $t244, $t245);
do {
$t246 = $l7 + 56; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$l8 = unpack('V', $__astroPHP_M, $t246)[1];
$t247 = ($l8 === 4294967295);
if ($t247) { break 1; }
$t248 = ($l8 === 0);
if ($t248) { break 1; }
$t249 = $l7 + 60; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
C84::f84(unpack('V', $__astroPHP_M, $t249)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t250 = $l7 + 104; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$t251 = $l0 + 8; $t252 = unpack('V', $__astroPHP_M, $t250)[1]; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255); $__astroPHP_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroPHP_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroPHP_M[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = $l7 + 96; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
$t254 = $l0; $t255 = unpack('P', $__astroPHP_M, $t253)[1]; if ($t254 < 0 || $t254 + 8 > $__astroPHP_N) __oob($t254);
__st64($__astroPHP_M, $t254, $t255);
$t256 = $l7 + 112; if ($t256 < 0 || $t256 + 8 > $__astroPHP_N) __oob($t256);
$t257 = $l0 + 12; $t258 = unpack('P', $__astroPHP_M, $t256)[1]; if ($t257 < 0 || $t257 + 8 > $__astroPHP_N) __oob($t257);
__st64($__astroPHP_M, $t257, $t258);
$t259 = $l7 + 120; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$t260 = $l0 + 20; $t261 = unpack('V', $__astroPHP_M, $t259)[1]; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$__astroPHP_M[$t260] = chr($t261 & 255); $__astroPHP_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroPHP_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroPHP_M[$t260 + 3] = chr(($t261 >> 24) & 255);
$t262 = $l7 + 24; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$l8 = unpack('V', $__astroPHP_M, $t262)[1];
$t263 = ($l8 === 4294967295);
if ($t263) { break 1; }
$t264 = ($l8 === 0);
if ($t264) { break 1; }
$t265 = $l7 + 28; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
C84::f84(unpack('V', $__astroPHP_M, $t265)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t266 = ($l11 === 4294967295);
if ($t266) { break 1; }
$t267 = ($l11 === 0);
if ($t267) { break 1; }
$t268 = $l4 + 4; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
C84::f84(unpack('V', $__astroPHP_M, $t268)[1], ($l11 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l7 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
