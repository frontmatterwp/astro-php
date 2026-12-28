<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7343 {
public static function f7343($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 288) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C11566::f11566($l5, $l1);
$t3 = C11566::f11566($l2, $l3);
$t4 = ($t2 !== $t3);
if ($t4) { break 1; }
C11565::f11565(($l4 + 12) & 0xFFFFFFFF, $l5, $l1);
C11565::f11565(($l4 + 44) & 0xFFFFFFFF, $l2, $l3);
$t5 = $l4 + 84; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 76; $t8 = 17179869184; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$l1 = ($l4 + 116) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11568::f11568(($l4 + 172) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
C11568::f11568(($l4 + 144) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
$t9 = $l4 + 144; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l1; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l4 + 152; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 8; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l4 + 160; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 16; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l4 + 168; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 24; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 196; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l4 + 112; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 188; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l4 + 104; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l4 + 180; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l4 + 96; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l4 + 172; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 88; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l4 + 144; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l3 = ord($__astroCompiler_M[$t33]);
do {
do {
$t34 = $l4 + 172; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) === 255);
if ($t35) { break 1; }
$t36 = (($l3 & 255) !== 255);
if ($t36) { break 2; }
break 5;
} while (false);
$t37 = (($l3 & 255) === 255);
if ($t37) { break 5; }
$t38 = $l4 + 200; $t39 = 8; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
C817::f817(($l4 + 76) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t40 = $l4 + 84; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = unpack('V', $__astroCompiler_M, $t40)[1];
if ($t41) { break 1; }
$t42 = C7344::f7344(($l4 + 88) & 0xFFFFFFFF, $l1);
$t43 = $t42;
if ($t43) { continue 2; }
} while (false);
do {
$t44 = C7344::f7344($l1, 1198276);
$t45 = $t44;
if ($t45) { break 1; }
do {
$t46 = C7344::f7344($l1, 1198304);
$t47 = $t46;
if ($t47) { break 1; }
$t48 = $l4 + 200; $t49 = 8; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
C817::f817(($l4 + 76) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$t50 = $l4 + 68; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l4 + 224; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l4 + 60; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l4 + 216; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4 + 52; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l4 + 208; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l4 + 44; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l4 + 200; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11568::f11568(($l4 + 232) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$t62 = $l4 + 232; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ((ord($__astroCompiler_M[$t62])) === 255);
if ($t63) { break 6; }
$t64 = $l4 + 260; $t65 = 8; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
C817::f817(($l4 + 76) & 0xFFFFFFFF, ($l4 + 260) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l0; $t67 = 4294967295; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
C7345::f7345(($l4 + 76) & 0xFFFFFFFF);
break 6;
} while (false);
C817::f817(($l4 + 76) & 0xFFFFFFFF, ($l4 + 172) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t68 = C11566::f11566($l5, $l1);
$t69 = $t68;
if ($t69) { break 1; }
$t70 = $l0; $t71 = 4294967295; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 4;
} while (false);
C7346::f7346($l0, $l5, $l1);
break 3;
} while (false);
C817::f817(($l4 + 76) & 0xFFFFFFFF, ($l4 + 172) & 0xFFFFFFFF);
C7347::f7347(($l4 + 76) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
} while (false);
$t72 = $l4 + 80; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l1 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l4 + 84; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C7348::f7348($l0, $l1, ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t73)[1]), 28))) & 0xFFFFFFFF);
C7345::f7345(($l4 + 76) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 288) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
