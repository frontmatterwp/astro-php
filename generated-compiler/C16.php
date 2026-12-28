<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C16 {
public static function f16($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$l5 = ($l2 + 60) & 0xFFFFFFFF;
$l6 = ($l2 + 108) & 0xFFFFFFFF;
$l7 = ((($l2 + 72) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l8 = ((($l2 + 72) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l9 === $l10);
if ($t4) { break 2; }
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, $l9, 48);
__copy($__astroCompiler_M, ($l2 + 72) & 0xFFFFFFFF, $l9, 48);
$t5 = $l2 + 128; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 120; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C50::f50(($l2 + 132) & 0xFFFFFFFF, 1079054, 10);
C29::f29(($l2 + 168) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 168; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 255);
if ($t10) { break 3; }
$t11 = $l2 + 184; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 160; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 176; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 152; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l2 + 168; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 144; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
C5197::f5197(($l2 + 168) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 132) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
C17::f17(($l2 + 168) & 0xFFFFFFFF);
C50::f50(($l2 + 132) & 0xFFFFFFFF, 1079080, 9);
C29::f29(($l2 + 168) & 0xFFFFFFFF, $l8);
$t20 = $l2 + 168; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 255);
if ($t21) { break 4; }
$t22 = $l2 + 184; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 160; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 176; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 152; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 168; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 144; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
C5197::f5197(($l2 + 168) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 132) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
C17::f17(($l2 + 168) & 0xFFFFFFFF);
C50::f50(($l2 + 132) & 0xFFFFFFFF, 1079089, 9);
C29::f29(($l2 + 168) & 0xFFFFFFFF, $l7);
$t31 = $l2 + 168; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) === 255);
if ($t32) { break 5; }
$t33 = $l2 + 184; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 160; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l2 + 176; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l2 + 152; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l2 + 168; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 144; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
C5197::f5197(($l2 + 168) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 132) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
C17::f17(($l2 + 168) & 0xFFFFFFFF);
C50::f50(($l2 + 132) & 0xFFFFFFFF, 1079098, 12);
C29::f29(($l2 + 168) & 0xFFFFFFFF, $l6);
$t42 = $l2 + 168; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ((ord($__astroCompiler_M[$t42])) === 255);
if ($t43) { break 6; }
$l9 = ($l9 + 48) & 0xFFFFFFFF;
$t44 = $l2 + 184; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l2 + 160; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l2 + 176; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l2 + 152; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l2 + 168; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l2 + 144; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
C5197::f5197(($l2 + 168) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 132) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
C17::f17(($l2 + 168) & 0xFFFFFFFF);
$t53 = $l2 + 128; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l5 + 8; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 120; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l5; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
C20::f20(($l2 + 72) & 0xFFFFFFFF);
C20::f20($l8);
C20::f20($l7);
C20::f20($l6);
$t59 = $l4; $t60 = 5; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$t61 = $l2 + 57; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = (($l4 + 1) & 0xFFFFFFFF); $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l2 + 64; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = (($l4 + 8) & 0xFFFFFFFF); $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = $l0 + 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l9 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 76; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l2 + 72; $t72 = $l9; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
C55::f55(($l2 + 72) & 0xFFFFFFFF);
$t73 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = (unpack('V', $__astroCompiler_M, $t73)[1]); $t75 = $l3; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
$t76 = $l2 + 172; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l2 + 144; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
C11813::f11813(1079424, 43, ($l2 + 144) & 0xFFFFFFFF, 1079408, 1079064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t79 = $l2 + 172; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l2 + 144; $t81 = unpack('V', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
C11813::f11813(1079424, 43, ($l2 + 144) & 0xFFFFFFFF, 1079408, 1079064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = $l2 + 172; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l2 + 144; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
C11813::f11813(1079424, 43, ($l2 + 144) & 0xFFFFFFFF, 1079408, 1079064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = $l2 + 172; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l2 + 144; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
C11813::f11813(1079424, 43, ($l2 + 144) & 0xFFFFFFFF, 1079408, 1079064);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
