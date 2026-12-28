<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C822 {
public static function f822($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l2 = ($__astroCompiler_G0 - 464) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 12) & 0xFFFFFFFF;
C5931::f5931(($l2 + 240) & 0xFFFFFFFF, $l3);
$t0 = $l2 + 244; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 240; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
C800::f800($l0, $l5, 0);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l0 + 308) & 0xFFFFFFFF;
C823::f823(($l2 + 232) & 0xFFFFFFFF, $l6);
$t3 = $l2 + 232; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 236; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C636::f636(($l2 + 296) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C824::f824($l0, 1084922, 8);
$t5 = $l2 + 452; $t6 = 10; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 448; $t8 = 1084932; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1078096, ($l2 + 448) & 0xFFFFFFFF);
$t9 = $l2 + 380; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 384; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t11 = $l2 + 452; $t12 = 10; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 448; $t14 = 1084940; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077905, ($l2 + 448) & 0xFFFFFFFF);
$t15 = $l2 + 380; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 384; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t17 = $l2 + 452; $t18 = 10; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 448; $t20 = 1084892; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077922, ($l2 + 448) & 0xFFFFFFFF);
$t21 = $l2 + 380; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 384; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t23 = $l2 + 452; $t24 = 10; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 448; $t26 = 1084968; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077731, ($l2 + 448) & 0xFFFFFFFF);
$t27 = $l2 + 380; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 384; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t29 = $l2 + 452; $t30 = 10; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 448; $t32 = 1084976; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077705, ($l2 + 448) & 0xFFFFFFFF);
$t33 = $l2 + 380; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 384; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t35 = $l2 + 452; $t36 = 10; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 448; $t38 = 1084996; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1078026, ($l2 + 448) & 0xFFFFFFFF);
$t39 = $l2 + 380; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 384; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t41 = $l2 + 452; $t42 = 10; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 448; $t44 = 1085024; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1078047, ($l2 + 448) & 0xFFFFFFFF);
$t45 = $l2 + 380; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 384; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t47 = $l2 + 452; $t48 = 10; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 448; $t50 = 1085048; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1078073, ($l2 + 448) & 0xFFFFFFFF);
$t51 = $l2 + 380; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 384; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t51)[1], unpack('V', $__astroCompiler_M, $t52)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t53 = $l2 + 452; $t54 = 10; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 448; $t56 = 1085068; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077684, ($l2 + 448) & 0xFFFFFFFF);
$t57 = $l2 + 380; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 384; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t57)[1], unpack('V', $__astroCompiler_M, $t58)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t59 = $l2 + 452; $t60 = 10; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 448; $t62 = 1085088; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077780, ($l2 + 448) & 0xFFFFFFFF);
$t63 = $l2 + 380; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 384; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t63)[1], unpack('V', $__astroCompiler_M, $t64)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t65 = $l2 + 452; $t66 = 10; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2 + 448; $t68 = 1085112; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077971, ($l2 + 448) & 0xFFFFFFFF);
$t69 = $l2 + 380; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l2 + 384; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t69)[1], unpack('V', $__astroCompiler_M, $t70)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t71 = $l2 + 452; $t72 = 10; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 448; $t74 = 1085140; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077854, ($l2 + 448) & 0xFFFFFFFF);
$t75 = $l2 + 380; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l2 + 384; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t75)[1], unpack('V', $__astroCompiler_M, $t76)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t77 = $l2 + 452; $t78 = 10; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 448; $t80 = 1085168; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077828, ($l2 + 448) & 0xFFFFFFFF);
$t81 = $l2 + 380; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 384; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t81)[1], unpack('V', $__astroCompiler_M, $t82)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t83 = $l2 + 452; $t84 = 10; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2 + 448; $t86 = 1085176; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077801, ($l2 + 448) & 0xFFFFFFFF);
$t87 = $l2 + 380; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l2 + 384; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t87)[1], unpack('V', $__astroCompiler_M, $t88)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t89 = $l2 + 452; $t90 = 10; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 448; $t92 = 1085204; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077944, ($l2 + 448) & 0xFFFFFFFF);
$t93 = $l2 + 380; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l2 + 384; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t93)[1], unpack('V', $__astroCompiler_M, $t94)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t95 = $l2 + 452; $t96 = 10; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 448; $t98 = 1085236; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077994, ($l2 + 448) & 0xFFFFFFFF);
$t99 = $l2 + 380; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l2 + 384; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t99)[1], unpack('V', $__astroCompiler_M, $t100)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t101 = $l2 + 452; $t102 = 10; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 448; $t104 = 1085244; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077661, ($l2 + 448) & 0xFFFFFFFF);
$t105 = $l2 + 380; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = $l2 + 384; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t105)[1], unpack('V', $__astroCompiler_M, $t106)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
do {
$t107 = $l0 + 259; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$t108 = ((ord($__astroCompiler_M[$t107])) === 0);
if ($t108) { break 1; }
$t109 = $l2 + 452; $t110 = 10; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 448; $t112 = 1085268; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077881, ($l2 + 448) & 0xFFFFFFFF);
$t113 = $l2 + 380; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = $l2 + 384; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t113)[1], unpack('V', $__astroCompiler_M, $t114)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
$t115 = $l2 + 452; $t116 = 10; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l2 + 448; $t118 = 1085292; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1077757, ($l2 + 448) & 0xFFFFFFFF);
$t119 = $l2 + 380; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l2 + 384; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t119)[1], unpack('V', $__astroCompiler_M, $t120)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
} while (false);
do {
$t121 = $l0 + 380; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = unpack('V', $__astroCompiler_M, $t121)[1];
if ($t122) { break 1; }
$t123 = $l0 + 392; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$t124 = (ord($__astroCompiler_M[$t123])) & 1;
if ($t124) { break 1; }
$t125 = $l2 + 452; $t126 = 10; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l2 + 448; $t128 = 1084592; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1049181, ($l2 + 448) & 0xFFFFFFFF);
$t129 = $l2 + 380; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$t130 = $l2 + 384; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t129)[1], unpack('V', $__astroCompiler_M, $t130)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
} while (false);
$t131 = $l2 + 452; $t132 = 8; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l2 + 448; $t134 = ($l2 + 296) & 0xFFFFFFFF; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1076111, ($l2 + 448) & 0xFFFFFFFF);
$t135 = $l2 + 380; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l2 + 384; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t135)[1], unpack('V', $__astroCompiler_M, $t136)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
do {
$t137 = $l0 + 257; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$t138 = ((ord($__astroCompiler_M[$t137])) !== 1);
if ($t138) { break 1; }
C638::f638(($l2 + 224) & 0xFFFFFFFF, ($l0 + 356) & 0xFFFFFFFF);
$t139 = $l2 + 228; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l2 + 224; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l4 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = $l2 + 436; $t142 = ($l4) ? (unpack('V', $__astroCompiler_M, $t139)[1]) : 15; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l2 + 432; $t144 = ($l4) ? $l4 : 1085300; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l2 + 452; $t146 = 10; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l2 + 448; $t148 = ($l2 + 432) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1076097, ($l2 + 448) & 0xFFFFFFFF);
$t149 = $l2 + 380; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$t150 = $l2 + 384; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t149)[1], unpack('V', $__astroCompiler_M, $t150)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
} while (false);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
$t151 = $l1 + 8; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l4 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = $l2 + 336; $t153 = 0; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l2 + 328; $t155 = 17179869184; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l2 + 348; $t157 = 0; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l2 + 340; $t159 = 17179869184; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l2 + 360; $t161 = 0; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l2 + 352; $t163 = 17179869184; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
do {
$t164 = ($l4 === 0);
if ($t164) { break 1; }
$t165 = $l2 + 280; $t166 = 1; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
C5931::f5931(($l2 + 216) & 0xFFFFFFFF, ($l4 + 76) & 0xFFFFFFFF);
$l7 = ($l0 + 260) & 0xFFFFFFFF;
$l8 = ($l0 + 240) & 0xFFFFFFFF;
$l9 = ($l0 + 224) & 0xFFFFFFFF;
$l10 = ($l0 + 408) & 0xFFFFFFFF;
$t167 = $l2 + 216; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l11 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = $l2 + 220; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l5 = ($l11 + (((unpack('V', $__astroCompiler_M, $t168)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = ($l2 + 400) & 0xFFFFFFFF;
$l13 = ($l2 + 388) & 0xFFFFFFFF;
$l14 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l11;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t169 = ($l4 === $l5);
if ($t169) { break 4; }
do {
do {
$t170 = $l4; if ($t170 < 0 || $t170 + 1 > $__astroCompiler_N) __oob($t170);
$l1 = ord($__astroCompiler_M[$t170]);
$t171 = (((($l1 + 4294967231) & 0xFFFFFFFF) & 255) < 3);
if ($t171) { break 1; }
$l11 = ($l4 + 8) & 0xFFFFFFFF;
$t172 = (($l1 & 255) !== 64);
if ($t172) { break 2; }
$l15 = ($l4 + 4) & 0xFFFFFFFF;
$t173 = $l15; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l1 = unpack('V', $__astroCompiler_M, $t173)[1];
$t174 = $l1 + 65; if ($t174 < 0 || $t174 + 1 > $__astroCompiler_N) __oob($t174);
$t175 = ord($__astroCompiler_M[$t174]);
if ($t175) { break 4; }
$t176 = $l1 + 36; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l16 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = $l1 + 32; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l17 = unpack('V', $__astroCompiler_M, $t177)[1];
do {
do {
do {
do {
$t178 = $l1 + 8; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = ((unpack('V', $__astroCompiler_M, $t178)[1]) === 0);
if ($t179) { break 1; }
C5931::f5931(($l2 + 208) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t180 = $l2 + 212; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l18 = ((unpack('V', $__astroCompiler_M, $t180)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t181 = $l2 + 208; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l1 = unpack('V', $__astroCompiler_M, $t181)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t182 = ($l18 === 0);
if ($t182) { break 2; }
do {
do {
do {
do {
$t183 = $l1; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$t184 = ord($__astroCompiler_M[$t183]);
if ($t184 === 0) { break 1; } elseif ($t184 === 1) { break 2; } elseif ($t184 === 2) { break 3; } else { break 1; }
} while (false);
$l19 = ($l1 + 4) & 0xFFFFFFFF;
$t185 = $l19; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l20 = unpack('V', $__astroCompiler_M, $t185)[1];
$t186 = $l20 + 52; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$t187 = $l20 + 56; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
C636::f636(($l2 + 364) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t186)[1], unpack('V', $__astroCompiler_M, $t187)[1]);
$t188 = $l19; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
C6162::f6162(($l2 + 200) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t188)[1]) + 8) & 0xFFFFFFFF);
$t189 = $l2 + 200; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l2 + 204; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
C636::f636(($l2 + 432) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t189)[1], unpack('V', $__astroCompiler_M, $t190)[1]);
C636::f636(($l2 + 376) & 0xFFFFFFFF, $l17, $l16);
$t191 = $l2 + 440; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$t192 = $l13 + 8; $t193 = unpack('V', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l2 + 432; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l13; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
$t197 = $l2 + 400; $t198 = 0; if ($t197 < 0 || $t197 + 1 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255);
C825::f825(($l2 + 296) & 0xFFFFFFFF, $l10, ($l2 + 364) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
C268::f268(($l2 + 296) & 0xFFFFFFFF);
break 3;
} while (false);
$t199 = (($l1 + 4) & 0xFFFFFFFF); if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l19 = unpack('V', $__astroCompiler_M, $t199)[1];
$t200 = $l19 + 16; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$t201 = $l19 + 20; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
C636::f636(($l2 + 432) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t200)[1], unpack('V', $__astroCompiler_M, $t201)[1]);
C636::f636(($l2 + 376) & 0xFFFFFFFF, $l17, $l16);
C636::f636($l13, 1082310, 7);
$t202 = $l2 + 400; $t203 = 0; if ($t202 < 0 || $t202 + 1 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255);
C825::f825(($l2 + 296) & 0xFFFFFFFF, $l10, ($l2 + 432) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
C268::f268(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
$t204 = (($l1 + 4) & 0xFFFFFFFF); if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l19 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = $l19 + 16; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$t206 = $l19 + 20; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
C636::f636(($l2 + 432) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t205)[1], unpack('V', $__astroCompiler_M, $t206)[1]);
C636::f636(($l2 + 376) & 0xFFFFFFFF, $l17, $l16);
C636::f636($l13, 1083704, 1);
$t207 = $l2 + 400; $t208 = 1; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
C825::f825(($l2 + 296) & 0xFFFFFFFF, $l10, ($l2 + 432) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
C268::f268(($l2 + 296) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t209 = $l15; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$l1 = unpack('V', $__astroCompiler_M, $t209)[1];
$t210 = $l1 + 8; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = ((unpack('V', $__astroCompiler_M, $t210)[1]) === 0);
if ($t211) { break 1; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t212 = C2729::f2729($l1);
$t213 = $t212;
if ($t213) { break 1; }
C5931::f5931(($l2 + 192) & 0xFFFFFFFF, $l1);
$t214 = $l2 + 196; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l18 = ((unpack('V', $__astroCompiler_M, $t214)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t215 = $l2 + 192; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l1 = unpack('V', $__astroCompiler_M, $t215)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t216 = ($l18 === 0);
if ($t216) { break 3; }
$t217 = $l1 + 4; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$l19 = unpack('V', $__astroCompiler_M, $t217)[1];
$t218 = $l1; if ($t218 < 0 || $t218 + 1 > $__astroCompiler_N) __oob($t218);
$l20 = ord($__astroCompiler_M[$t218]);
$t219 = (($l19 + (($l20) ? 16 : 52)) & 0xFFFFFFFF); if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$l21 = unpack('V', $__astroCompiler_M, $t219)[1];
$t220 = (($l19 + (($l20) ? 20 : 56)) & 0xFFFFFFFF); if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$l19 = unpack('V', $__astroCompiler_M, $t220)[1];
$t221 = C108::f108($l9, $l21, $l19);
$t222 = ($t221 === 0);
if ($t222) { break 2; }
$l18 = ($l18 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t223 = C108::f108($l8, $l21, $l19);
$t224 = ($t223 === 0);
if ($t224) { continue 1; }
break;
}
} while (false);
$t225 = $l15; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = (unpack('V', $__astroCompiler_M, $t225)[1]) + 8; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = unpack('V', $__astroCompiler_M, $t226)[1];
if ($t227) { break 3; }
$l18 = 0;
break 2;
} while (false);
$t228 = $l15; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = (unpack('V', $__astroCompiler_M, $t228)[1]) + 8; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$t230 = unpack('V', $__astroCompiler_M, $t229)[1];
if ($t230) { continue 7; }
$l18 = 1;
} while (false);
C87::f87(($l2 + 376) & 0xFFFFFFFF, $l17, $l16, 46);
C826::f826(($l2 + 184) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
do {
$t231 = $l2 + 184; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$l1 = unpack('V', $__astroCompiler_M, $t231)[1];
$t232 = ($l1 === 0);
if ($t232) { break 1; }
$l20 = 1;
do {
$t233 = $l2 + 188; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$l19 = unpack('V', $__astroCompiler_M, $t233)[1];
$t234 = C716::f716($l1, $l19, 1088124, 3);
$t235 = $t234;
if ($t235) { break 1; }
$t236 = C716::f716($l1, $l19, 1088127, 4);
$t237 = $t236;
if ($t237) { break 1; }
$t238 = C716::f716($l1, $l19, 1088131, 7);
$t239 = $t238;
if ($t239) { break 1; }
$t240 = C716::f716($l1, $l19, 1088138, 4);
$t241 = $t240;
if ($t241) { break 1; }
$t242 = C716::f716($l1, $l19, 1088142, 4);
$t243 = $t242;
if ($t243) { break 1; }
$t244 = C716::f716($l1, $l19, 1088146, 4);
$t245 = $t244;
if ($t245) { break 1; }
$t246 = C716::f716($l1, $l19, 1088150, 6);
$t247 = $t246;
if ($t247) { break 1; }
$t248 = C716::f716($l1, $l19, 1088156, 4);
$l20 = $t248;
} while (false);
$t249 = $l18;
if ($t249) { continue 7; }
$t250 = ($l20 === 0);
if ($t250) { break 2; }
C827::f827(($l2 + 328) & 0xFFFFFFFF, $l4);
continue 7;
} while (false);
$t251 = $l18;
if ($t251) { continue 6; }
} while (false);
C827::f827(($l2 + 328) & 0xFFFFFFFF, $l4);
$t252 = $l2 + 380; $t253 = 6; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$__astroCompiler_M[$t252] = chr($t253 & 255); $__astroCompiler_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroCompiler_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroCompiler_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$t254 = $l2 + 376; $t255 = ($l2 + 280) & 0xFFFFFFFF; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255); $__astroCompiler_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroCompiler_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroCompiler_M[$t254 + 3] = chr(($t255 >> 24) & 255);
C635::f635(($l2 + 432) & 0xFFFFFFFF, 1048627, ($l2 + 376) & 0xFFFFFFFF);
do {
do {
$t256 = $l15; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$t257 = (unpack('V', $__astroCompiler_M, $t256)[1]) + 56; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$l1 = unpack('V', $__astroCompiler_M, $t257)[1];
$t258 = ($l1 === 0);
if ($t258) { break 1; }
C5931::f5931(($l2 + 176) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t259 = $l2 + 176; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$l1 = unpack('V', $__astroCompiler_M, $t259)[1];
$t260 = $l2 + 180; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
C828::f828(($l2 + 296) & 0xFFFFFFFF, $l1, ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t260)[1]), 80))) & 0xFFFFFFFF);
$t261 = $l2 + 300; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$t262 = $l2 + 304; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
C7151::f7151(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t261)[1], unpack('V', $__astroCompiler_M, $t262)[1], 1084528, 1);
$t263 = $l2 + 368; $t264 = 8; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l2 + 364; $t266 = ($l2 + 376) & 0xFFFFFFFF; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
C635::f635(($l2 + 448) & 0xFFFFFFFF, 1050760, ($l2 + 364) & 0xFFFFFFFF);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
C21::f21(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 448) & 0xFFFFFFFF, 1084856, 2);
} while (false);
C636::f636(($l2 + 376) & 0xFFFFFFFF, $l17, $l16);
$t267 = $l2 + 440; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$t268 = $l13 + 8; $t269 = unpack('V', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 4 > $__astroCompiler_N) __oob($t268);
$__astroCompiler_M[$t268] = chr($t269 & 255); $__astroCompiler_M[$t268 + 1] = chr(($t269 >> 8) & 255); $__astroCompiler_M[$t268 + 2] = chr(($t269 >> 16) & 255); $__astroCompiler_M[$t268 + 3] = chr(($t269 >> 24) & 255);
$t270 = $l2 + 432; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l13; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
$t273 = $l2 + 448; if ($t273 < 0 || $t273 + 8 > $__astroCompiler_N) __oob($t273);
$t274 = $l12; $t275 = unpack('P', $__astroCompiler_M, $t273)[1]; if ($t274 < 0 || $t274 + 8 > $__astroCompiler_N) __oob($t274);
__st64($__astroCompiler_M, $t274, $t275);
$t276 = $l2 + 456; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$t277 = $l12 + 8; $t278 = unpack('V', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$__astroCompiler_M[$t277] = chr($t278 & 255); $__astroCompiler_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroCompiler_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroCompiler_M[$t277 + 3] = chr(($t278 >> 24) & 255);
do {
$t279 = $l0 + 268; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l1 = unpack('V', $__astroCompiler_M, $t279)[1];
$t280 = $l0 + 260; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$t281 = ($l1 !== (unpack('V', $__astroCompiler_M, $t280)[1]));
if ($t281) { break 1; }
C829::f829($l7);
} while (false);
$l11 = ($l4 + 8) & 0xFFFFFFFF;
$t282 = $l0 + 264; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t282)[1]) + (__mul32($l1, 36))) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, 36);
$t283 = $l0 + 268; $t284 = ($l1 + 1) & 0xFFFFFFFF; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$__astroCompiler_M[$t283] = chr($t284 & 255); $__astroCompiler_M[$t283 + 1] = chr(($t284 >> 8) & 255); $__astroCompiler_M[$t283 + 2] = chr(($t284 >> 16) & 255); $__astroCompiler_M[$t283 + 3] = chr(($t284 >> 24) & 255);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t285 = $l2 + 280; $t286 = $l14; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$__astroCompiler_M[$t285] = chr($t286 & 255); $__astroCompiler_M[$t285 + 1] = chr(($t286 >> 8) & 255); $__astroCompiler_M[$t285 + 2] = chr(($t286 >> 16) & 255); $__astroCompiler_M[$t285 + 3] = chr(($t286 >> 24) & 255);
continue 5;
} while (false);
C827::f827(($l2 + 340) & 0xFFFFFFFF, $l4);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C827::f827(($l2 + 352) & 0xFFFFFFFF, $l4);
continue 2;
} while (false);
C827::f827(($l2 + 328) & 0xFFFFFFFF, $l4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t287 = $l2 + 336; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$l11 = unpack('V', $__astroCompiler_M, $t287)[1];
$t288 = $l2 + 384; $t289 = $l11; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$__astroCompiler_M[$t288] = chr($t289 & 255); $__astroCompiler_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroCompiler_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroCompiler_M[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l2 + 328; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
$l22 = unpack('P', $__astroCompiler_M, $t290)[1];
$t291 = $l2 + 376; $t292 = $l22; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
__st64($__astroCompiler_M, $t291, $t292);
$t293 = $l2 + 340; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
$t294 = $l2 + 388; $t295 = unpack('P', $__astroCompiler_M, $t293)[1]; if ($t294 < 0 || $t294 + 8 > $__astroCompiler_N) __oob($t294);
__st64($__astroCompiler_M, $t294, $t295);
$t296 = $l2 + 348; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$t297 = $l2 + 396; $t298 = unpack('V', $__astroCompiler_M, $t296)[1]; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$__astroCompiler_M[$t297] = chr($t298 & 255); $__astroCompiler_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroCompiler_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroCompiler_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l2 + 352; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
$t300 = $l2 + 400; $t301 = unpack('P', $__astroCompiler_M, $t299)[1]; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
__st64($__astroCompiler_M, $t300, $t301);
$t302 = $l2 + 360; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$t303 = $l2 + 408; $t304 = unpack('V', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l2 + 256; $t306 = $l11; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
$__astroCompiler_M[$t305] = chr($t306 & 255); $__astroCompiler_M[$t305 + 1] = chr(($t306 >> 8) & 255); $__astroCompiler_M[$t305 + 2] = chr(($t306 >> 16) & 255); $__astroCompiler_M[$t305 + 3] = chr(($t306 >> 24) & 255);
$t307 = $l2 + 248; $t308 = $l22; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
__st64($__astroCompiler_M, $t307, $t308);
$t309 = $l2 + 396; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$t310 = $l2 + 272; $t311 = unpack('V', $__astroCompiler_M, $t309)[1]; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$__astroCompiler_M[$t310] = chr($t311 & 255); $__astroCompiler_M[$t310 + 1] = chr(($t311 >> 8) & 255); $__astroCompiler_M[$t310 + 2] = chr(($t311 >> 16) & 255); $__astroCompiler_M[$t310 + 3] = chr(($t311 >> 24) & 255);
$t312 = $l2 + 388; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
$t313 = $l2 + 264; $t314 = unpack('P', $__astroCompiler_M, $t312)[1]; if ($t313 < 0 || $t313 + 8 > $__astroCompiler_N) __oob($t313);
__st64($__astroCompiler_M, $t313, $t314);
$t315 = $l2 + 408; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$t316 = $l2 + 288; $t317 = unpack('V', $__astroCompiler_M, $t315)[1]; if ($t316 < 0 || $t316 + 4 > $__astroCompiler_N) __oob($t316);
$__astroCompiler_M[$t316] = chr($t317 & 255); $__astroCompiler_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroCompiler_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroCompiler_M[$t316 + 3] = chr(($t317 >> 24) & 255);
$t318 = $l2 + 400; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
$t319 = $l2 + 280; $t320 = unpack('P', $__astroCompiler_M, $t318)[1]; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
__st64($__astroCompiler_M, $t319, $t320);
$l4 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$t321 = $l2 + 252; if ($t321 < 0 || $t321 + 4 > $__astroCompiler_N) __oob($t321);
$l5 = unpack('V', $__astroCompiler_M, $t321)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t322 = ($l4 === 0);
if ($t322) { break 2; }
$t323 = $l5; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
C821::f821($l0, unpack('V', $__astroCompiler_M, $t323)[1]);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t324 = ($l11 === 0);
if ($t324) { break 1; }
C824::f824($l0, 1, 0);
} while (false);
do {
$t325 = $l0 + 391; if ($t325 < 0 || $t325 + 1 > $__astroCompiler_N) __oob($t325);
$t326 = ord($__astroCompiler_M[$t325]);
if ($t326) { break 1; }
$t327 = $l0 + 292; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$l1 = unpack('V', $__astroCompiler_M, $t327)[1];
$t328 = ($l1 === 0);
if ($t328) { break 1; }
C830::f830(($l2 + 376) & 0xFFFFFFFF, $l6);
do {
do {
$t329 = $l2 + 376; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$t330 = ((unpack('V', $__astroCompiler_M, $t329)[1]) === 4294967295);
if ($t330) { break 1; }
$t331 = $l2 + 384; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
$t332 = $l2 + 440; $t333 = unpack('V', $__astroCompiler_M, $t331)[1]; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$__astroCompiler_M[$t332] = chr($t333 & 255); $__astroCompiler_M[$t332 + 1] = chr(($t333 >> 8) & 255); $__astroCompiler_M[$t332 + 2] = chr(($t333 >> 16) & 255); $__astroCompiler_M[$t332 + 3] = chr(($t333 >> 24) & 255);
$t334 = $l2 + 376; if ($t334 < 0 || $t334 + 8 > $__astroCompiler_N) __oob($t334);
$t335 = $l2 + 432; $t336 = unpack('P', $__astroCompiler_M, $t334)[1]; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
__st64($__astroCompiler_M, $t335, $t336);
break 2;
} while (false);
C636::f636(($l2 + 432) & 0xFFFFFFFF, 1083216, 7);
$t337 = $l0 + 292; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$l1 = unpack('V', $__astroCompiler_M, $t337)[1];
} while (false);
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t338 = ($l1 === $l4);
if ($t338) { break 2; }
$t339 = $l2 + 364; $t340 = $l4; if ($t339 < 0 || $t339 + 4 > $__astroCompiler_N) __oob($t339);
$__astroCompiler_M[$t339] = chr($t340 & 255); $__astroCompiler_M[$t339 + 1] = chr(($t340 >> 8) & 255); $__astroCompiler_M[$t339 + 2] = chr(($t340 >> 16) & 255); $__astroCompiler_M[$t339 + 3] = chr(($t340 >> 24) & 255);
$t341 = $l2 + 388; $t342 = 13; if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$__astroCompiler_M[$t341] = chr($t342 & 255); $__astroCompiler_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroCompiler_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroCompiler_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = $l2 + 380; $t344 = 8; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
$__astroCompiler_M[$t343] = chr($t344 & 255); $__astroCompiler_M[$t343 + 1] = chr(($t344 >> 8) & 255); $__astroCompiler_M[$t343 + 2] = chr(($t344 >> 16) & 255); $__astroCompiler_M[$t343 + 3] = chr(($t344 >> 24) & 255);
$t345 = $l2 + 384; $t346 = ($l2 + 364) & 0xFFFFFFFF; if ($t345 < 0 || $t345 + 4 > $__astroCompiler_N) __oob($t345);
$__astroCompiler_M[$t345] = chr($t346 & 255); $__astroCompiler_M[$t345 + 1] = chr(($t346 >> 8) & 255); $__astroCompiler_M[$t345 + 2] = chr(($t346 >> 16) & 255); $__astroCompiler_M[$t345 + 3] = chr(($t346 >> 24) & 255);
$t347 = $l2 + 376; $t348 = ($l2 + 432) & 0xFFFFFFFF; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$__astroCompiler_M[$t347] = chr($t348 & 255); $__astroCompiler_M[$t347 + 1] = chr(($t348 >> 8) & 255); $__astroCompiler_M[$t347 + 2] = chr(($t348 >> 16) & 255); $__astroCompiler_M[$t347 + 3] = chr(($t348 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1076048, ($l2 + 376) & 0xFFFFFFFF);
$t349 = $l2 + 304; if ($t349 < 0 || $t349 + 4 > $__astroCompiler_N) __oob($t349);
$l5 = unpack('V', $__astroCompiler_M, $t349)[1];
$t350 = $l2 + 456; $t351 = $l5; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$__astroCompiler_M[$t350] = chr($t351 & 255); $__astroCompiler_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroCompiler_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroCompiler_M[$t350 + 3] = chr(($t351 >> 24) & 255);
$t352 = $l2 + 296; if ($t352 < 0 || $t352 + 8 > $__astroCompiler_N) __oob($t352);
$t353 = $l2 + 448; $t354 = unpack('P', $__astroCompiler_M, $t352)[1]; if ($t353 < 0 || $t353 + 8 > $__astroCompiler_N) __oob($t353);
__st64($__astroCompiler_M, $t353, $t354);
$t355 = $l2 + 452; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t355)[1], $l5);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
C20::f20(($l2 + 448) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C20::f20(($l2 + 432) & 0xFFFFFFFF);
} while (false);
do {
$t356 = $l0 + 268; if ($t356 < 0 || $t356 + 4 > $__astroCompiler_N) __oob($t356);
$l1 = unpack('V', $__astroCompiler_M, $t356)[1];
$t357 = ($l1 === 0);
if ($t357) { break 1; }
$t358 = $l0 + 380; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
$t359 = unpack('V', $__astroCompiler_M, $t358)[1];
if ($t359) { break 1; }
$t360 = $l0 + 392; if ($t360 < 0 || $t360 + 1 > $__astroCompiler_N) __oob($t360);
$t361 = (ord($__astroCompiler_M[$t360])) & 1;
if ($t361) { break 1; }
$l5 = ($l0 + 260) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t362 = ($l1 === $l4);
if ($t362) { break 2; }
do {
do {
$t363 = C831::f831($l5, $l4, 1085364);
$t364 = C631::f631(($t363 + 24) & 0xFFFFFFFF, 1085380);
$t365 = $t364;
if ($t365) { break 1; }
$t366 = C831::f831($l5, $l4, 1085388);
$l18 = $t366;
$t367 = C831::f831($l5, $l4, 1085404);
$l13 = $t367;
$t368 = C831::f831($l5, $l4, 1085420);
$l10 = $t368;
$t369 = $l2 + 396; $t370 = 8; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l2 + 392; $t372 = ($l10 + 24) & 0xFFFFFFFF; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$__astroCompiler_M[$t371] = chr($t372 & 255); $__astroCompiler_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroCompiler_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroCompiler_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l2 + 388; $t374 = 8; if ($t373 < 0 || $t373 + 4 > $__astroCompiler_N) __oob($t373);
$__astroCompiler_M[$t373] = chr($t374 & 255); $__astroCompiler_M[$t373 + 1] = chr(($t374 >> 8) & 255); $__astroCompiler_M[$t373 + 2] = chr(($t374 >> 16) & 255); $__astroCompiler_M[$t373 + 3] = chr(($t374 >> 24) & 255);
$t375 = $l2 + 384; $t376 = $l13; if ($t375 < 0 || $t375 + 4 > $__astroCompiler_N) __oob($t375);
$__astroCompiler_M[$t375] = chr($t376 & 255); $__astroCompiler_M[$t375 + 1] = chr(($t376 >> 8) & 255); $__astroCompiler_M[$t375 + 2] = chr(($t376 >> 16) & 255); $__astroCompiler_M[$t375 + 3] = chr(($t376 >> 24) & 255);
$t377 = $l2 + 380; $t378 = 8; if ($t377 < 0 || $t377 + 4 > $__astroCompiler_N) __oob($t377);
$__astroCompiler_M[$t377] = chr($t378 & 255); $__astroCompiler_M[$t377 + 1] = chr(($t378 >> 8) & 255); $__astroCompiler_M[$t377 + 2] = chr(($t378 >> 16) & 255); $__astroCompiler_M[$t377 + 3] = chr(($t378 >> 24) & 255);
$t379 = $l2 + 376; $t380 = ($l18 + 12) & 0xFFFFFFFF; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
$__astroCompiler_M[$t379] = chr($t380 & 255); $__astroCompiler_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroCompiler_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroCompiler_M[$t379 + 3] = chr(($t380 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1076152, ($l2 + 376) & 0xFFFFFFFF);
$t381 = $l2 + 304; if ($t381 < 0 || $t381 + 4 > $__astroCompiler_N) __oob($t381);
$l18 = unpack('V', $__astroCompiler_M, $t381)[1];
$t382 = $l2 + 456; $t383 = $l18; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$__astroCompiler_M[$t382] = chr($t383 & 255); $__astroCompiler_M[$t382 + 1] = chr(($t383 >> 8) & 255); $__astroCompiler_M[$t382 + 2] = chr(($t383 >> 16) & 255); $__astroCompiler_M[$t382 + 3] = chr(($t383 >> 24) & 255);
$t384 = $l2 + 296; if ($t384 < 0 || $t384 + 8 > $__astroCompiler_N) __oob($t384);
$t385 = $l2 + 448; $t386 = unpack('P', $__astroCompiler_M, $t384)[1]; if ($t385 < 0 || $t385 + 8 > $__astroCompiler_N) __oob($t385);
__st64($__astroCompiler_M, $t385, $t386);
$t387 = $l2 + 452; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t387)[1], $l18);
C20::f20(($l2 + 448) & 0xFFFFFFFF);
break 2;
} while (false);
$t388 = C831::f831($l5, $l4, 1085436);
$l18 = $t388;
$t389 = C831::f831($l5, $l4, 1085452);
$l13 = $t389;
$t390 = $l2 + 388; $t391 = 8; if ($t390 < 0 || $t390 + 4 > $__astroCompiler_N) __oob($t390);
$__astroCompiler_M[$t390] = chr($t391 & 255); $__astroCompiler_M[$t390 + 1] = chr(($t391 >> 8) & 255); $__astroCompiler_M[$t390 + 2] = chr(($t391 >> 16) & 255); $__astroCompiler_M[$t390 + 3] = chr(($t391 >> 24) & 255);
$t392 = $l2 + 384; $t393 = $l13; if ($t392 < 0 || $t392 + 4 > $__astroCompiler_N) __oob($t392);
$__astroCompiler_M[$t392] = chr($t393 & 255); $__astroCompiler_M[$t392 + 1] = chr(($t393 >> 8) & 255); $__astroCompiler_M[$t392 + 2] = chr(($t393 >> 16) & 255); $__astroCompiler_M[$t392 + 3] = chr(($t393 >> 24) & 255);
$t394 = $l2 + 380; $t395 = 8; if ($t394 < 0 || $t394 + 4 > $__astroCompiler_N) __oob($t394);
$__astroCompiler_M[$t394] = chr($t395 & 255); $__astroCompiler_M[$t394 + 1] = chr(($t395 >> 8) & 255); $__astroCompiler_M[$t394 + 2] = chr(($t395 >> 16) & 255); $__astroCompiler_M[$t394 + 3] = chr(($t395 >> 24) & 255);
$t396 = $l2 + 376; $t397 = ($l18 + 12) & 0xFFFFFFFF; if ($t396 < 0 || $t396 + 4 > $__astroCompiler_N) __oob($t396);
$__astroCompiler_M[$t396] = chr($t397 & 255); $__astroCompiler_M[$t396 + 1] = chr(($t397 >> 8) & 255); $__astroCompiler_M[$t396 + 2] = chr(($t397 >> 16) & 255); $__astroCompiler_M[$t396 + 3] = chr(($t397 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1076125, ($l2 + 376) & 0xFFFFFFFF);
$t398 = $l2 + 304; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$l18 = unpack('V', $__astroCompiler_M, $t398)[1];
$t399 = $l2 + 456; $t400 = $l18; if ($t399 < 0 || $t399 + 4 > $__astroCompiler_N) __oob($t399);
$__astroCompiler_M[$t399] = chr($t400 & 255); $__astroCompiler_M[$t399 + 1] = chr(($t400 >> 8) & 255); $__astroCompiler_M[$t399 + 2] = chr(($t400 >> 16) & 255); $__astroCompiler_M[$t399 + 3] = chr(($t400 >> 24) & 255);
$t401 = $l2 + 296; if ($t401 < 0 || $t401 + 8 > $__astroCompiler_N) __oob($t401);
$t402 = $l2 + 448; $t403 = unpack('P', $__astroCompiler_M, $t401)[1]; if ($t402 < 0 || $t402 + 8 > $__astroCompiler_N) __oob($t402);
__st64($__astroCompiler_M, $t402, $t403);
$t404 = $l2 + 452; if ($t404 < 0 || $t404 + 4 > $__astroCompiler_N) __oob($t404);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t404)[1], $l18);
C20::f20(($l2 + 448) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C824::f824($l0, 1, 0);
} while (false);
do {
$t405 = $l11;
if ($t405) { break 1; }
C824::f824($l0, 1, 0);
} while (false);
do {
$t406 = $l0 + 380; if ($t406 < 0 || $t406 + 4 > $__astroCompiler_N) __oob($t406);
$t407 = unpack('V', $__astroCompiler_M, $t406)[1];
if ($t407) { break 1; }
$t408 = $l0 + 392; if ($t408 < 0 || $t408 + 1 > $__astroCompiler_N) __oob($t408);
$t409 = (ord($__astroCompiler_M[$t408])) & 1;
if ($t409) { break 1; }
do {
do {
$t410 = $l0 + 268; if ($t410 < 0 || $t410 + 4 > $__astroCompiler_N) __oob($t410);
$l4 = unpack('V', $__astroCompiler_M, $t410)[1];
$t411 = ($l4 === 0);
if ($t411) { break 1; }
$t412 = $l0 + 264; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$l5 = unpack('V', $__astroCompiler_M, $t412)[1];
C832::f832(($l2 + 296) & 0xFFFFFFFF, $l5, ($l5 + (__mul32($l4, 36))) & 0xFFFFFFFF);
$t413 = $l2 + 300; if ($t413 < 0 || $t413 + 4 > $__astroCompiler_N) __oob($t413);
$t414 = $l2 + 304; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
C7151::f7151(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t413)[1], unpack('V', $__astroCompiler_M, $t414)[1], 1081542, 2);
$t415 = $l2 + 452; $t416 = 8; if ($t415 < 0 || $t415 + 4 > $__astroCompiler_N) __oob($t415);
$__astroCompiler_M[$t415] = chr($t416 & 255); $__astroCompiler_M[$t415 + 1] = chr(($t416 >> 8) & 255); $__astroCompiler_M[$t415 + 2] = chr(($t416 >> 16) & 255); $__astroCompiler_M[$t415 + 3] = chr(($t416 >> 24) & 255);
$t417 = $l2 + 448; $t418 = ($l2 + 376) & 0xFFFFFFFF; if ($t417 < 0 || $t417 + 4 > $__astroCompiler_N) __oob($t417);
$__astroCompiler_M[$t417] = chr($t418 & 255); $__astroCompiler_M[$t417 + 1] = chr(($t418 >> 8) & 255); $__astroCompiler_M[$t417 + 2] = chr(($t418 >> 16) & 255); $__astroCompiler_M[$t417 + 3] = chr(($t418 >> 24) & 255);
C635::f635(($l2 + 328) & 0xFFFFFFFF, 1075604, ($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
C21::f21(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 328) & 0xFFFFFFFF, 1084526, 2);
} while (false);
do {
do {
$t419 = $l0 + 172; if ($t419 < 0 || $t419 + 4 > $__astroCompiler_N) __oob($t419);
$l5 = unpack('V', $__astroCompiler_M, $t419)[1];
$t420 = ($l5 === 0);
if ($t420) { break 1; }
$t421 = $l0 + 168; if ($t421 < 0 || $t421 + 4 > $__astroCompiler_N) __oob($t421);
$l4 = unpack('V', $__astroCompiler_M, $t421)[1];
$l5 = ($l4 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
C833::f833(($l2 + 296) & 0xFFFFFFFF, $l4, $l5);
C191::f191(($l2 + 296) & 0xFFFFFFFF, $l4, $l5);
$t422 = $l2 + 300; if ($t422 < 0 || $t422 + 4 > $__astroCompiler_N) __oob($t422);
$t423 = $l2 + 304; if ($t423 < 0 || $t423 + 4 > $__astroCompiler_N) __oob($t423);
C7151::f7151(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t422)[1], unpack('V', $__astroCompiler_M, $t423)[1], 1084528, 1);
$t424 = $l2 + 452; $t425 = 8; if ($t424 < 0 || $t424 + 4 > $__astroCompiler_N) __oob($t424);
$__astroCompiler_M[$t424] = chr($t425 & 255); $__astroCompiler_M[$t424 + 1] = chr(($t425 >> 8) & 255); $__astroCompiler_M[$t424 + 2] = chr(($t425 >> 16) & 255); $__astroCompiler_M[$t424 + 3] = chr(($t425 >> 24) & 255);
$t426 = $l2 + 448; $t427 = ($l2 + 376) & 0xFFFFFFFF; if ($t426 < 0 || $t426 + 4 > $__astroCompiler_N) __oob($t426);
$__astroCompiler_M[$t426] = chr($t427 & 255); $__astroCompiler_M[$t426 + 1] = chr(($t427 >> 8) & 255); $__astroCompiler_M[$t426 + 2] = chr(($t427 >> 16) & 255); $__astroCompiler_M[$t426 + 3] = chr(($t427 >> 24) & 255);
C635::f635(($l2 + 340) & 0xFFFFFFFF, 1075604, ($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
C21::f21(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 340) & 0xFFFFFFFF, 1084526, 2);
} while (false);
do {
do {
$t428 = $l0 + 184; if ($t428 < 0 || $t428 + 4 > $__astroCompiler_N) __oob($t428);
$l4 = unpack('V', $__astroCompiler_M, $t428)[1];
$t429 = ($l4 === 0);
if ($t429) { break 1; }
$t430 = 0 + 1079832; if ($t430 < 0 || $t430 + 8 > $__astroCompiler_N) __oob($t430);
$t431 = $l2 + 384; $t432 = unpack('P', $__astroCompiler_M, $t430)[1]; if ($t431 < 0 || $t431 + 8 > $__astroCompiler_N) __oob($t431);
__st64($__astroCompiler_M, $t431, $t432);
$t433 = 0 + 1079824; if ($t433 < 0 || $t433 + 8 > $__astroCompiler_N) __oob($t433);
$t434 = $l2 + 376; $t435 = unpack('P', $__astroCompiler_M, $t433)[1]; if ($t434 < 0 || $t434 + 8 > $__astroCompiler_N) __oob($t434);
__st64($__astroCompiler_M, $t434, $t435);
$t436 = $l2 + 456; $t437 = 0; if ($t436 < 0 || $t436 + 4 > $__astroCompiler_N) __oob($t436);
$__astroCompiler_M[$t436] = chr($t437 & 255); $__astroCompiler_M[$t436 + 1] = chr(($t437 >> 8) & 255); $__astroCompiler_M[$t436 + 2] = chr(($t437 >> 16) & 255); $__astroCompiler_M[$t436 + 3] = chr(($t437 >> 24) & 255);
$t438 = $l2 + 448; $t439 = 17179869184; if ($t438 < 0 || $t438 + 8 > $__astroCompiler_N) __oob($t438);
__st64($__astroCompiler_M, $t438, $t439);
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l13 = ($l0 + 408) & 0xFFFFFFFF;
$t440 = $l0 + 180; if ($t440 < 0 || $t440 + 4 > $__astroCompiler_N) __oob($t440);
$l4 = unpack('V', $__astroCompiler_M, $t440)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t441 = ($l5 === 0);
if ($t441) { break 1; }
$l18 = ($l4 + 4) & 0xFFFFFFFF;
$t442 = $l18; if ($t442 < 0 || $t442 + 4 > $__astroCompiler_N) __oob($t442);
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$t443 = $l1; if ($t443 < 0 || $t443 + 4 > $__astroCompiler_N) __oob($t443);
C86::f86(($l2 + 168) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t442)[1], unpack('V', $__astroCompiler_M, $t443)[1], 46);
$t444 = $l2 + 168; if ($t444 < 0 || $t444 + 4 > $__astroCompiler_N) __oob($t444);
$t445 = (((unpack('V', $__astroCompiler_M, $t444)[1]) & 1) === 0);
if ($t445) { break 2; }
$t446 = $l2 + 172; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
C834::f834(($l2 + 160) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t446)[1], 1084532);
$t447 = $l2 + 164; if ($t447 < 0 || $t447 + 4 > $__astroCompiler_N) __oob($t447);
$l1 = unpack('V', $__astroCompiler_M, $t447)[1];
$t448 = $l2 + 160; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$l18 = unpack('V', $__astroCompiler_M, $t448)[1];
break 3;
} while (false);
$t449 = $l2 + 452; if ($t449 < 0 || $t449 + 4 > $__astroCompiler_N) __oob($t449);
$t450 = $l2 + 456; if ($t450 < 0 || $t450 + 4 > $__astroCompiler_N) __oob($t450);
C7151::f7151(($l2 + 296) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t449)[1], unpack('V', $__astroCompiler_M, $t450)[1], 1081542, 2);
$t451 = $l2 + 436; $t452 = 8; if ($t451 < 0 || $t451 + 4 > $__astroCompiler_N) __oob($t451);
$__astroCompiler_M[$t451] = chr($t452 & 255); $__astroCompiler_M[$t451 + 1] = chr(($t452 >> 8) & 255); $__astroCompiler_M[$t451 + 2] = chr(($t452 >> 16) & 255); $__astroCompiler_M[$t451 + 3] = chr(($t452 >> 24) & 255);
$t453 = $l2 + 432; $t454 = ($l2 + 296) & 0xFFFFFFFF; if ($t453 < 0 || $t453 + 4 > $__astroCompiler_N) __oob($t453);
$__astroCompiler_M[$t453] = chr($t454 & 255); $__astroCompiler_M[$t453 + 1] = chr(($t454 >> 8) & 255); $__astroCompiler_M[$t453 + 2] = chr(($t454 >> 16) & 255); $__astroCompiler_M[$t453 + 3] = chr(($t454 >> 24) & 255);
C635::f635(($l2 + 352) & 0xFFFFFFFF, 1075604, ($l2 + 432) & 0xFFFFFFFF);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
C21::f21(($l2 + 448) & 0xFFFFFFFF);
C10479::f10479(($l2 + 376) & 0xFFFFFFFF);
break 5;
} while (false);
$t455 = $l1; if ($t455 < 0 || $t455 + 4 > $__astroCompiler_N) __oob($t455);
$l1 = unpack('V', $__astroCompiler_M, $t455)[1];
$t456 = $l18; if ($t456 < 0 || $t456 + 4 > $__astroCompiler_N) __oob($t456);
$l18 = unpack('V', $__astroCompiler_M, $t456)[1];
} while (false);
do {
$t457 = C114::f114($l13, $l18, $l1);
$l1 = $t457;
$t458 = ($l1 === 0);
if ($t458) { break 1; }
C11742::f11742(($l2 + 296) & 0xFFFFFFFF, $l1);
$t459 = C835::f835(($l2 + 376) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$t460 = ($t459 === 0);
if ($t460) { break 1; }
$t461 = $l2 + 436; $t462 = 8; if ($t461 < 0 || $t461 + 4 > $__astroCompiler_N) __oob($t461);
$__astroCompiler_M[$t461] = chr($t462 & 255); $__astroCompiler_M[$t461 + 1] = chr(($t462 >> 8) & 255); $__astroCompiler_M[$t461 + 2] = chr(($t462 >> 16) & 255); $__astroCompiler_M[$t461 + 3] = chr(($t462 >> 24) & 255);
$t463 = $l2 + 432; $t464 = $l1; if ($t463 < 0 || $t463 + 4 > $__astroCompiler_N) __oob($t463);
$__astroCompiler_M[$t463] = chr($t464 & 255); $__astroCompiler_M[$t463 + 1] = chr(($t464 >> 8) & 255); $__astroCompiler_M[$t463 + 2] = chr(($t464 >> 16) & 255); $__astroCompiler_M[$t463 + 3] = chr(($t464 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1078624, ($l2 + 432) & 0xFFFFFFFF);
C802::f802(($l2 + 448) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C636::f636(($l2 + 352) & 0xFFFFFFFF, 1084526, 2);
} while (false);
do {
do {
$t465 = $l0 + 208; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
$l4 = unpack('V', $__astroCompiler_M, $t465)[1];
$t466 = ($l4 === 0);
if ($t466) { break 1; }
$t467 = $l0 + 204; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$l5 = unpack('V', $__astroCompiler_M, $t467)[1];
C836::f836(($l2 + 296) & 0xFFFFFFFF, $l5, ($l5 + (__mul32($l4, 12))) & 0xFFFFFFFF);
$t468 = $l2 + 300; if ($t468 < 0 || $t468 + 4 > $__astroCompiler_N) __oob($t468);
$t469 = $l2 + 304; if ($t469 < 0 || $t469 + 4 > $__astroCompiler_N) __oob($t469);
C7151::f7151(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t468)[1], unpack('V', $__astroCompiler_M, $t469)[1], 1081542, 2);
$t470 = $l2 + 452; $t471 = 8; if ($t470 < 0 || $t470 + 4 > $__astroCompiler_N) __oob($t470);
$__astroCompiler_M[$t470] = chr($t471 & 255); $__astroCompiler_M[$t470 + 1] = chr(($t471 >> 8) & 255); $__astroCompiler_M[$t470 + 2] = chr(($t471 >> 16) & 255); $__astroCompiler_M[$t470 + 3] = chr(($t471 >> 24) & 255);
$t472 = $l2 + 448; $t473 = ($l2 + 376) & 0xFFFFFFFF; if ($t472 < 0 || $t472 + 4 > $__astroCompiler_N) __oob($t472);
$__astroCompiler_M[$t472] = chr($t473 & 255); $__astroCompiler_M[$t472 + 1] = chr(($t473 >> 8) & 255); $__astroCompiler_M[$t472 + 2] = chr(($t473 >> 16) & 255); $__astroCompiler_M[$t472 + 3] = chr(($t473 >> 24) & 255);
C635::f635(($l2 + 364) & 0xFFFFFFFF, 1078265, ($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
C21::f21(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 364) & 0xFFFFFFFF, 1084548, 11);
} while (false);
do {
do {
$t474 = $l0 + 220; if ($t474 < 0 || $t474 + 4 > $__astroCompiler_N) __oob($t474);
$l4 = unpack('V', $__astroCompiler_M, $t474)[1];
$t475 = ($l4 === 0);
if ($t475) { break 1; }
$t476 = $l0 + 216; if ($t476 < 0 || $t476 + 4 > $__astroCompiler_N) __oob($t476);
$l5 = unpack('V', $__astroCompiler_M, $t476)[1];
C837::f837(($l2 + 296) & 0xFFFFFFFF, $l5, ($l5 + (__mul32($l4, 28))) & 0xFFFFFFFF);
do {
do {
$t477 = $l2 + 304; if ($t477 < 0 || $t477 + 4 > $__astroCompiler_N) __oob($t477);
$l4 = unpack('V', $__astroCompiler_M, $t477)[1];
$t478 = ($l4 === 0);
if ($t478) { break 1; }
$t479 = $l2 + 300; if ($t479 < 0 || $t479 + 4 > $__astroCompiler_N) __oob($t479);
C7151::f7151(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t479)[1], $l4, 1081542, 2);
$t480 = $l2 + 452; $t481 = 8; if ($t480 < 0 || $t480 + 4 > $__astroCompiler_N) __oob($t480);
$__astroCompiler_M[$t480] = chr($t481 & 255); $__astroCompiler_M[$t480 + 1] = chr(($t481 >> 8) & 255); $__astroCompiler_M[$t480 + 2] = chr(($t481 >> 16) & 255); $__astroCompiler_M[$t480 + 3] = chr(($t481 >> 24) & 255);
$t482 = $l2 + 448; $t483 = ($l2 + 376) & 0xFFFFFFFF; if ($t482 < 0 || $t482 + 4 > $__astroCompiler_N) __oob($t482);
$__astroCompiler_M[$t482] = chr($t483 & 255); $__astroCompiler_M[$t482 + 1] = chr(($t483 >> 8) & 255); $__astroCompiler_M[$t482 + 2] = chr(($t483 >> 16) & 255); $__astroCompiler_M[$t482 + 3] = chr(($t483 >> 24) & 255);
C635::f635(($l2 + 432) & 0xFFFFFFFF, 1075604, ($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 432) & 0xFFFFFFFF, 1084526, 2);
} while (false);
C21::f21(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 432) & 0xFFFFFFFF, 1084526, 2);
} while (false);
do {
do {
$t484 = $l6; if ($t484 < 0 || $t484 + 4 > $__astroCompiler_N) __oob($t484);
$t485 = ((unpack('V', $__astroCompiler_M, $t484)[1]) === 4294967295);
if ($t485) { break 1; }
$t486 = $l0 + 312; if ($t486 < 0 || $t486 + 4 > $__astroCompiler_N) __oob($t486);
$t487 = $l0 + 316; if ($t487 < 0 || $t487 + 4 > $__astroCompiler_N) __oob($t487);
C639::f639(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t486)[1], unpack('V', $__astroCompiler_M, $t487)[1]);
$t488 = $l2 + 300; $t489 = 9; if ($t488 < 0 || $t488 + 4 > $__astroCompiler_N) __oob($t488);
$__astroCompiler_M[$t488] = chr($t489 & 255); $__astroCompiler_M[$t488 + 1] = chr(($t489 >> 8) & 255); $__astroCompiler_M[$t488 + 2] = chr(($t489 >> 16) & 255); $__astroCompiler_M[$t488 + 3] = chr(($t489 >> 24) & 255);
$t490 = $l2 + 296; $t491 = ($l2 + 376) & 0xFFFFFFFF; if ($t490 < 0 || $t490 + 4 > $__astroCompiler_N) __oob($t490);
$__astroCompiler_M[$t490] = chr($t491 & 255); $__astroCompiler_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroCompiler_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroCompiler_M[$t490 + 3] = chr(($t491 >> 24) & 255);
C635::f635(($l2 + 448) & 0xFFFFFFFF, 1078624, ($l2 + 296) & 0xFFFFFFFF);
C140::f140(($l2 + 376) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 448) & 0xFFFFFFFF, 1084559, 15);
} while (false);
$t492 = $l2 + 428; $t493 = 8; if ($t492 < 0 || $t492 + 4 > $__astroCompiler_N) __oob($t492);
$__astroCompiler_M[$t492] = chr($t493 & 255); $__astroCompiler_M[$t492 + 1] = chr(($t493 >> 8) & 255); $__astroCompiler_M[$t492 + 2] = chr(($t493 >> 16) & 255); $__astroCompiler_M[$t492 + 3] = chr(($t493 >> 24) & 255);
$t494 = $l2 + 420; $t495 = 8; if ($t494 < 0 || $t494 + 4 > $__astroCompiler_N) __oob($t494);
$__astroCompiler_M[$t494] = chr($t495 & 255); $__astroCompiler_M[$t494 + 1] = chr(($t495 >> 8) & 255); $__astroCompiler_M[$t494 + 2] = chr(($t495 >> 16) & 255); $__astroCompiler_M[$t494 + 3] = chr(($t495 >> 24) & 255);
$t496 = $l2 + 412; $t497 = 8; if ($t496 < 0 || $t496 + 4 > $__astroCompiler_N) __oob($t496);
$__astroCompiler_M[$t496] = chr($t497 & 255); $__astroCompiler_M[$t496 + 1] = chr(($t497 >> 8) & 255); $__astroCompiler_M[$t496 + 2] = chr(($t497 >> 16) & 255); $__astroCompiler_M[$t496 + 3] = chr(($t497 >> 24) & 255);
$t498 = $l2 + 404; $t499 = 8; if ($t498 < 0 || $t498 + 4 > $__astroCompiler_N) __oob($t498);
$__astroCompiler_M[$t498] = chr($t499 & 255); $__astroCompiler_M[$t498 + 1] = chr(($t499 >> 8) & 255); $__astroCompiler_M[$t498 + 2] = chr(($t499 >> 16) & 255); $__astroCompiler_M[$t498 + 3] = chr(($t499 >> 24) & 255);
$t500 = $l2 + 396; $t501 = 8; if ($t500 < 0 || $t500 + 4 > $__astroCompiler_N) __oob($t500);
$__astroCompiler_M[$t500] = chr($t501 & 255); $__astroCompiler_M[$t500 + 1] = chr(($t501 >> 8) & 255); $__astroCompiler_M[$t500 + 2] = chr(($t501 >> 16) & 255); $__astroCompiler_M[$t500 + 3] = chr(($t501 >> 24) & 255);
$t502 = $l2 + 388; $t503 = 8; if ($t502 < 0 || $t502 + 4 > $__astroCompiler_N) __oob($t502);
$__astroCompiler_M[$t502] = chr($t503 & 255); $__astroCompiler_M[$t502 + 1] = chr(($t503 >> 8) & 255); $__astroCompiler_M[$t502 + 2] = chr(($t503 >> 16) & 255); $__astroCompiler_M[$t502 + 3] = chr(($t503 >> 24) & 255);
$t504 = $l2 + 380; $t505 = 10; if ($t504 < 0 || $t504 + 4 > $__astroCompiler_N) __oob($t504);
$__astroCompiler_M[$t504] = chr($t505 & 255); $__astroCompiler_M[$t504 + 1] = chr(($t505 >> 8) & 255); $__astroCompiler_M[$t504 + 2] = chr(($t505 >> 16) & 255); $__astroCompiler_M[$t504 + 3] = chr(($t505 >> 24) & 255);
$t506 = $l2 + 376; $t507 = 1084592; if ($t506 < 0 || $t506 + 4 > $__astroCompiler_N) __oob($t506);
$__astroCompiler_M[$t506] = chr($t507 & 255); $__astroCompiler_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroCompiler_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroCompiler_M[$t506 + 3] = chr(($t507 >> 24) & 255);
$t508 = $l2 + 424; $t509 = ($l2 + 432) & 0xFFFFFFFF; if ($t508 < 0 || $t508 + 4 > $__astroCompiler_N) __oob($t508);
$__astroCompiler_M[$t508] = chr($t509 & 255); $__astroCompiler_M[$t508 + 1] = chr(($t509 >> 8) & 255); $__astroCompiler_M[$t508 + 2] = chr(($t509 >> 16) & 255); $__astroCompiler_M[$t508 + 3] = chr(($t509 >> 24) & 255);
$t510 = $l2 + 416; $t511 = ($l2 + 364) & 0xFFFFFFFF; if ($t510 < 0 || $t510 + 4 > $__astroCompiler_N) __oob($t510);
$__astroCompiler_M[$t510] = chr($t511 & 255); $__astroCompiler_M[$t510 + 1] = chr(($t511 >> 8) & 255); $__astroCompiler_M[$t510 + 2] = chr(($t511 >> 16) & 255); $__astroCompiler_M[$t510 + 3] = chr(($t511 >> 24) & 255);
$t512 = $l2 + 408; $t513 = ($l2 + 352) & 0xFFFFFFFF; if ($t512 < 0 || $t512 + 4 > $__astroCompiler_N) __oob($t512);
$__astroCompiler_M[$t512] = chr($t513 & 255); $__astroCompiler_M[$t512 + 1] = chr(($t513 >> 8) & 255); $__astroCompiler_M[$t512 + 2] = chr(($t513 >> 16) & 255); $__astroCompiler_M[$t512 + 3] = chr(($t513 >> 24) & 255);
$t514 = $l2 + 400; $t515 = ($l2 + 340) & 0xFFFFFFFF; if ($t514 < 0 || $t514 + 4 > $__astroCompiler_N) __oob($t514);
$__astroCompiler_M[$t514] = chr($t515 & 255); $__astroCompiler_M[$t514 + 1] = chr(($t515 >> 8) & 255); $__astroCompiler_M[$t514 + 2] = chr(($t515 >> 16) & 255); $__astroCompiler_M[$t514 + 3] = chr(($t515 >> 24) & 255);
$t516 = $l2 + 392; $t517 = ($l2 + 328) & 0xFFFFFFFF; if ($t516 < 0 || $t516 + 4 > $__astroCompiler_N) __oob($t516);
$__astroCompiler_M[$t516] = chr($t517 & 255); $__astroCompiler_M[$t516 + 1] = chr(($t517 >> 8) & 255); $__astroCompiler_M[$t516 + 2] = chr(($t517 >> 16) & 255); $__astroCompiler_M[$t516 + 3] = chr(($t517 >> 24) & 255);
$t518 = $l2 + 384; $t519 = ($l2 + 448) & 0xFFFFFFFF; if ($t518 < 0 || $t518 + 4 > $__astroCompiler_N) __oob($t518);
$__astroCompiler_M[$t518] = chr($t519 & 255); $__astroCompiler_M[$t518 + 1] = chr(($t519 >> 8) & 255); $__astroCompiler_M[$t518 + 2] = chr(($t519 >> 16) & 255); $__astroCompiler_M[$t518 + 3] = chr(($t519 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1075788, ($l2 + 376) & 0xFFFFFFFF);
$t520 = $l2 + 300; if ($t520 < 0 || $t520 + 4 > $__astroCompiler_N) __oob($t520);
$t521 = $l2 + 304; if ($t521 < 0 || $t521 + 4 > $__astroCompiler_N) __oob($t521);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t520)[1], unpack('V', $__astroCompiler_M, $t521)[1]);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
C824::f824($l0, 1, 0);
C20::f20(($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 432) & 0xFFFFFFFF);
C20::f20(($l2 + 364) & 0xFFFFFFFF);
C20::f20(($l2 + 352) & 0xFFFFFFFF);
C20::f20(($l2 + 340) & 0xFFFFFFFF);
C20::f20(($l2 + 328) & 0xFFFFFFFF);
} while (false);
do {
$t522 = $l0 + 256; if ($t522 < 0 || $t522 + 1 > $__astroCompiler_N) __oob($t522);
$t523 = ((ord($__astroCompiler_M[$t522])) === 0);
if ($t523) { break 1; }
C638::f638(($l2 + 152) & 0xFFFFFFFF, ($l0 + 344) & 0xFFFFFFFF);
$t524 = $l2 + 156; if ($t524 < 0 || $t524 + 4 > $__astroCompiler_N) __oob($t524);
$t525 = $l2 + 152; if ($t525 < 0 || $t525 + 4 > $__astroCompiler_N) __oob($t525);
$l4 = unpack('V', $__astroCompiler_M, $t525)[1];
$t526 = $l2 + 452; $t527 = ($l4) ? (unpack('V', $__astroCompiler_M, $t524)[1]) : 21; if ($t526 < 0 || $t526 + 4 > $__astroCompiler_N) __oob($t526);
$__astroCompiler_M[$t526] = chr($t527 & 255); $__astroCompiler_M[$t526 + 1] = chr(($t527 >> 8) & 255); $__astroCompiler_M[$t526 + 2] = chr(($t527 >> 16) & 255); $__astroCompiler_M[$t526 + 3] = chr(($t527 >> 24) & 255);
$t528 = $l2 + 448; $t529 = ($l4) ? $l4 : 1084858; if ($t528 < 0 || $t528 + 4 > $__astroCompiler_N) __oob($t528);
$__astroCompiler_M[$t528] = chr($t529 & 255); $__astroCompiler_M[$t528 + 1] = chr(($t529 >> 8) & 255); $__astroCompiler_M[$t528 + 2] = chr(($t529 >> 16) & 255); $__astroCompiler_M[$t528 + 3] = chr(($t529 >> 24) & 255);
$t530 = $l2 + 388; $t531 = 10; if ($t530 < 0 || $t530 + 4 > $__astroCompiler_N) __oob($t530);
$__astroCompiler_M[$t530] = chr($t531 & 255); $__astroCompiler_M[$t530 + 1] = chr(($t531 >> 8) & 255); $__astroCompiler_M[$t530 + 2] = chr(($t531 >> 16) & 255); $__astroCompiler_M[$t530 + 3] = chr(($t531 >> 24) & 255);
$t532 = $l2 + 380; $t533 = 10; if ($t532 < 0 || $t532 + 4 > $__astroCompiler_N) __oob($t532);
$__astroCompiler_M[$t532] = chr($t533 & 255); $__astroCompiler_M[$t532 + 1] = chr(($t533 >> 8) & 255); $__astroCompiler_M[$t532 + 2] = chr(($t533 >> 16) & 255); $__astroCompiler_M[$t532 + 3] = chr(($t533 >> 24) & 255);
$t534 = $l2 + 376; $t535 = 1084892; if ($t534 < 0 || $t534 + 4 > $__astroCompiler_N) __oob($t534);
$__astroCompiler_M[$t534] = chr($t535 & 255); $__astroCompiler_M[$t534 + 1] = chr(($t535 >> 8) & 255); $__astroCompiler_M[$t534 + 2] = chr(($t535 >> 16) & 255); $__astroCompiler_M[$t534 + 3] = chr(($t535 >> 24) & 255);
$t536 = $l2 + 384; $t537 = ($l2 + 448) & 0xFFFFFFFF; if ($t536 < 0 || $t536 + 4 > $__astroCompiler_N) __oob($t536);
$__astroCompiler_M[$t536] = chr($t537 & 255); $__astroCompiler_M[$t536 + 1] = chr(($t537 >> 8) & 255); $__astroCompiler_M[$t536 + 2] = chr(($t537 >> 16) & 255); $__astroCompiler_M[$t536 + 3] = chr(($t537 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1076010, ($l2 + 376) & 0xFFFFFFFF);
$t538 = $l2 + 300; if ($t538 < 0 || $t538 + 4 > $__astroCompiler_N) __oob($t538);
$t539 = $l2 + 304; if ($t539 < 0 || $t539 + 4 > $__astroCompiler_N) __oob($t539);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t538)[1], unpack('V', $__astroCompiler_M, $t539)[1]);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
C824::f824($l0, 1084900, 22);
} while (false);
$t540 = $l2 + 272; if ($t540 < 0 || $t540 + 4 > $__astroCompiler_N) __oob($t540);
$l4 = ((unpack('V', $__astroCompiler_M, $t540)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t541 = $l2 + 268; if ($t541 < 0 || $t541 + 4 > $__astroCompiler_N) __oob($t541);
$l5 = unpack('V', $__astroCompiler_M, $t541)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t542 = ($l4 === 0);
if ($t542) { break 2; }
$t543 = $l5; if ($t543 < 0 || $t543 + 4 > $__astroCompiler_N) __oob($t543);
C821::f821($l0, unpack('V', $__astroCompiler_M, $t543)[1]);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C638::f638(($l2 + 144) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
do {
$t544 = $l2 + 144; if ($t544 < 0 || $t544 + 4 > $__astroCompiler_N) __oob($t544);
$l4 = unpack('V', $__astroCompiler_M, $t544)[1];
$t545 = ($l4 === 0);
if ($t545) { break 1; }
$t546 = $l2 + 148; if ($t546 < 0 || $t546 + 4 > $__astroCompiler_N) __oob($t546);
$l5 = unpack('V', $__astroCompiler_M, $t546)[1];
$t547 = ($l5 === 0);
if ($t547) { break 2; }
C87::f87(($l2 + 376) & 0xFFFFFFFF, $l4, $l5, 47);
C826::f826(($l2 + 136) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t548 = $l2 + 136; if ($t548 < 0 || $t548 + 4 > $__astroCompiler_N) __oob($t548);
$l4 = unpack('V', $__astroCompiler_M, $t548)[1];
$t549 = ($l4 === 0);
if ($t549) { break 3; }
$t550 = $l2 + 140; if ($t550 < 0 || $t550 + 4 > $__astroCompiler_N) __oob($t550);
$l5 = unpack('V', $__astroCompiler_M, $t550)[1];
$t551 = ($l5 === 0);
if ($t551) { break 3; }
C87::f87(($l2 + 376) & 0xFFFFFFFF, $l4, $l5, 46);
C781::f781(($l2 + 128) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t552 = $l2 + 132; if ($t552 < 0 || $t552 + 4 > $__astroCompiler_N) __oob($t552);
$t553 = $l2 + 128; if ($t553 < 0 || $t553 + 4 > $__astroCompiler_N) __oob($t553);
$l1 = unpack('V', $__astroCompiler_M, $t553)[1];
$l5 = ($l1) ? (unpack('V', $__astroCompiler_M, $t552)[1]) : $l5;
$t554 = ($l5 === 0);
if ($t554) { break 4; }
$t555 = $l2 + 404; $t556 = 1; if ($t555 < 0 || $t555 + 2 > $__astroCompiler_N) __oob($t555);
$__astroCompiler_M[$t555] = chr($t556 & 255); $__astroCompiler_M[$t555 + 1] = chr(($t556 >> 8) & 255);
$t557 = $l2 + 400; $t558 = 0; if ($t557 < 0 || $t557 + 4 > $__astroCompiler_N) __oob($t557);
$__astroCompiler_M[$t557] = chr($t558 & 255); $__astroCompiler_M[$t557 + 1] = chr(($t558 >> 8) & 255); $__astroCompiler_M[$t557 + 2] = chr(($t558 >> 16) & 255); $__astroCompiler_M[$t557 + 3] = chr(($t558 >> 24) & 255);
$l4 = ($l1) ? $l1 : $l4;
$t559 = $l2 + 392; $t560 = $l4; if ($t559 < 0 || $t559 + 4 > $__astroCompiler_N) __oob($t559);
$__astroCompiler_M[$t559] = chr($t560 & 255); $__astroCompiler_M[$t559 + 1] = chr(($t560 >> 8) & 255); $__astroCompiler_M[$t559 + 2] = chr(($t560 >> 16) & 255); $__astroCompiler_M[$t559 + 3] = chr(($t560 >> 24) & 255);
$t561 = $l2 + 388; $t562 = $l5; if ($t561 < 0 || $t561 + 4 > $__astroCompiler_N) __oob($t561);
$__astroCompiler_M[$t561] = chr($t562 & 255); $__astroCompiler_M[$t561 + 1] = chr(($t562 >> 8) & 255); $__astroCompiler_M[$t561 + 2] = chr(($t562 >> 16) & 255); $__astroCompiler_M[$t561 + 3] = chr(($t562 >> 24) & 255);
$t563 = $l2 + 384; $t564 = $l4; if ($t563 < 0 || $t563 + 4 > $__astroCompiler_N) __oob($t563);
$__astroCompiler_M[$t563] = chr($t564 & 255); $__astroCompiler_M[$t563 + 1] = chr(($t564 >> 8) & 255); $__astroCompiler_M[$t563 + 2] = chr(($t564 >> 16) & 255); $__astroCompiler_M[$t563 + 3] = chr(($t564 >> 24) & 255);
$t565 = $l2 + 380; $t566 = $l5; if ($t565 < 0 || $t565 + 4 > $__astroCompiler_N) __oob($t565);
$__astroCompiler_M[$t565] = chr($t566 & 255); $__astroCompiler_M[$t565 + 1] = chr(($t566 >> 8) & 255); $__astroCompiler_M[$t565 + 2] = chr(($t566 >> 16) & 255); $__astroCompiler_M[$t565 + 3] = chr(($t566 >> 24) & 255);
$t567 = $l2 + 376; $t568 = 0; if ($t567 < 0 || $t567 + 4 > $__astroCompiler_N) __oob($t567);
$__astroCompiler_M[$t567] = chr($t568 & 255); $__astroCompiler_M[$t567 + 1] = chr(($t568 >> 8) & 255); $__astroCompiler_M[$t567 + 2] = chr(($t568 >> 16) & 255); $__astroCompiler_M[$t567 + 3] = chr(($t568 >> 24) & 255);
$t569 = $l2 + 396; $t570 = ($l4 + $l5) & 0xFFFFFFFF; if ($t569 < 0 || $t569 + 4 > $__astroCompiler_N) __oob($t569);
$__astroCompiler_M[$t569] = chr($t570 & 255); $__astroCompiler_M[$t569 + 1] = chr(($t570 >> 8) & 255); $__astroCompiler_M[$t569 + 2] = chr(($t570 >> 16) & 255); $__astroCompiler_M[$t569 + 3] = chr(($t570 >> 24) & 255);
C706::f706(($l2 + 296) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
do {
$t571 = $l2 + 304; if ($t571 < 0 || $t571 + 4 > $__astroCompiler_N) __oob($t571);
$t572 = ((unpack('V', $__astroCompiler_M, $t571)[1]) === 0);
if ($t572) { break 1; }
$t573 = C631::f631(($l2 + 296) & 0xFFFFFFFF, 1088168);
$t574 = $t573;
if ($t574) { break 1; }
$t575 = $l2 + 380; $t576 = 8; if ($t575 < 0 || $t575 + 4 > $__astroCompiler_N) __oob($t575);
$__astroCompiler_M[$t575] = chr($t576 & 255); $__astroCompiler_M[$t575 + 1] = chr(($t576 >> 8) & 255); $__astroCompiler_M[$t575 + 2] = chr(($t576 >> 16) & 255); $__astroCompiler_M[$t575 + 3] = chr(($t576 >> 24) & 255);
$t577 = $l2 + 376; $t578 = ($l2 + 296) & 0xFFFFFFFF; if ($t577 < 0 || $t577 + 4 > $__astroCompiler_N) __oob($t577);
$__astroCompiler_M[$t577] = chr($t578 & 255); $__astroCompiler_M[$t577 + 1] = chr(($t578 >> 8) & 255); $__astroCompiler_M[$t577 + 2] = chr(($t578 >> 16) & 255); $__astroCompiler_M[$t577 + 3] = chr(($t578 >> 24) & 255);
C635::f635(($l2 + 364) & 0xFFFFFFFF, 1048813, ($l2 + 376) & 0xFFFFFFFF);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
break 6;
} while (false);
C636::f636(($l2 + 364) & 0xFFFFFFFF, 1088176, 11);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
break 5;
} while (false);
C636::f636(($l2 + 364) & 0xFFFFFFFF, 1088176, 11);
break 4;
} while (false);
C636::f636(($l2 + 364) & 0xFFFFFFFF, 1088176, 11);
break 3;
} while (false);
C636::f636(($l2 + 364) & 0xFFFFFFFF, 1088176, 11);
break 2;
} while (false);
C636::f636(($l2 + 364) & 0xFFFFFFFF, 1088176, 11);
} while (false);
$t579 = $l2 + 288; if ($t579 < 0 || $t579 + 4 > $__astroCompiler_N) __oob($t579);
$l1 = unpack('V', $__astroCompiler_M, $t579)[1];
$t580 = $l2 + 284; if ($t580 < 0 || $t580 + 4 > $__astroCompiler_N) __oob($t580);
$l5 = unpack('V', $__astroCompiler_M, $t580)[1];
C5931::f5931(($l2 + 120) & 0xFFFFFFFF, $l3);
$t581 = $l2 + 124; if ($t581 < 0 || $t581 + 4 > $__astroCompiler_N) __oob($t581);
$l9 = unpack('V', $__astroCompiler_M, $t581)[1];
$t582 = $l2 + 120; if ($t582 < 0 || $t582 + 4 > $__astroCompiler_N) __oob($t582);
$l19 = unpack('V', $__astroCompiler_M, $t582)[1];
$t583 = $l2 + 368; if ($t583 < 0 || $t583 + 8 > $__astroCompiler_N) __oob($t583);
$t584 = $l2 + 340; $t585 = unpack('P', $__astroCompiler_M, $t583)[1]; if ($t584 < 0 || $t584 + 8 > $__astroCompiler_N) __oob($t584);
__st64($__astroCompiler_M, $t584, $t585);
$t586 = $l0 + 258; if ($t586 < 0 || $t586 + 1 > $__astroCompiler_N) __oob($t586);
$l4 = ord($__astroCompiler_M[$t586]);
$t587 = $l2 + 356; $t588 = ($l4) ? 6 : 0; if ($t587 < 0 || $t587 + 4 > $__astroCompiler_N) __oob($t587);
$__astroCompiler_M[$t587] = chr($t588 & 255); $__astroCompiler_M[$t587 + 1] = chr(($t588 >> 8) & 255); $__astroCompiler_M[$t587 + 2] = chr(($t588 >> 16) & 255); $__astroCompiler_M[$t587 + 3] = chr(($t588 >> 24) & 255);
$t589 = $l2 + 352; $t590 = ($l4) ? 1083690 : 1; if ($t589 < 0 || $t589 + 4 > $__astroCompiler_N) __oob($t589);
$__astroCompiler_M[$t589] = chr($t590 & 255); $__astroCompiler_M[$t589 + 1] = chr(($t590 >> 8) & 255); $__astroCompiler_M[$t589 + 2] = chr(($t590 >> 16) & 255); $__astroCompiler_M[$t589 + 3] = chr(($t590 >> 24) & 255);
$t591 = $l2 + 404; $t592 = 10; if ($t591 < 0 || $t591 + 4 > $__astroCompiler_N) __oob($t591);
$__astroCompiler_M[$t591] = chr($t592 & 255); $__astroCompiler_M[$t591 + 1] = chr(($t592 >> 8) & 255); $__astroCompiler_M[$t591 + 2] = chr(($t592 >> 16) & 255); $__astroCompiler_M[$t591 + 3] = chr(($t592 >> 24) & 255);
$t593 = $l2 + 400; $t594 = 1085316; if ($t593 < 0 || $t593 + 4 > $__astroCompiler_N) __oob($t593);
$__astroCompiler_M[$t593] = chr($t594 & 255); $__astroCompiler_M[$t593 + 1] = chr(($t594 >> 8) & 255); $__astroCompiler_M[$t593 + 2] = chr(($t594 >> 16) & 255); $__astroCompiler_M[$t593 + 3] = chr(($t594 >> 24) & 255);
$t595 = $l2 + 396; $t596 = 10; if ($t595 < 0 || $t595 + 4 > $__astroCompiler_N) __oob($t595);
$__astroCompiler_M[$t595] = chr($t596 & 255); $__astroCompiler_M[$t595 + 1] = chr(($t596 >> 8) & 255); $__astroCompiler_M[$t595 + 2] = chr(($t596 >> 16) & 255); $__astroCompiler_M[$t595 + 3] = chr(($t596 >> 24) & 255);
$t597 = $l2 + 388; $t598 = 10; if ($t597 < 0 || $t597 + 4 > $__astroCompiler_N) __oob($t597);
$__astroCompiler_M[$t597] = chr($t598 & 255); $__astroCompiler_M[$t597 + 1] = chr(($t598 >> 8) & 255); $__astroCompiler_M[$t597 + 2] = chr(($t598 >> 16) & 255); $__astroCompiler_M[$t597 + 3] = chr(($t598 >> 24) & 255);
$t599 = $l2 + 384; $t600 = 1084968; if ($t599 < 0 || $t599 + 4 > $__astroCompiler_N) __oob($t599);
$__astroCompiler_M[$t599] = chr($t600 & 255); $__astroCompiler_M[$t599 + 1] = chr(($t600 >> 8) & 255); $__astroCompiler_M[$t599 + 2] = chr(($t600 >> 16) & 255); $__astroCompiler_M[$t599 + 3] = chr(($t600 >> 24) & 255);
$t601 = $l2 + 380; $t602 = 10; if ($t601 < 0 || $t601 + 4 > $__astroCompiler_N) __oob($t601);
$__astroCompiler_M[$t601] = chr($t602 & 255); $__astroCompiler_M[$t601 + 1] = chr(($t602 >> 8) & 255); $__astroCompiler_M[$t601 + 2] = chr(($t602 >> 16) & 255); $__astroCompiler_M[$t601 + 3] = chr(($t602 >> 24) & 255);
$t603 = $l2 + 392; $t604 = ($l2 + 352) & 0xFFFFFFFF; if ($t603 < 0 || $t603 + 4 > $__astroCompiler_N) __oob($t603);
$__astroCompiler_M[$t603] = chr($t604 & 255); $__astroCompiler_M[$t603 + 1] = chr(($t604 >> 8) & 255); $__astroCompiler_M[$t603 + 2] = chr(($t604 >> 16) & 255); $__astroCompiler_M[$t603 + 3] = chr(($t604 >> 24) & 255);
$t605 = $l2 + 376; $t606 = ($l2 + 340) & 0xFFFFFFFF; if ($t605 < 0 || $t605 + 4 > $__astroCompiler_N) __oob($t605);
$__astroCompiler_M[$t605] = chr($t606 & 255); $__astroCompiler_M[$t605 + 1] = chr(($t606 >> 8) & 255); $__astroCompiler_M[$t605 + 2] = chr(($t606 >> 16) & 255); $__astroCompiler_M[$t605 + 3] = chr(($t606 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1050766, ($l2 + 376) & 0xFFFFFFFF);
$t607 = $l2 + 300; if ($t607 < 0 || $t607 + 4 > $__astroCompiler_N) __oob($t607);
$t608 = $l2 + 304; if ($t608 < 0 || $t608 + 4 > $__astroCompiler_N) __oob($t608);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t607)[1], unpack('V', $__astroCompiler_M, $t608)[1]);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
do {
$t609 = $l0 + 256; if ($t609 < 0 || $t609 + 1 > $__astroCompiler_N) __oob($t609);
$t610 = ((ord($__astroCompiler_M[$t609])) === 0);
if ($t610) { break 1; }
$t611 = $l2 + 452; $t612 = 10; if ($t611 < 0 || $t611 + 4 > $__astroCompiler_N) __oob($t611);
$__astroCompiler_M[$t611] = chr($t612 & 255); $__astroCompiler_M[$t611 + 1] = chr(($t612 >> 8) & 255); $__astroCompiler_M[$t611 + 2] = chr(($t612 >> 16) & 255); $__astroCompiler_M[$t611 + 3] = chr(($t612 >> 24) & 255);
$t613 = $l2 + 448; $t614 = 1085316; if ($t613 < 0 || $t613 + 4 > $__astroCompiler_N) __oob($t613);
$__astroCompiler_M[$t613] = chr($t614 & 255); $__astroCompiler_M[$t613 + 1] = chr(($t614 >> 8) & 255); $__astroCompiler_M[$t613 + 2] = chr(($t614 >> 16) & 255); $__astroCompiler_M[$t613 + 3] = chr(($t614 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1075928, ($l2 + 448) & 0xFFFFFFFF);
$t615 = $l2 + 384; if ($t615 < 0 || $t615 + 4 > $__astroCompiler_N) __oob($t615);
$l4 = unpack('V', $__astroCompiler_M, $t615)[1];
$t616 = $l2 + 304; $t617 = $l4; if ($t616 < 0 || $t616 + 4 > $__astroCompiler_N) __oob($t616);
$__astroCompiler_M[$t616] = chr($t617 & 255); $__astroCompiler_M[$t616 + 1] = chr(($t617 >> 8) & 255); $__astroCompiler_M[$t616 + 2] = chr(($t617 >> 16) & 255); $__astroCompiler_M[$t616 + 3] = chr(($t617 >> 24) & 255);
$t618 = $l2 + 376; if ($t618 < 0 || $t618 + 8 > $__astroCompiler_N) __oob($t618);
$t619 = $l2 + 296; $t620 = unpack('P', $__astroCompiler_M, $t618)[1]; if ($t619 < 0 || $t619 + 8 > $__astroCompiler_N) __oob($t619);
__st64($__astroCompiler_M, $t619, $t620);
$t621 = $l2 + 300; if ($t621 < 0 || $t621 + 4 > $__astroCompiler_N) __oob($t621);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t621)[1], $l4);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
$t622 = $l2 + 452; $t623 = 10; if ($t622 < 0 || $t622 + 4 > $__astroCompiler_N) __oob($t622);
$__astroCompiler_M[$t622] = chr($t623 & 255); $__astroCompiler_M[$t622 + 1] = chr(($t623 >> 8) & 255); $__astroCompiler_M[$t622 + 2] = chr(($t623 >> 16) & 255); $__astroCompiler_M[$t622 + 3] = chr(($t623 >> 24) & 255);
$t624 = $l2 + 448; $t625 = ($l2 + 340) & 0xFFFFFFFF; if ($t624 < 0 || $t624 + 4 > $__astroCompiler_N) __oob($t624);
$__astroCompiler_M[$t624] = chr($t625 & 255); $__astroCompiler_M[$t624 + 1] = chr(($t625 >> 8) & 255); $__astroCompiler_M[$t624 + 2] = chr(($t625 >> 16) & 255); $__astroCompiler_M[$t624 + 3] = chr(($t625 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1076209, ($l2 + 448) & 0xFFFFFFFF);
$t626 = $l2 + 384; if ($t626 < 0 || $t626 + 4 > $__astroCompiler_N) __oob($t626);
$l4 = unpack('V', $__astroCompiler_M, $t626)[1];
$t627 = $l2 + 304; $t628 = $l4; if ($t627 < 0 || $t627 + 4 > $__astroCompiler_N) __oob($t627);
$__astroCompiler_M[$t627] = chr($t628 & 255); $__astroCompiler_M[$t627 + 1] = chr(($t628 >> 8) & 255); $__astroCompiler_M[$t627 + 2] = chr(($t628 >> 16) & 255); $__astroCompiler_M[$t627 + 3] = chr(($t628 >> 24) & 255);
$t629 = $l2 + 376; if ($t629 < 0 || $t629 + 8 > $__astroCompiler_N) __oob($t629);
$t630 = $l2 + 296; $t631 = unpack('P', $__astroCompiler_M, $t629)[1]; if ($t630 < 0 || $t630 + 8 > $__astroCompiler_N) __oob($t630);
__st64($__astroCompiler_M, $t630, $t631);
$t632 = $l2 + 300; if ($t632 < 0 || $t632 + 4 > $__astroCompiler_N) __oob($t632);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t632)[1], $l4);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
} while (false);
C824::f824($l0, 1, 0);
$l4 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t633 = ($l4 === 0);
if ($t633) { break 2; }
$t634 = $l5; if ($t634 < 0 || $t634 + 4 > $__astroCompiler_N) __oob($t634);
C821::f821($l0, unpack('V', $__astroCompiler_M, $t634)[1]);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t635 = ($l1 === 0);
if ($t635) { break 1; }
C824::f824($l0, 1, 0);
} while (false);
do {
$t636 = $l0 + 304; if ($t636 < 0 || $t636 + 4 > $__astroCompiler_N) __oob($t636);
$l4 = unpack('V', $__astroCompiler_M, $t636)[1];
$t637 = ($l4 === 0);
if ($t637) { break 1; }
$t638 = $l0 + 300; if ($t638 < 0 || $t638 + 4 > $__astroCompiler_N) __oob($t638);
C7151::f7151(($l2 + 432) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t638)[1], $l4, 1084528, 1);
$t639 = $l2 + 388; $t640 = 8; if ($t639 < 0 || $t639 + 4 > $__astroCompiler_N) __oob($t639);
$__astroCompiler_M[$t639] = chr($t640 & 255); $__astroCompiler_M[$t639 + 1] = chr(($t640 >> 8) & 255); $__astroCompiler_M[$t639 + 2] = chr(($t640 >> 16) & 255); $__astroCompiler_M[$t639 + 3] = chr(($t640 >> 24) & 255);
$t641 = $l2 + 380; $t642 = 10; if ($t641 < 0 || $t641 + 4 > $__astroCompiler_N) __oob($t641);
$__astroCompiler_M[$t641] = chr($t642 & 255); $__astroCompiler_M[$t641 + 1] = chr(($t642 >> 8) & 255); $__astroCompiler_M[$t641 + 2] = chr(($t642 >> 16) & 255); $__astroCompiler_M[$t641 + 3] = chr(($t642 >> 24) & 255);
$t643 = $l2 + 376; $t644 = 1085168; if ($t643 < 0 || $t643 + 4 > $__astroCompiler_N) __oob($t643);
$__astroCompiler_M[$t643] = chr($t644 & 255); $__astroCompiler_M[$t643 + 1] = chr(($t644 >> 8) & 255); $__astroCompiler_M[$t643 + 2] = chr(($t644 >> 16) & 255); $__astroCompiler_M[$t643 + 3] = chr(($t644 >> 24) & 255);
$t645 = $l2 + 384; $t646 = ($l2 + 432) & 0xFFFFFFFF; if ($t645 < 0 || $t645 + 4 > $__astroCompiler_N) __oob($t645);
$__astroCompiler_M[$t645] = chr($t646 & 255); $__astroCompiler_M[$t645 + 1] = chr(($t646 >> 8) & 255); $__astroCompiler_M[$t645 + 2] = chr(($t646 >> 16) & 255); $__astroCompiler_M[$t645 + 3] = chr(($t646 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1075977, ($l2 + 376) & 0xFFFFFFFF);
$t647 = $l2 + 304; if ($t647 < 0 || $t647 + 4 > $__astroCompiler_N) __oob($t647);
$l4 = unpack('V', $__astroCompiler_M, $t647)[1];
$t648 = $l2 + 456; $t649 = $l4; if ($t648 < 0 || $t648 + 4 > $__astroCompiler_N) __oob($t648);
$__astroCompiler_M[$t648] = chr($t649 & 255); $__astroCompiler_M[$t648 + 1] = chr(($t649 >> 8) & 255); $__astroCompiler_M[$t648 + 2] = chr(($t649 >> 16) & 255); $__astroCompiler_M[$t648 + 3] = chr(($t649 >> 24) & 255);
$t650 = $l2 + 296; if ($t650 < 0 || $t650 + 8 > $__astroCompiler_N) __oob($t650);
$t651 = $l2 + 448; $t652 = unpack('P', $__astroCompiler_M, $t650)[1]; if ($t651 < 0 || $t651 + 8 > $__astroCompiler_N) __oob($t651);
__st64($__astroCompiler_M, $t651, $t652);
$t653 = $l2 + 452; if ($t653 < 0 || $t653 + 4 > $__astroCompiler_N) __oob($t653);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t653)[1], $l4);
C20::f20(($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 432) & 0xFFFFFFFF);
} while (false);
$l16 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l16, 1085324, 7);
C11382::f11382($l16, 1083767, 8);
C11382::f11382($l16, 1083775, 1);
do {
$t654 = $l0 + 391; if ($t654 < 0 || $t654 + 1 > $__astroCompiler_N) __oob($t654);
$t655 = ((ord($__astroCompiler_M[$t654])) === 0);
if ($t655) { break 1; }
$t656 = $l0 + 292; if ($t656 < 0 || $t656 + 4 > $__astroCompiler_N) __oob($t656);
$l20 = unpack('V', $__astroCompiler_M, $t656)[1];
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t657 = ($l4 === $l20);
if ($t657) { break 2; }
do {
$t658 = $l0 + 292; if ($t658 < 0 || $t658 + 4 > $__astroCompiler_N) __oob($t658);
$l5 = unpack('V', $__astroCompiler_M, $t658)[1];
$t659 = ($l4 >= $l5);
if ($t659) { break 1; }
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t660 = $l0 + 288; if ($t660 < 0 || $t660 + 4 > $__astroCompiler_N) __oob($t660);
C11742::f11742(($l2 + 432) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t660)[1]) + (__mul32($l4, 12))) & 0xFFFFFFFF);
$t661 = $l2 + 436; if ($t661 < 0 || $t661 + 4 > $__astroCompiler_N) __oob($t661);
$l13 = unpack('V', $__astroCompiler_M, $t661)[1];
$t662 = $l2 + 440; if ($t662 < 0 || $t662 + 4 > $__astroCompiler_N) __oob($t662);
$l5 = unpack('V', $__astroCompiler_M, $t662)[1];
$t663 = $l2 + 296; $t664 = 4294967295; if ($t663 < 0 || $t663 + 4 > $__astroCompiler_N) __oob($t663);
$__astroCompiler_M[$t663] = chr($t664 & 255); $__astroCompiler_M[$t663 + 1] = chr(($t664 >> 8) & 255); $__astroCompiler_M[$t663 + 2] = chr(($t664 >> 16) & 255); $__astroCompiler_M[$t663 + 3] = chr(($t664 >> 24) & 255);
$l17 = ($l5 + 1) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l11;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t665 = ((($l4 + 8) & 0xFFFFFFFF) <= $l5);
if ($t665) { break 1; }
$t666 = $l2 + 296; if ($t666 < 0 || $t666 + 4 > $__astroCompiler_N) __oob($t666);
$t667 = ((unpack('V', $__astroCompiler_M, $t666)[1]) === 4294967295);
if ($t667) { break 2; }
$t668 = $l2 + 304; if ($t668 < 0 || $t668 + 4 > $__astroCompiler_N) __oob($t668);
$t669 = $l2 + 384; $t670 = unpack('V', $__astroCompiler_M, $t668)[1]; if ($t669 < 0 || $t669 + 4 > $__astroCompiler_N) __oob($t669);
$__astroCompiler_M[$t669] = chr($t670 & 255); $__astroCompiler_M[$t669 + 1] = chr(($t670 >> 8) & 255); $__astroCompiler_M[$t669 + 2] = chr(($t670 >> 16) & 255); $__astroCompiler_M[$t669 + 3] = chr(($t670 >> 24) & 255);
$t671 = $l2 + 296; if ($t671 < 0 || $t671 + 8 > $__astroCompiler_N) __oob($t671);
$t672 = $l2 + 376; $t673 = unpack('P', $__astroCompiler_M, $t671)[1]; if ($t672 < 0 || $t672 + 8 > $__astroCompiler_N) __oob($t672);
__st64($__astroCompiler_M, $t672, $t673);
C665::f665(($l2 + 104) & 0xFFFFFFFF, $l11, $l13, $l5, 1093520);
$t674 = $l2 + 104; if ($t674 < 0 || $t674 + 4 > $__astroCompiler_N) __oob($t674);
$t675 = $l2 + 108; if ($t675 < 0 || $t675 + 4 > $__astroCompiler_N) __oob($t675);
C117::f117(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t674)[1], unpack('V', $__astroCompiler_M, $t675)[1]);
$t676 = $l2 + 384; if ($t676 < 0 || $t676 + 4 > $__astroCompiler_N) __oob($t676);
$t677 = $l2 + 456; $t678 = unpack('V', $__astroCompiler_M, $t676)[1]; if ($t677 < 0 || $t677 + 4 > $__astroCompiler_N) __oob($t677);
$__astroCompiler_M[$t677] = chr($t678 & 255); $__astroCompiler_M[$t677 + 1] = chr(($t678 >> 8) & 255); $__astroCompiler_M[$t677 + 2] = chr(($t678 >> 16) & 255); $__astroCompiler_M[$t677 + 3] = chr(($t678 >> 24) & 255);
$t679 = $l2 + 376; if ($t679 < 0 || $t679 + 8 > $__astroCompiler_N) __oob($t679);
$t680 = $l2 + 448; $t681 = unpack('P', $__astroCompiler_M, $t679)[1]; if ($t680 < 0 || $t680 + 8 > $__astroCompiler_N) __oob($t680);
__st64($__astroCompiler_M, $t680, $t681);
break 3;
} while (false);
$t682 = ($l4 > 4294967288);
if ($t682) { break 3; }
$l1 = ($l4 + 7) & 0xFFFFFFFF;
$t683 = ($l1 > $l5);
if ($t683) { break 3; }
$l18 = ($l13 + $l4) & 0xFFFFFFFF;
$t684 = C761::f761($l18, 7, 1093552, 7);
$t685 = ($t684 === 0);
if ($t685) { break 5; }
do {
do {
$t686 = ($l1 >= $l5);
if ($t686) { break 1; }
$t687 = (($l18 + 7) & 0xFFFFFFFF); if ($t687 < 0 || $t687 + 1 > $__astroCompiler_N) __oob($t687);
$l18 = ord($__astroCompiler_M[$t687]);
$l10 = ($l18 + 4294967287) & 0xFFFFFFFF;
$t688 = ($l10 <= 23);
if ($t688) { break 2; }
break 6;
} while (false);
C11779::f11779(($l4 + 7) & 0xFFFFFFFF, $l5, 1093560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t689 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t689) { break 4; }
break 7;
} while (false);
$t690 = $l2 + 456; $t691 = $l5; if ($t690 < 0 || $t690 + 4 > $__astroCompiler_N) __oob($t690);
$__astroCompiler_M[$t690] = chr($t691 & 255); $__astroCompiler_M[$t690 + 1] = chr(($t691 >> 8) & 255); $__astroCompiler_M[$t690 + 2] = chr(($t691 >> 16) & 255); $__astroCompiler_M[$t690 + 3] = chr(($t691 >> 24) & 255);
$t692 = $l2 + 452; $t693 = $l13; if ($t692 < 0 || $t692 + 4 > $__astroCompiler_N) __oob($t692);
$__astroCompiler_M[$t692] = chr($t693 & 255); $__astroCompiler_M[$t692 + 1] = chr(($t693 >> 8) & 255); $__astroCompiler_M[$t692 + 2] = chr(($t693 >> 16) & 255); $__astroCompiler_M[$t692 + 3] = chr(($t693 >> 24) & 255);
$t694 = $l2 + 448; $t695 = 4294967295; if ($t694 < 0 || $t694 + 4 > $__astroCompiler_N) __oob($t694);
$__astroCompiler_M[$t694] = chr($t695 & 255); $__astroCompiler_M[$t694 + 1] = chr(($t695 >> 8) & 255); $__astroCompiler_M[$t694 + 2] = chr(($t695 >> 16) & 255); $__astroCompiler_M[$t694 + 3] = chr(($t695 >> 24) & 255);
} while (false);
C11382::f11382($l16, 1085528, 7);
C3367::f3367(($l2 + 96) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t696 = $l2 + 96; if ($t696 < 0 || $t696 + 4 > $__astroCompiler_N) __oob($t696);
$t697 = $l2 + 100; if ($t697 < 0 || $t697 + 4 > $__astroCompiler_N) __oob($t697);
C640::f640(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t696)[1], unpack('V', $__astroCompiler_M, $t697)[1]);
C3367::f3367(($l2 + 88) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t698 = $l2 + 88; if ($t698 < 0 || $t698 + 4 > $__astroCompiler_N) __oob($t698);
$t699 = $l2 + 92; if ($t699 < 0 || $t699 + 4 > $__astroCompiler_N) __oob($t699);
C11382::f11382($l16, unpack('V', $__astroCompiler_M, $t698)[1], unpack('V', $__astroCompiler_M, $t699)[1]);
C140::f140(($l2 + 376) & 0xFFFFFFFF);
C11382::f11382($l16, 1085535, 8);
C140::f140(($l2 + 448) & 0xFFFFFFFF);
C20::f20(($l2 + 432) & 0xFFFFFFFF);
$l4 = $l3;
continue 8;
} while (false);
C11770::f11770($l4, ($l4 + 7) & 0xFFFFFFFF, $l5, 1093536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t700 = ($l18 === 47);
if ($t700) { break 3; }
$t701 = ($l18 === 62);
if ($t701) { break 3; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t702 = $l2 + 296; if ($t702 < 0 || $t702 + 4 > $__astroCompiler_N) __oob($t702);
$t703 = ((unpack('V', $__astroCompiler_M, $t702)[1]) !== 4294967295);
if ($t703) { break 1; }
C767::f767(($l2 + 376) & 0xFFFFFFFF, $l17);
$t704 = $l2 + 384; if ($t704 < 0 || $t704 + 4 > $__astroCompiler_N) __oob($t704);
$t705 = $l2 + 304; $t706 = unpack('V', $__astroCompiler_M, $t704)[1]; if ($t705 < 0 || $t705 + 4 > $__astroCompiler_N) __oob($t705);
$__astroCompiler_M[$t705] = chr($t706 & 255); $__astroCompiler_M[$t705 + 1] = chr(($t706 >> 8) & 255); $__astroCompiler_M[$t705 + 2] = chr(($t706 >> 16) & 255); $__astroCompiler_M[$t705 + 3] = chr(($t706 >> 24) & 255);
$t707 = $l2 + 376; if ($t707 < 0 || $t707 + 8 > $__astroCompiler_N) __oob($t707);
$t708 = $l2 + 296; $t709 = unpack('P', $__astroCompiler_M, $t707)[1]; if ($t708 < 0 || $t708 + 8 > $__astroCompiler_N) __oob($t708);
__st64($__astroCompiler_M, $t708, $t709);
} while (false);
C691::f691(($l2 + 112) & 0xFFFFFFFF, $l13, $l5, $l11, $l4, 1093576);
$t710 = $l2 + 112; if ($t710 < 0 || $t710 + 4 > $__astroCompiler_N) __oob($t710);
$t711 = $l2 + 116; if ($t711 < 0 || $t711 + 4 > $__astroCompiler_N) __oob($t711);
C117::f117(($l2 + 296) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t710)[1], unpack('V', $__astroCompiler_M, $t711)[1]);
C117::f117(($l2 + 296) & 0xFFFFFFFF, 1093592, 8);
$l11 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
C11779::f11779($l4, $l5, 1085512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t712 = $l0 + 445; if ($t712 < 0 || $t712 + 1 > $__astroCompiler_N) __oob($t712);
$t713 = ord($__astroCompiler_M[$t712]);
if ($t713) { break 1; }
$t714 = $l0 + 446; if ($t714 < 0 || $t714 + 1 > $__astroCompiler_N) __oob($t714);
$t715 = (ord($__astroCompiler_M[$t714])) & 1;
if ($t715) { break 1; }
$l13 = ($l19 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l18 = $l19;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l18;
$t716 = ($l4 === $l13);
if ($t716) { break 3; }
$l18 = ($l4 + 8) & 0xFFFFFFFF;
do {
do {
$t717 = $l4; if ($t717 < 0 || $t717 + 1 > $__astroCompiler_N) __oob($t717);
$t718 = ord($__astroCompiler_M[$t717]);
if ($t718 === 0) { break 1; } elseif ($t718 === 1) { break 2; } elseif ($t718 === 2) { break 5; } elseif ($t718 === 3) { break 5; } else { continue 3; }
} while (false);
$t719 = $l4 + 4; if ($t719 < 0 || $t719 + 4 > $__astroCompiler_N) __oob($t719);
$l4 = unpack('V', $__astroCompiler_M, $t719)[1];
$t720 = $l4 + 8; if ($t720 < 0 || $t720 + 4 > $__astroCompiler_N) __oob($t720);
$t721 = $l4 + 12; if ($t721 < 0 || $t721 + 4 > $__astroCompiler_N) __oob($t721);
C7170::f7170(($l2 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t720)[1], unpack('V', $__astroCompiler_M, $t721)[1]);
$t722 = $l2 + 52; if ($t722 < 0 || $t722 + 4 > $__astroCompiler_N) __oob($t722);
$t723 = ((unpack('V', $__astroCompiler_M, $t722)[1]) === 0);
if ($t723) { continue 2; }
break 4;
} while (false);
$t724 = $l4 + 4; if ($t724 < 0 || $t724 + 4 > $__astroCompiler_N) __oob($t724);
$l4 = unpack('V', $__astroCompiler_M, $t724)[1];
$t725 = $l4 + 8; if ($t725 < 0 || $t725 + 4 > $__astroCompiler_N) __oob($t725);
C630::f630(($l2 + 376) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t725)[1]) + 8) & 0xFFFFFFFF);
$t726 = C631::f631(($l2 + 376) & 0xFFFFFFFF, 1083264);
$t727 = $t726;
if ($t727) { break 2; }
$t728 = C631::f631(($l2 + 376) & 0xFFFFFFFF, 1085548);
$t729 = $t728;
if ($t729) { break 2; }
do {
$t730 = C631::f631(($l2 + 376) & 0xFFFFFFFF, 1084724);
$t731 = ($t730 === 0);
if ($t731) { break 1; }
C5931::f5931(($l2 + 80) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
$t732 = $l2 + 84; if ($t732 < 0 || $t732 + 4 > $__astroCompiler_N) __oob($t732);
$l4 = ((unpack('V', $__astroCompiler_M, $t732)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t733 = $l2 + 80; if ($t733 < 0 || $t733 + 4 > $__astroCompiler_N) __oob($t733);
$l5 = unpack('V', $__astroCompiler_M, $t733)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t734 = ($l4 === 0);
if ($t734) { break 2; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t735 = $l5; if ($t735 < 0 || $t735 + 1 > $__astroCompiler_N) __oob($t735);
$l1 = ord($__astroCompiler_M[$t735]);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t736 = ($l1 !== 5);
if ($t736) { continue 1; }
break;
}
C140::f140(($l2 + 376) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C3367::f3367(($l2 + 72) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t737 = $l2 + 72; if ($t737 < 0 || $t737 + 4 > $__astroCompiler_N) __oob($t737);
$t738 = $l2 + 76; if ($t738 < 0 || $t738 + 4 > $__astroCompiler_N) __oob($t738);
$t739 = C838::f838(unpack('V', $__astroCompiler_M, $t737)[1], unpack('V', $__astroCompiler_M, $t738)[1]);
$t740 = $t739;
if ($t740) { break 1; }
C3367::f3367(($l2 + 64) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t741 = $l2 + 64; if ($t741 < 0 || $t741 + 4 > $__astroCompiler_N) __oob($t741);
$t742 = $l2 + 68; if ($t742 < 0 || $t742 + 4 > $__astroCompiler_N) __oob($t742);
$t743 = C839::f839(unpack('V', $__astroCompiler_M, $t741)[1], unpack('V', $__astroCompiler_M, $t742)[1]);
$t744 = $t743;
if ($t744) { break 1; }
C3367::f3367(($l2 + 56) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t745 = $l2 + 56; if ($t745 < 0 || $t745 + 4 > $__astroCompiler_N) __oob($t745);
$t746 = $l2 + 60; if ($t746 < 0 || $t746 + 4 > $__astroCompiler_N) __oob($t746);
$t747 = C840::f840(unpack('V', $__astroCompiler_M, $t745)[1], unpack('V', $__astroCompiler_M, $t746)[1]);
$l4 = $t747;
C140::f140(($l2 + 376) & 0xFFFFFFFF);
$t748 = $l4;
if ($t748) { break 2; }
$t749 = $l2 + 412; $t750 = 2; if ($t749 < 0 || $t749 + 4 > $__astroCompiler_N) __oob($t749);
$__astroCompiler_M[$t749] = chr($t750 & 255); $__astroCompiler_M[$t749 + 1] = chr(($t750 >> 8) & 255); $__astroCompiler_M[$t749 + 2] = chr(($t750 >> 16) & 255); $__astroCompiler_M[$t749 + 3] = chr(($t750 >> 24) & 255);
$t751 = $l2 + 408; $t752 = 1084788; if ($t751 < 0 || $t751 + 4 > $__astroCompiler_N) __oob($t751);
$__astroCompiler_M[$t751] = chr($t752 & 255); $__astroCompiler_M[$t751 + 1] = chr(($t752 >> 8) & 255); $__astroCompiler_M[$t751 + 2] = chr(($t752 >> 16) & 255); $__astroCompiler_M[$t751 + 3] = chr(($t752 >> 24) & 255);
$t753 = $l2 + 404; $t754 = 8; if ($t753 < 0 || $t753 + 4 > $__astroCompiler_N) __oob($t753);
$__astroCompiler_M[$t753] = chr($t754 & 255); $__astroCompiler_M[$t753 + 1] = chr(($t754 >> 8) & 255); $__astroCompiler_M[$t753 + 2] = chr(($t754 >> 16) & 255); $__astroCompiler_M[$t753 + 3] = chr(($t754 >> 24) & 255);
$t755 = $l2 + 400; $t756 = 1083854; if ($t755 < 0 || $t755 + 4 > $__astroCompiler_N) __oob($t755);
$__astroCompiler_M[$t755] = chr($t756 & 255); $__astroCompiler_M[$t755 + 1] = chr(($t756 >> 8) & 255); $__astroCompiler_M[$t755 + 2] = chr(($t756 >> 16) & 255); $__astroCompiler_M[$t755 + 3] = chr(($t756 >> 24) & 255);
$t757 = $l2 + 396; $t758 = 1; if ($t757 < 0 || $t757 + 4 > $__astroCompiler_N) __oob($t757);
$__astroCompiler_M[$t757] = chr($t758 & 255); $__astroCompiler_M[$t757 + 1] = chr(($t758 >> 8) & 255); $__astroCompiler_M[$t757 + 2] = chr(($t758 >> 16) & 255); $__astroCompiler_M[$t757 + 3] = chr(($t758 >> 24) & 255);
$t759 = $l2 + 392; $t760 = 1083705; if ($t759 < 0 || $t759 + 4 > $__astroCompiler_N) __oob($t759);
$__astroCompiler_M[$t759] = chr($t760 & 255); $__astroCompiler_M[$t759 + 1] = chr(($t760 >> 8) & 255); $__astroCompiler_M[$t759 + 2] = chr(($t760 >> 16) & 255); $__astroCompiler_M[$t759 + 3] = chr(($t760 >> 24) & 255);
$t761 = $l2 + 388; $t762 = 17; if ($t761 < 0 || $t761 + 4 > $__astroCompiler_N) __oob($t761);
$__astroCompiler_M[$t761] = chr($t762 & 255); $__astroCompiler_M[$t761 + 1] = chr(($t762 >> 8) & 255); $__astroCompiler_M[$t761 + 2] = chr(($t762 >> 16) & 255); $__astroCompiler_M[$t761 + 3] = chr(($t762 >> 24) & 255);
$t763 = $l2 + 384; $t764 = 1085004; if ($t763 < 0 || $t763 + 4 > $__astroCompiler_N) __oob($t763);
$__astroCompiler_M[$t763] = chr($t764 & 255); $__astroCompiler_M[$t763 + 1] = chr(($t764 >> 8) & 255); $__astroCompiler_M[$t763 + 2] = chr(($t764 >> 16) & 255); $__astroCompiler_M[$t763 + 3] = chr(($t764 >> 24) & 255);
$t765 = $l2 + 380; $t766 = 2; if ($t765 < 0 || $t765 + 4 > $__astroCompiler_N) __oob($t765);
$__astroCompiler_M[$t765] = chr($t766 & 255); $__astroCompiler_M[$t765 + 1] = chr(($t766 >> 8) & 255); $__astroCompiler_M[$t765 + 2] = chr(($t766 >> 16) & 255); $__astroCompiler_M[$t765 + 3] = chr(($t766 >> 24) & 255);
$t767 = $l2 + 376; $t768 = 1083852; if ($t767 < 0 || $t767 + 4 > $__astroCompiler_N) __oob($t767);
$__astroCompiler_M[$t767] = chr($t768 & 255); $__astroCompiler_M[$t767 + 1] = chr(($t768 >> 8) & 255); $__astroCompiler_M[$t767 + 2] = chr(($t768 >> 16) & 255); $__astroCompiler_M[$t767 + 3] = chr(($t768 >> 24) & 255);
C106::f106($l0, ($l2 + 376) & 0xFFFFFFFF);
$t769 = $l0 + 445; $t770 = 1; if ($t769 < 0 || $t769 + 1 > $__astroCompiler_N) __oob($t769);
$__astroCompiler_M[$t769] = chr($t770 & 255);
break 2;
} while (false);
C140::f140(($l2 + 376) & 0xFFFFFFFF);
} while (false);
$l1 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l4 = 0;
$l18 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t771 = ($l1 === $l4);
if ($t771) { break 2; }
do {
do {
$l13 = ($l19 + $l4) & 0xFFFFFFFF;
$t772 = $l13; if ($t772 < 0 || $t772 + 1 > $__astroCompiler_N) __oob($t772);
$l5 = ord($__astroCompiler_M[$t772]);
$t773 = ($l5 === 6);
if ($t773) { break 1; }
$t774 = $l5;
if ($t774) { break 2; }
$t775 = (($l13 + 4) & 0xFFFFFFFF); if ($t775 < 0 || $t775 + 4 > $__astroCompiler_N) __oob($t775);
$l5 = unpack('V', $__astroCompiler_M, $t775)[1];
$t776 = $l5 + 8; if ($t776 < 0 || $t776 + 4 > $__astroCompiler_N) __oob($t776);
$t777 = $l5 + 12; if ($t777 < 0 || $t777 + 4 > $__astroCompiler_N) __oob($t777);
C7170::f7170(($l2 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t776)[1], unpack('V', $__astroCompiler_M, $t777)[1]);
$t778 = $l2 + 44; if ($t778 < 0 || $t778 + 4 > $__astroCompiler_N) __oob($t778);
$t779 = unpack('V', $__astroCompiler_M, $t778)[1];
if ($t779) { break 2; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l5 = $l4;
$l1 = $l19;
$l3 = ($l9 - $l18) & 0xFFFFFFFF;
$l18 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t780 = ($l10 === $l5);
if ($t780) { break 1; }
do {
do {
do {
$l11 = ($l1 + $l10) & 0xFFFFFFFF;
$l17 = ($l11 + 4294967288) & 0xFFFFFFFF;
$t781 = $l17; if ($t781 < 0 || $t781 + 1 > $__astroCompiler_N) __oob($t781);
$t782 = ord($__astroCompiler_M[$t781]);
if ($t782 === 0) { break 1; } elseif ($t782 === 1) { break 2; } elseif ($t782 === 2) { break 2; } elseif ($t782 === 3) { break 2; } elseif ($t782 === 4) { break 2; } elseif ($t782 === 5) { break 7; } elseif ($t782 === 6) { break 7; } else { break 2; }
} while (false);
$t783 = (($l11 + 4294967292) & 0xFFFFFFFF); if ($t783 < 0 || $t783 + 4 > $__astroCompiler_N) __oob($t783);
$l11 = unpack('V', $__astroCompiler_M, $t783)[1];
$t784 = $l11 + 8; if ($t784 < 0 || $t784 + 4 > $__astroCompiler_N) __oob($t784);
$t785 = $l11 + 12; if ($t785 < 0 || $t785 + 4 > $__astroCompiler_N) __oob($t785);
C7170::f7170(($l2 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t784)[1], unpack('V', $__astroCompiler_M, $t785)[1]);
$t786 = $l2 + 36; if ($t786 < 0 || $t786 + 4 > $__astroCompiler_N) __oob($t786);
$t787 = unpack('V', $__astroCompiler_M, $t786)[1];
if ($t787) { break 2; }
break 6;
} while (false);
$t788 = C641::f641($l0, $l17);
$t789 = $t788;
if ($t789) { break 5; }
} while (false);
$t790 = ($l18 > $l3);
if ($t790) { break 2; }
$l3 = $l18;
} while (false);
$t791 = ($l3 === 0);
if ($t791) { break 5; }
$l4 = ((($l19 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t792 = (($l4 + 4294967288) & 0xFFFFFFFF); if ($t792 < 0 || $t792 + 1 > $__astroCompiler_N) __oob($t792);
$t793 = ord($__astroCompiler_M[$t792]);
if ($t793) { break 2; }
C785::f785($l0, $l13, ($l3 + 4294967295) & 0xFFFFFFFF);
$t794 = (($l4 + 4294967292) & 0xFFFFFFFF); if ($t794 < 0 || $t794 + 4 > $__astroCompiler_N) __oob($t794);
$l4 = unpack('V', $__astroCompiler_M, $t794)[1];
$t795 = $l4 + 8; if ($t795 < 0 || $t795 + 4 > $__astroCompiler_N) __oob($t795);
$t796 = $l4 + 12; if ($t796 < 0 || $t796 + 4 > $__astroCompiler_N) __oob($t796);
C7174::f7174(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t795)[1], unpack('V', $__astroCompiler_M, $t796)[1]);
$t797 = $l2 + 28; if ($t797 < 0 || $t797 + 4 > $__astroCompiler_N) __oob($t797);
$l5 = unpack('V', $__astroCompiler_M, $t797)[1];
$t798 = ($l5 === 0);
if ($t798) { break 5; }
$t799 = $l2 + 24; if ($t799 < 0 || $t799 + 4 > $__astroCompiler_N) __oob($t799);
$l1 = unpack('V', $__astroCompiler_M, $t799)[1];
$t800 = $l4; if ($t800 < 0 || $t800 + 4 > $__astroCompiler_N) __oob($t800);
$t801 = $l4 + 4; if ($t801 < 0 || $t801 + 4 > $__astroCompiler_N) __oob($t801);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t800)[1], unpack('V', $__astroCompiler_M, $t801)[1]);
C640::f640(($l2 + 376) & 0xFFFFFFFF, $l1, $l5);
C3367::f3367(($l2 + 16) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t802 = $l2 + 16; if ($t802 < 0 || $t802 + 4 > $__astroCompiler_N) __oob($t802);
$t803 = $l2 + 20; if ($t803 < 0 || $t803 + 4 > $__astroCompiler_N) __oob($t803);
C11382::f11382($l16, unpack('V', $__astroCompiler_M, $t802)[1], unpack('V', $__astroCompiler_M, $t803)[1]);
C140::f140(($l2 + 376) & 0xFFFFFFFF);
break 5;
} while (false);
C11770::f11770(0, $l18, $l3, 1085348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C785::f785($l0, $l13, $l3);
break 3;
} while (false);
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t804 = $l0 + 391; if ($t804 < 0 || $t804 + 1 > $__astroCompiler_N) __oob($t804);
$t805 = ((ord($__astroCompiler_M[$t804])) === 0);
if ($t805) { break 1; }
C638::f638(($l2 + 8) & 0xFFFFFFFF, $l6);
$t806 = $l2 + 8; if ($t806 < 0 || $t806 + 4 > $__astroCompiler_N) __oob($t806);
$l4 = unpack('V', $__astroCompiler_M, $t806)[1];
$t807 = $l2 + 12; if ($t807 < 0 || $t807 + 4 > $__astroCompiler_N) __oob($t807);
C808::f808(($l2 + 376) & 0xFFFFFFFF, ($l4) ? $l4 : 1083283, ($l4) ? (unpack('V', $__astroCompiler_M, $t807)[1]) : 22);
C7194::f7194(($l2 + 296) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t808 = $l0 + 424; if ($t808 < 0 || $t808 + 4 > $__astroCompiler_N) __oob($t808);
$l5 = unpack('V', $__astroCompiler_M, $t808)[1];
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t809 = ($l5 === $l4);
if ($t809) { break 2; }
$t810 = $l2 + 448; $t811 = $l4; if ($t810 < 0 || $t810 + 4 > $__astroCompiler_N) __oob($t810);
$__astroCompiler_M[$t810] = chr($t811 & 255); $__astroCompiler_M[$t810 + 1] = chr(($t811 >> 8) & 255); $__astroCompiler_M[$t810 + 2] = chr(($t811 >> 16) & 255); $__astroCompiler_M[$t810 + 3] = chr(($t811 >> 24) & 255);
$t812 = $l2 + 412; $t813 = 2; if ($t812 < 0 || $t812 + 4 > $__astroCompiler_N) __oob($t812);
$__astroCompiler_M[$t812] = chr($t813 & 255); $__astroCompiler_M[$t812 + 1] = chr(($t813 >> 8) & 255); $__astroCompiler_M[$t812 + 2] = chr(($t813 >> 16) & 255); $__astroCompiler_M[$t812 + 3] = chr(($t813 >> 24) & 255);
$t814 = $l2 + 408; $t815 = 1084818; if ($t814 < 0 || $t814 + 4 > $__astroCompiler_N) __oob($t814);
$__astroCompiler_M[$t814] = chr($t815 & 255); $__astroCompiler_M[$t814 + 1] = chr(($t815 >> 8) & 255); $__astroCompiler_M[$t814 + 2] = chr(($t815 >> 16) & 255); $__astroCompiler_M[$t814 + 3] = chr(($t815 >> 24) & 255);
$t816 = $l2 + 404; $t817 = 8; if ($t816 < 0 || $t816 + 4 > $__astroCompiler_N) __oob($t816);
$__astroCompiler_M[$t816] = chr($t817 & 255); $__astroCompiler_M[$t816 + 1] = chr(($t817 >> 8) & 255); $__astroCompiler_M[$t816 + 2] = chr(($t817 >> 16) & 255); $__astroCompiler_M[$t816 + 3] = chr(($t817 >> 24) & 255);
$t818 = $l2 + 400; $t819 = 1083854; if ($t818 < 0 || $t818 + 4 > $__astroCompiler_N) __oob($t818);
$__astroCompiler_M[$t818] = chr($t819 & 255); $__astroCompiler_M[$t818 + 1] = chr(($t819 >> 8) & 255); $__astroCompiler_M[$t818 + 2] = chr(($t819 >> 16) & 255); $__astroCompiler_M[$t818 + 3] = chr(($t819 >> 24) & 255);
$t820 = $l2 + 392; $t821 = 1083705; if ($t820 < 0 || $t820 + 4 > $__astroCompiler_N) __oob($t820);
$__astroCompiler_M[$t820] = chr($t821 & 255); $__astroCompiler_M[$t820 + 1] = chr(($t821 >> 8) & 255); $__astroCompiler_M[$t820 + 2] = chr(($t821 >> 16) & 255); $__astroCompiler_M[$t820 + 3] = chr(($t821 >> 24) & 255);
$t822 = $l2 + 388; $t823 = 14; if ($t822 < 0 || $t822 + 4 > $__astroCompiler_N) __oob($t822);
$__astroCompiler_M[$t822] = chr($t823 & 255); $__astroCompiler_M[$t822 + 1] = chr(($t823 >> 8) & 255); $__astroCompiler_M[$t822 + 2] = chr(($t823 >> 16) & 255); $__astroCompiler_M[$t822 + 3] = chr(($t823 >> 24) & 255);
$t824 = $l2 + 384; $t825 = 1084804; if ($t824 < 0 || $t824 + 4 > $__astroCompiler_N) __oob($t824);
$__astroCompiler_M[$t824] = chr($t825 & 255); $__astroCompiler_M[$t824 + 1] = chr(($t825 >> 8) & 255); $__astroCompiler_M[$t824 + 2] = chr(($t825 >> 16) & 255); $__astroCompiler_M[$t824 + 3] = chr(($t825 >> 24) & 255);
$t826 = $l2 + 380; $t827 = 2; if ($t826 < 0 || $t826 + 4 > $__astroCompiler_N) __oob($t826);
$__astroCompiler_M[$t826] = chr($t827 & 255); $__astroCompiler_M[$t826 + 1] = chr(($t827 >> 8) & 255); $__astroCompiler_M[$t826 + 2] = chr(($t827 >> 16) & 255); $__astroCompiler_M[$t826 + 3] = chr(($t827 >> 24) & 255);
$t828 = $l2 + 376; $t829 = 1083852; if ($t828 < 0 || $t828 + 4 > $__astroCompiler_N) __oob($t828);
$__astroCompiler_M[$t828] = chr($t829 & 255); $__astroCompiler_M[$t828 + 1] = chr(($t829 >> 8) & 255); $__astroCompiler_M[$t828 + 2] = chr(($t829 >> 16) & 255); $__astroCompiler_M[$t828 + 3] = chr(($t829 >> 24) & 255);
$t830 = $l2 + 396; $t831 = 1; if ($t830 < 0 || $t830 + 4 > $__astroCompiler_N) __oob($t830);
$__astroCompiler_M[$t830] = chr($t831 & 255); $__astroCompiler_M[$t830 + 1] = chr(($t831 >> 8) & 255); $__astroCompiler_M[$t830 + 2] = chr(($t831 >> 16) & 255); $__astroCompiler_M[$t830 + 3] = chr(($t831 >> 24) & 255);
C106::f106($l0, ($l2 + 376) & 0xFFFFFFFF);
$t832 = $l2 + 300; if ($t832 < 0 || $t832 + 4 > $__astroCompiler_N) __oob($t832);
$t833 = $l2 + 304; if ($t833 < 0 || $t833 + 4 > $__astroCompiler_N) __oob($t833);
C11382::f11382($l16, unpack('V', $__astroCompiler_M, $t832)[1], unpack('V', $__astroCompiler_M, $t833)[1]);
C11382::f11382($l16, 1084820, 25);
C841::f841(($l2 + 376) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t834 = $l2 + 380; if ($t834 < 0 || $t834 + 4 > $__astroCompiler_N) __oob($t834);
$t835 = $l2 + 384; if ($t835 < 0 || $t835 + 4 > $__astroCompiler_N) __oob($t835);
C11382::f11382($l16, unpack('V', $__astroCompiler_M, $t834)[1], unpack('V', $__astroCompiler_M, $t835)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
C11382::f11382($l16, 1084845, 11);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
} while (false);
C824::f824($l0, 1085331, 2);
do {
do {
$t836 = $l0 + 308; if ($t836 < 0 || $t836 + 4 > $__astroCompiler_N) __oob($t836);
$t837 = ((unpack('V', $__astroCompiler_M, $t836)[1]) === 4294967295);
if ($t837) { break 1; }
$t838 = $l0 + 312; if ($t838 < 0 || $t838 + 4 > $__astroCompiler_N) __oob($t838);
$t839 = $l0 + 316; if ($t839 < 0 || $t839 + 4 > $__astroCompiler_N) __oob($t839);
C639::f639(($l2 + 376) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t838)[1], unpack('V', $__astroCompiler_M, $t839)[1]);
$t840 = $l2 + 300; $t841 = 9; if ($t840 < 0 || $t840 + 4 > $__astroCompiler_N) __oob($t840);
$__astroCompiler_M[$t840] = chr($t841 & 255); $__astroCompiler_M[$t840 + 1] = chr(($t841 >> 8) & 255); $__astroCompiler_M[$t840 + 2] = chr(($t841 >> 16) & 255); $__astroCompiler_M[$t840 + 3] = chr(($t841 >> 24) & 255);
$t842 = $l2 + 296; $t843 = ($l2 + 376) & 0xFFFFFFFF; if ($t842 < 0 || $t842 + 4 > $__astroCompiler_N) __oob($t842);
$__astroCompiler_M[$t842] = chr($t843 & 255); $__astroCompiler_M[$t842 + 1] = chr(($t843 >> 8) & 255); $__astroCompiler_M[$t842 + 2] = chr(($t843 >> 16) & 255); $__astroCompiler_M[$t842 + 3] = chr(($t843 >> 24) & 255);
C635::f635(($l2 + 448) & 0xFFFFFFFF, 1078598, ($l2 + 296) & 0xFFFFFFFF);
C140::f140(($l2 + 376) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636(($l2 + 448) & 0xFFFFFFFF, 1085333, 9);
} while (false);
do {
do {
$t844 = $l0 + 257; if ($t844 < 0 || $t844 + 1 > $__astroCompiler_N) __oob($t844);
$t845 = ((ord($__astroCompiler_M[$t844])) === 0);
if ($t845) { break 1; }
$l4 = 6;
$l5 = 1085342;
break 2;
} while (false);
$t846 = $l0 + 196; if ($t846 < 0 || $t846 + 4 > $__astroCompiler_N) __oob($t846);
$l5 = unpack('V', $__astroCompiler_M, $t846)[1];
$l4 = ($l5) ? 6 : 9;
$l5 = ($l5) ? 1085342 : 1085333;
} while (false);
$t847 = $l2 + 436; $t848 = $l4; if ($t847 < 0 || $t847 + 4 > $__astroCompiler_N) __oob($t847);
$__astroCompiler_M[$t847] = chr($t848 & 255); $__astroCompiler_M[$t847 + 1] = chr(($t848 >> 8) & 255); $__astroCompiler_M[$t847 + 2] = chr(($t848 >> 16) & 255); $__astroCompiler_M[$t847 + 3] = chr(($t848 >> 24) & 255);
$t849 = $l2 + 432; $t850 = $l5; if ($t849 < 0 || $t849 + 4 > $__astroCompiler_N) __oob($t849);
$__astroCompiler_M[$t849] = chr($t850 & 255); $__astroCompiler_M[$t849 + 1] = chr(($t850 >> 8) & 255); $__astroCompiler_M[$t849 + 2] = chr(($t850 >> 16) & 255); $__astroCompiler_M[$t849 + 3] = chr(($t850 >> 24) & 255);
$t851 = $l2 + 388; $t852 = 10; if ($t851 < 0 || $t851 + 4 > $__astroCompiler_N) __oob($t851);
$__astroCompiler_M[$t851] = chr($t852 & 255); $__astroCompiler_M[$t851 + 1] = chr(($t852 >> 8) & 255); $__astroCompiler_M[$t851 + 2] = chr(($t852 >> 16) & 255); $__astroCompiler_M[$t851 + 3] = chr(($t852 >> 24) & 255);
$t853 = $l2 + 380; $t854 = 8; if ($t853 < 0 || $t853 + 4 > $__astroCompiler_N) __oob($t853);
$__astroCompiler_M[$t853] = chr($t854 & 255); $__astroCompiler_M[$t853 + 1] = chr(($t854 >> 8) & 255); $__astroCompiler_M[$t853 + 2] = chr(($t854 >> 16) & 255); $__astroCompiler_M[$t853 + 3] = chr(($t854 >> 24) & 255);
$t855 = $l2 + 384; $t856 = ($l2 + 432) & 0xFFFFFFFF; if ($t855 < 0 || $t855 + 4 > $__astroCompiler_N) __oob($t855);
$__astroCompiler_M[$t855] = chr($t856 & 255); $__astroCompiler_M[$t855 + 1] = chr(($t856 >> 8) & 255); $__astroCompiler_M[$t855 + 2] = chr(($t856 >> 16) & 255); $__astroCompiler_M[$t855 + 3] = chr(($t856 >> 24) & 255);
$t857 = $l2 + 376; $t858 = ($l2 + 448) & 0xFFFFFFFF; if ($t857 < 0 || $t857 + 4 > $__astroCompiler_N) __oob($t857);
$__astroCompiler_M[$t857] = chr($t858 & 255); $__astroCompiler_M[$t857 + 1] = chr(($t858 >> 8) & 255); $__astroCompiler_M[$t857 + 2] = chr(($t858 >> 16) & 255); $__astroCompiler_M[$t857 + 3] = chr(($t858 >> 24) & 255);
C635::f635(($l2 + 296) & 0xFFFFFFFF, 1076035, ($l2 + 376) & 0xFFFFFFFF);
$t859 = $l2 + 300; if ($t859 < 0 || $t859 + 4 > $__astroCompiler_N) __oob($t859);
$t860 = $l2 + 304; if ($t860 < 0 || $t860 + 4 > $__astroCompiler_N) __oob($t860);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t859)[1], unpack('V', $__astroCompiler_M, $t860)[1]);
C20::f20(($l2 + 296) & 0xFFFFFFFF);
C20::f20(($l2 + 448) & 0xFFFFFFFF);
$t861 = $l2 + 300; $t862 = 8; if ($t861 < 0 || $t861 + 4 > $__astroCompiler_N) __oob($t861);
$__astroCompiler_M[$t861] = chr($t862 & 255); $__astroCompiler_M[$t861 + 1] = chr(($t862 >> 8) & 255); $__astroCompiler_M[$t861 + 2] = chr(($t862 >> 16) & 255); $__astroCompiler_M[$t861 + 3] = chr(($t862 >> 24) & 255);
$t863 = $l2 + 296; $t864 = ($l2 + 364) & 0xFFFFFFFF; if ($t863 < 0 || $t863 + 4 > $__astroCompiler_N) __oob($t863);
$__astroCompiler_M[$t863] = chr($t864 & 255); $__astroCompiler_M[$t863 + 1] = chr(($t864 >> 8) & 255); $__astroCompiler_M[$t863 + 2] = chr(($t864 >> 16) & 255); $__astroCompiler_M[$t863 + 3] = chr(($t864 >> 24) & 255);
C635::f635(($l2 + 376) & 0xFFFFFFFF, 1076189, ($l2 + 296) & 0xFFFFFFFF);
$t865 = $l2 + 380; if ($t865 < 0 || $t865 + 4 > $__astroCompiler_N) __oob($t865);
$t866 = $l2 + 384; if ($t866 < 0 || $t866 + 4 > $__astroCompiler_N) __oob($t866);
C824::f824($l0, unpack('V', $__astroCompiler_M, $t865)[1], unpack('V', $__astroCompiler_M, $t866)[1]);
C20::f20(($l2 + 376) & 0xFFFFFFFF);
C20::f20(($l2 + 364) & 0xFFFFFFFF);
C300::f300(($l2 + 280) & 0xFFFFFFFF);
C300::f300(($l2 + 264) & 0xFFFFFFFF);
C300::f300(($l2 + 248) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 464) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
