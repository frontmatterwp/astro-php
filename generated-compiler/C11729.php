<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11729 {
public static function f11729($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 4; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
C11840::f11840(($l3 + 20) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
do {
do {
do {
do {
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 2; }
do {
do {
$t9 = $l2;
if ($t9) { break 1; }
$l5 = 1;
break 2;
} while (false);
C73::f73();
$t10 = C69::f69($l2, 1);
$l5 = $t10;
$t11 = ($l5 === 0);
if ($t11) { break 4; }
} while (false);
$l6 = 0;
$t12 = $l3 + 44; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 40; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 36; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
do {
do {
$t18 = ($l1 <= $l2);
if ($t18) { break 1; }
C11726::f11726(($l3 + 36) & 0xFFFFFFFF, 0, $l1);
$t19 = $l3 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3 + 40; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
break 2;
} while (false);
$t22 = ($l1 === 0);
if ($t22) { break 2; }
} while (false);
$t23 = ($l1 === 0);
if ($t23) { break 1; }
__copy($__astroCompiler_M, ($l5 + $l6) & 0xFFFFFFFF, $l4, $l1);
} while (false);
$l1 = ($l6 + $l1) & 0xFFFFFFFF;
$t24 = $l3 + 44; $t25 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
do {
$t26 = ((($l2 - $l1) & 0xFFFFFFFF) > 2);
if ($t26) { break 1; }
C11726::f11726(($l3 + 36) & 0xFFFFFFFF, $l1, 3);
$t27 = $l3 + 40; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
} while (false);
$l2 = ($l5 + $l1) & 0xFFFFFFFF;
$t29 = 0 + 1253436; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l6 = ord($__astroCompiler_M[$t29]);
$t30 = $l2 + 2; $t31 = $l6; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = 0 + 1253434; if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$l7 = (ord($__astroCompiler_M[$t32]) | (ord($__astroCompiler_M[$t32 + 1]) << 8));
$t33 = $l2; $t34 = $l7; if ($t33 < 0 || $t33 + 2 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255);
$l2 = ($l1 + 3) & 0xFFFFFFFF;
$t35 = $l3 + 44; $t36 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 4; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 12; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
C11840::f11840(($l3 + 20) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
do {
$t40 = $l3 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l5 === 0);
if ($t41) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t42 = $l3 + 32; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
do {
do {
do {
$t43 = $l3 + 24; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l3 + 36; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ($l1 <= (((unpack('V', $__astroCompiler_M, $t44)[1]) - $l2) & 0xFFFFFFFF));
if ($t45) { break 1; }
C11726::f11726(($l3 + 36) & 0xFFFFFFFF, $l2, $l1);
$t46 = $l3 + 44; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l2 = unpack('V', $__astroCompiler_M, $t46)[1];
break 2;
} while (false);
$t47 = ($l1 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = ($l1 === 0);
if ($t48) { break 1; }
$t49 = $l3 + 40; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t49)[1]) + $l2) & 0xFFFFFFFF, $l5, $l1);
} while (false);
$l2 = ($l2 + $l1) & 0xFFFFFFFF;
$t50 = $l3 + 44; $t51 = $l2; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
do {
$t52 = ($l4 === 0);
if ($t52) { break 1; }
do {
$t53 = $l3 + 36; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ((((unpack('V', $__astroCompiler_M, $t53)[1]) - $l2) & 0xFFFFFFFF) > 2);
if ($t54) { break 1; }
C11726::f11726(($l3 + 36) & 0xFFFFFFFF, $l2, 3);
$t55 = $l3 + 44; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l2 = unpack('V', $__astroCompiler_M, $t55)[1];
} while (false);
$t56 = $l3 + 40; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l1 = ((unpack('V', $__astroCompiler_M, $t56)[1]) + $l2) & 0xFFFFFFFF;
$t57 = $l1; $t58 = $l7; if ($t57 < 0 || $t57 + 2 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255);
$t59 = $l1 + 2; $t60 = $l6; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$t61 = $l3 + 44; $t62 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
} while (false);
C11840::f11840(($l3 + 20) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
$t63 = $l3 + 20; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l5 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l5;
if ($t64) { continue 1; }
break;
}
} while (false);
$t65 = $l3 + 44; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 36; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
break 4;
} while (false);
$l1 = 0;
$l4 = 1;
} while (false);
$t71 = $l0 + 8; $t72 = $l1; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 4; $t74 = $l4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = 4294967295; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 2;
} while (false);
C11727::f11727(1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
