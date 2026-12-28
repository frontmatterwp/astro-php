<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3792 {
public static function f3792($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C3774::f3774(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$l5 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t3 = $l0 + 216; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C3793::f3793(($l2 + 24) & 0xFFFFFFFF, (($l5 > 16)) ? $l5 : 16, unpack('V', $__astroCompiler_M, $t3)[1]);
do {
$t4 = $l2 + 32; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ((((unpack('V', $__astroCompiler_M, $t4)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t6) { break 1; }
C7213::f7213(($l2 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
} while (false);
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, $l5, $l4, $l1);
} while (false);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 28; $t11 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = ($l0 + 64) & 0xFFFFFFFF;
$l7 = ($l0 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 56; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = C3776::f3776($l0);
$t15 = $l2 + 43; $t16 = 1; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
C3794::f3794($l0, ($l2 + 24) & 0xFFFFFFFF, 0, ($l2 + 43) & 0xFFFFFFFF);
do {
$t17 = $l2 + 43; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ord($__astroCompiler_M[$t17]);
if ($t18) { break 1; }
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 48; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = C3795::f3795(($l5 - $l1) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t19)[1]) - (unpack('V', $__astroCompiler_M, $t20)[1])) & 0xFFFFFFFF);
C3573::f3573($l7, $t21);
} while (false);
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l2 + 44; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = $l0 + 52; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ($l1 === (unpack('V', $__astroCompiler_M, $t25)[1]));
if ($t26) { break 2; }
do {
$t27 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l5 = ord($__astroCompiler_M[$t27]);
$t28 = $l5 + 1131968; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ord($__astroCompiler_M[$t28]);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = $l0 + 56; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
continue 2;
} while (false);
do {
do {
do {
$t32 = ($l5 === 34);
if ($t32) { break 1; }
$t33 = ($l5 === 92);
if ($t33) { break 2; }
$t34 = ($l5 === 239);
if ($t34) { break 3; }
$t35 = C3775::f3775($l2, $l0);
break 7;
} while (false);
$t36 = $l2 + 44; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C3774::f3774($l2, $l3, unpack('V', $__astroCompiler_M, $t36)[1]);
$t37 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
do {
$t38 = $l2 + 32; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l5 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ((((unpack('V', $__astroCompiler_M, $t38)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t41) { break 1; }
C7213::f7213(($l2 + 24) & 0xFFFFFFFF, $l1);
$t42 = $l2 + 28; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l5 = unpack('V', $__astroCompiler_M, $t42)[1];
} while (false);
do {
$t43 = ($l1 === 0);
if ($t43) { break 1; }
__copy($__astroCompiler_M, $l5, $l3, $l1);
} while (false);
$t44 = $l0 + 56; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 56; $t46 = ((unpack('V', $__astroCompiler_M, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l1 = ((unpack('V', $__astroCompiler_M, $t47)[1]) + $l1) & 0xFFFFFFFF;
$t48 = $l2 + 28; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
C3796::f3796($l0, $l5, ($l1 - $l5) & 0xFFFFFFFF);
$l0 = 160;
break 7;
} while (false);
$t51 = $l2 + 44; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C3774::f3774(($l2 + 8) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t51)[1]);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = unpack('V', $__astroCompiler_M, $t52)[1];
do {
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 12; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ((((unpack('V', $__astroCompiler_M, $t53)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t56) { break 1; }
C7213::f7213(($l2 + 24) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 28; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l5 = unpack('V', $__astroCompiler_M, $t57)[1];
} while (false);
do {
$t58 = ($l1 === 0);
if ($t58) { break 1; }
__copy($__astroCompiler_M, $l5, $l4, $l1);
} while (false);
$t59 = $l2 + 28; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 28; $t61 = ((unpack('V', $__astroCompiler_M, $t59)[1]) + $l1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
continue 4;
} while (false);
$t62 = $l2 + 52; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 48; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 60; $t67 = ($l2 + 24) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 56; $t69 = ($l2 + 44) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
C3773::f3773(($l2 + 48) & 0xFFFFFFFF);
$t70 = $l0 + 56; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l1 = unpack('V', $__astroCompiler_M, $t70)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t71 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = C3777::f3777(unpack('V', $__astroCompiler_M, $t71)[1], ($l1 - (unpack('V', $__astroCompiler_M, $t72)[1])) & 0xFFFFFFFF);
C3573::f3573($l7, $t73);
} while (false);
$l0 = 1;
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
