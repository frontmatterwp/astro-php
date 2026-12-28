<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C659 {
public static function f659($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
C135::f135($l0, 0, ($l0 + 16) & 0xFFFFFFFF);
$l9 = (($l7 > $l8)) ? $l7 : $l8;
$l10 = ($l2 + 112) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = $l8;
$t6 = ($l11 === $l9);
if ($t6) { break 2; }
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t7 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + (($l11 - (unpack('V', $__astroCompiler_M, $t8)[1])) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l4 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l1 >= (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { continue 1; }
$t11 = C661::f661($l3, $l11, 1083448);
$l7 = $t11;
$t12 = $l7 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l12 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 40; $t14 = $l12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l13 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 36; $t17 = $l13; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = C661::f661($l4, $l1, 1083464);
$l1 = $t18;
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 48; $t21 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l2 + 44; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l16 = 0;
do {
do {
$t25 = C662::f662(($l2 + 36) & 0xFFFFFFFF, ($l2 + 44) & 0xFFFFFFFF);
$t26 = $t25;
if ($t26) { break 1; }
C4686::f4686(($l2 + 24) & 0xFFFFFFFF, $l13, $l12);
$t27 = $l2 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l13 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 56; $t29 = $l13; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 24; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l14 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l2 + 52; $t32 = $l14; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C4686::f4686(($l2 + 16) & 0xFFFFFFFF, $l1, $l7);
$t33 = $l2 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l2 + 64; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l15 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 60; $t38 = $l15; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 104; $t40 = 0; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$l12 = ($l12 - $l13) & 0xFFFFFFFF;
$t41 = $l2 + 112; $t42 = $l12; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = C663::f663(($l2 + 104) & 0xFFFFFFFF, 1083480, 29, 1083512);
$l16 = $t43;
$t44 = $l2 + 104; $t45 = 0; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l2 + 112; $t47 = (($l7 - $l1) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = C663::f663(($l2 + 104) & 0xFFFFFFFF, 1083480, 29, 1083528);
$l16 = __sub64($t48, $l16);
$t49 = C662::f662(($l2 + 52) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF);
$t50 = $t49;
if ($t50) { break 1; }
C116::f116(($l2 + 68) & 0xFFFFFFFF, $l14, $l13);
C116::f116(($l2 + 80) & 0xFFFFFFFF, $l15, $l1);
do {
do {
$t51 = C664::f664(($l2 + 68) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF);
$t52 = $t51;
if ($t52) { break 1; }
$l1 = 0;
$l7 = 4294967295;
$l12 = 4;
break 2;
} while (false);
$l7 = 0;
$t53 = $l2 + 100; $t54 = 0; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 92; $t56 = 17179869184; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$l15 = ($l12 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C665::f665(($l2 + 8) & 0xFFFFFFFF, $l7, $l14, $l13, 1083552);
$t57 = $l2 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
C11803::f11803(($l2 + 104) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t57)[1], unpack('V', $__astroCompiler_M, $t58)[1], 1083547, 2);
C89::f89(($l2 + 168) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
$t59 = $l2 + 100; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l1 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l2 + 168; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ((unpack('V', $__astroCompiler_M, $t60)[1]) !== 1);
if ($t61) { break 2; }
$t62 = $l2 + 172; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l7 = ((unpack('V', $__astroCompiler_M, $t62)[1]) + $l7) & 0xFFFFFFFF;
$l12 = ($l15 + $l7) & 0xFFFFFFFF;
do {
$t63 = $l2 + 92; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = ($l1 !== (unpack('V', $__astroCompiler_M, $t63)[1]));
if ($t64) { break 1; }
C7184::f7184(($l2 + 92) & 0xFFFFFFFF);
} while (false);
$t65 = $l2 + 96; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = (((unpack('V', $__astroCompiler_M, $t65)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t67 = $l12; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 100; $t69 = ($l1 + 1) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t70 = $l2 + 96; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l12 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l2 + 92; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l7 = unpack('V', $__astroCompiler_M, $t71)[1];
} while (false);
C20::f20(($l2 + 80) & 0xFFFFFFFF);
C20::f20(($l2 + 68) & 0xFFFFFFFF);
$t72 = ($l7 === 4294967295);
if ($t72) { continue 3; }
break 2;
} while (false);
$l12 = 4;
$l1 = 0;
$l7 = 0;
} while (false);
$t73 = $l2 + 128; $t74 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 124; $t76 = $l12; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 120; $t78 = $l7; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 112; $t80 = $l16; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l2 + 104; $t82 = $l11; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
C666::f666(($l2 + 168) & 0xFFFFFFFF, $l0, $l11, $l10);
$t83 = $l2 + 176; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = ((unpack('V', $__astroCompiler_M, $t83)[1]) === 4294967295);
if ($t84) { continue 1; }
C151::f151(($l2 + 168) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
