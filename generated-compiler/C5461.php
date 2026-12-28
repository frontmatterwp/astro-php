<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5461 {
public static function f5461($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 190, $l1);
C5427::f5427($l0, 7, ($l1 + 96) & 0xFFFFFFFF);
do {
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C5832::f5832($l0, ($l1 + 40) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 60) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 52);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l3 === 0);
if ($t4) { break 2; }
C5833::f5833($l0, $l4);
$l3 = ($l3 + 4294967244) & 0xFFFFFFFF;
$l4 = ($l4 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5535::f5535($l0, ($l1 + 76) & 0xFFFFFFFF);
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 60; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 28; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 20; $t10 = 17179869184; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
C5737::f5737(($l2 + 32) & 0xFFFFFFFF, ($l3 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l5 = ($l0 + 120) & 0xFFFFFFFF;
$l6 = ((($l2 + 88) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5796::f5796(($l2 + 88) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
do {
do {
$t11 = $l2 + 88; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 === 0);
if ($t12) { break 1; }
$t13 = $l2 + 96; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 92; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
__copy($__astroCompiler_M, ($l2 + 136) & 0xFFFFFFFF, $l6, 36);
$t15 = $l0 + 108; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C5776::f5776($l5, unpack('V', $__astroCompiler_M, $t15)[1]);
$l3 = $t16;
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 0);
if ($t18) { break 2; }
$t19 = C5260::f5260($l4, $l1);
$t20 = C5261::f5261($l3, $t19, $l4, $l1);
$l3 = $t20;
$t21 = ($l3 === 0);
if ($t21) { break 2; }
$t22 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l2 + 172; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = C5753::f5753($l5, $l3);
$t26 = $l2 + 212; $t27 = $t25; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 176; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 184; $t31 = ($l2 + 172) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 180; $t33 = ($l2 + 212) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C5370::f5370(($l2 + 136) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$t34 = $l2 + 140; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 168; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l3 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = (($l3 > 8)) ? (unpack('V', $__astroCompiler_M, $t34)[1]) : $l3;
if ($t36) { break 2; }
C5359::f5359(($l2 + 136) & 0xFFFFFFFF);
continue 3;
} while (false);
C5388::f5388(($l2 + 32) & 0xFFFFFFFF);
$t37 = $l0 + 52; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l7 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 20; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l2 + 24; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l3 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l2 + 28; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t40)[1]), 48);
$t41 = $l2 + 188; $t42 = ($l3 + $l4) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 184; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 180; $t46 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 176; $t48 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t49 = ($l4 === 0);
if ($t49) { break 4; }
$l1 = ($l3 + 48) & 0xFFFFFFFF;
$t50 = $l2 + 180; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l8 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l8 === 0);
if ($t53) { break 4; }
$t54 = $l3 + 4; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l2 + 216; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 212; $t58 = $l8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
__copy($__astroCompiler_M, ($l2 + 88) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF, 36);
do {
do {
$t59 = C5256::f5256($l7, ($l2 + 212) & 0xFFFFFFFF);
$l3 = $t59;
$t60 = ($l3 === 0);
if ($t60) { break 1; }
C5679::f5679($l3, ($l2 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
$t61 = $l2 + 220; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 144; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 212; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 136; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
C5749::f5749(($l2 + 32) & 0xFFFFFFFF, $l7, ($l2 + 136) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
C5384::f5384(($l2 + 32) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 4294967248) & 0xFFFFFFFF;
$l3 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, ($l2 + 176) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
do {
$t67 = $l2 + 28; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l8 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l2 + 20; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = ($l8 !== (unpack('V', $__astroCompiler_M, $t68)[1]));
if ($t69) { break 1; }
C5788::f5788(($l2 + 20) & 0xFFFFFFFF);
} while (false);
$t70 = $l2 + 24; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l3 = ((unpack('V', $__astroCompiler_M, $t70)[1]) + (__mul32($l8, 48))) & 0xFFFFFFFF;
$t71 = $l3 + 8; $t72 = $l7; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 4; $t74 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3; $t76 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
__copy($__astroCompiler_M, ($l3 + 12) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, 36);
$t77 = $l2 + 28; $t78 = ($l8 + 1) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5834::f5834(($l2 + 176) & 0xFFFFFFFF);
do {
$t79 = $l0 + 108; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = C5780::f5780($l5, unpack('V', $__astroCompiler_M, $t79)[1]);
$l3 = $t80;
$t81 = ($l3 === 0);
if ($t81) { break 1; }
$t82 = $l0 + 108; $t83 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
} while (false);
C5710::f5710(($l0 + 48) & 0xFFFFFFFF);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
