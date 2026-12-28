<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C951 {
public static function f951($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 28);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
do {
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 48);
if ($t4) { break 1; }
$t5 = (($l4 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 2147483703);
if ($t6) { break 1; }
$t7 = (($l4 + 8) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C952::f952(unpack('V', $__astroCompiler_M, $t7)[1]);
} while (false);
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C948::f948(($l2 + 12) & 0xFFFFFFFF, $l1);
$l5 = ($l2 + 60) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ($l4 >= (unpack('V', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 2; }
do {
$t10 = C953::f953(($l2 + 12) & 0xFFFFFFFF, $l4, 1087956);
$l3 = $t10;
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 48);
if ($t12) { break 1; }
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) !== 2147483703);
if ($t14) { break 1; }
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C948::f948(($l2 + 84) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1]);
do {
do {
$t16 = $l2 + 92; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1;
if ($t17) { break 1; }
$l3 = 4294967295;
break 2;
} while (false);
$l3 = 4294967295;
$t18 = $l2 + 88; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l6; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 30);
if ($t20) { break 1; }
$t21 = $l6 + 1; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l7 = ord($__astroCompiler_M[$t21]);
$t22 = ($l7 > 3);
if ($t22) { break 1; }
C766::f766(($l2 + 24) & 0xFFFFFFFF, ($l6 + 28) & 0xFFFFFFFF, ($l1 + 4294967295) & 0xFFFFFFFF);
C682::f682(($l2 + 56) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t23 = $l5; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 40; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l5 + 8; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l2 + 48; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l2 + 56; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l3 = unpack('V', $__astroCompiler_M, $t29)[1];
$l8 = $l7;
} while (false);
C260::f260(($l2 + 84) & 0xFFFFFFFF);
$t30 = ($l3 === 4294967295);
if ($t30) { break 1; }
$t31 = $l2 + 48; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 32; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l2 + 40; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 24; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = C683::f683(20);
$l1 = $t37;
$t38 = $l1; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 24; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l1 + 4; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l2 + 32; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l1 + 12; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = C953::f953(($l2 + 12) & 0xFFFFFFFF, $l4, 1087972);
$l3 = $t46;
C182::f182($l3);
$t47 = $l3 + 8; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 4; $t50 = 2147483703; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3; $t52 = 48; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
do {
do {
$t53 = ($l4 === 0);
if ($t53) { break 1; }
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t54 = C953::f953(($l2 + 12) & 0xFFFFFFFF, $l3, 1087988);
$t55 = $t54; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = ((ord($__astroCompiler_M[$t55])) === 30);
if ($t56) { break 2; }
} while (false);
$t57 = $l2 + 56; $t58 = 30; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
$t59 = $l2 + 57; $t60 = $l8; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
C937::f937(($l2 + 12) & 0xFFFFFFFF, $l4, ($l2 + 56) & 0xFFFFFFFF, 1088004);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t61 = C953::f953(($l2 + 12) & 0xFFFFFFFF, $l3, 1088020);
$l3 = $t61;
C182::f182($l3);
$t62 = $l3 + 1; $t63 = $l8; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = $l3; $t65 = 30; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l2 + 20; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 8; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2 + 12; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
