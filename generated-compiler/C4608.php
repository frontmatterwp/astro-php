<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4608 {
public static function f4608($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C4136::f4136(($l5 + 52) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t0 = $l1 + 552; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l5 + 68; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = ((((ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8))) & 61439) === 0);
if ($t3) { break 2; }
C3895::f3895($l1, ($l5 + 52) & 0xFFFFFFFF, 0, 1);
break 2;
} while (false);
$t4 = $l5 + 68; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$l6 = ($l2 & 255) ? 0 : 174;
$t5 = (((((ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8))) & ($l6 ^ 4294967295)) & 61439) === 0);
if ($t5) { break 1; }
C3897::f3897($l1, ($l5 + 52) & 0xFFFFFFFF, $l6, 1);
} while (false);
C4183::f4183(($l5 + 40) & 0xFFFFFFFF, $l1);
$t6 = $l5 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l5 + 76; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 40; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l8 = ord($__astroCompiler_M[$t9]);
$t10 = $l5 + 72; $t11 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
do {
do {
do {
do {
do {
$t12 = $l1 + 552; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13) { break 1; }
$t14 = C4185::f4185($l1);
$l9 = $t14;
$t15 = C3601::f3601($l1, 103);
$t16 = $t15;
if ($t16) { break 2; }
$l10 = 0;
$l11 = 255;
break 4;
} while (false);
$t17 = C3601::f3601($l1, 126);
$l12 = $t17;
$t18 = C4185::f4185($l1);
$l9 = $t18;
$t19 = C3601::f3601($l1, 103);
$t20 = $t19;
if ($t20) { break 2; }
$l11 = 255;
$l10 = 0;
break 4;
} while (false);
$t21 = $l1 + 553; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l6 = ord($__astroCompiler_M[$t21]);
$t22 = $l1 + 553; $t23 = $l6 | 1; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
C3583::f3583(($l5 + 32) & 0xFFFFFFFF, $l1);
$t24 = $l5 + 36; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l10 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 32; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l11 = ord($__astroCompiler_M[$t25]);
$t26 = $l1 + 553; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
break 2;
} while (false);
$t28 = $l1 + 553; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l6 = ord($__astroCompiler_M[$t28]);
$t29 = $l1 + 553; $t30 = $l6 | 1; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
C3583::f3583(($l5 + 24) & 0xFFFFFFFF, $l1);
$t31 = $l5 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l10 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5 + 24; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l11 = ord($__astroCompiler_M[$t32]);
$t33 = $l1 + 553; $t34 = $l6; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = ($l12 === 0);
if ($t35) { break 1; }
C6306::f6306(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t36 = $l5 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l5 + 20; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = C4609::f4609(unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t38);
$l12 = 1;
break 2;
} while (false);
$l12 = 0;
} while (false);
do {
do {
do {
$t39 = C4254::f4254(($l5 + 52) & 0xFFFFFFFF);
$t40 = (($t39 & 255) !== 255);
if ($t40) { break 1; }
$t41 = $l5 + 68; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = (((ord($__astroCompiler_M[$t41])) & 160) === 0);
if ($t42) { break 3; }
$t43 = $l8 & 255;
if ($t43) { break 2; }
break 3;
} while (false);
$t44 = (($l8 & 255) === 0);
if ($t44) { break 2; }
} while (false);
$t45 = $l1 + 548; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = C4610::f4610($l3, unpack('V', $__astroCompiler_M, $t45)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t46);
} while (false);
do {
do {
$t47 = (($l2 & 255) > 1);
if ($t47) { break 1; }
$t48 = $l1 + 552; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = (ord($__astroCompiler_M[$t48])) & 1;
if ($t49) { break 2; }
} while (false);
C5931::f5931(($l5 + 8) & 0xFFFFFFFF, $l4);
$l13 = ($l1 + 320) & 0xFFFFFFFF;
$t50 = $l5 + 12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t50)[1]), 20);
$t51 = $l5 + 8; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l2 = unpack('V', $__astroCompiler_M, $t51)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t52 = ($l6 === 0);
if ($t52) { break 2; }
$t53 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = C4245::f4245(unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1]);
C3573::f3573($l13, $t55);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t56 = $l1 + 548; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l6 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l1 + 544; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l14 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = C4254::f4254(($l5 + 52) & 0xFFFFFFFF);
$l13 = $t58;
$t59 = $l5 + 68; if ($t59 < 0 || $t59 + 2 > $__astroCompiler_N) __oob($t59);
$l2 = (ord($__astroCompiler_M[$t59]) | (ord($__astroCompiler_M[$t59 + 1]) << 8));
do {
do {
do {
$t60 = (($l11 & 255) !== 255);
if ($t60) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t61 = $l14 + 8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l15 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l15 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l1 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l1 < 8);
if ($t63) { break 1; }
$l1 = (($l1 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t64 = $l15; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = ($l1 < (unpack('V', $__astroCompiler_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l15 + 16; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = C7214::f7214($l14, 4, 8);
$l1 = $t68;
$t69 = ($l1 === 0);
if ($t69) { break 3; }
} while (false);
$t70 = $l1 + 4; $t71 = $l10; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1; $t73 = $l11; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
} while (false);
$t74 = $l0 + 4; $t75 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = $l3; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 45; $t79 = $l13; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l0 + 44; $t81 = $l12; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$t82 = $l0 + 40; $t83 = 4294967295; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 36; $t85 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 32; $t87 = $l9; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 28; $t89 = $l7; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 24; $t91 = $l8; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
$t92 = $l4; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l4 + 8; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 16; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l0 + 47; $t99 = ($l2 & 128) >> (7 & 31); if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255);
$t100 = $l0 + 46; $t101 = ($l2 >> (5 & 31)) & 1; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255);
$__astroCompiler_G0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
