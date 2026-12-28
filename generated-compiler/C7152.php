<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7152 {
public static function f7152($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$l2 = ((__mul32($l2, 12)) + 4294967284) & 0xFFFFFFFF;
$l12 = __mul64($l4, ((__divu($l2, 12))));
$t1 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$l7 = ($l6 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = ($l7 < $l6);
if ($t3) { break 1; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$l9 = $l2;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l10 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l9 === 0);
if ($t5) { break 3; }
$l9 = ($l9 + 4294967284) & 0xFFFFFFFF;
$t6 = $l10 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l11 = unpack('V', $__astroCompiler_M, $t6)[1];
$l10 = ($l10 + 12) & 0xFFFFFFFF;
$l7 = ($l11 + $l7) & 0xFFFFFFFF;
$t7 = ($l7 >= $l11);
if ($t7) { continue 1; }
break;
}
} while (false);
C11812::f11812(1195060, 53, 1195116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3928::f3928(($l5 + 8) & 0xFFFFFFFF, $l7, 1, 1);
$t8 = $l5 + 28; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l5 + 20; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
C7204::f7204(($l5 + 20) & 0xFFFFFFFF, $l8, ($l8 + $l6) & 0xFFFFFFFF);
$t13 = $l5 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$l10 = ($l7 - $l9) & 0xFFFFFFFF;
$t14 = $l5 + 24; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l9 = ((unpack('V', $__astroCompiler_M, $t14)[1]) + $l9) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t15 = $l4;
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 3; } elseif ($t15 === 3) { break 4; } elseif ($t15 === 4) { break 5; } else { break 6; }
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l2 === 0);
if ($t16) { break 8; }
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l11 = unpack('V', $__astroCompiler_M, $t18)[1];
C3376::f3376($l9, 0, $l3, 0, 1195044);
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, $l11);
$t19 = $l5 + 44; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l10 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 40; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l5 + 36; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C3376::f3376(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1], $l4, $l11, 1195044);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t23 = ($l2 === 0);
if ($t23) { break 7; }
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l11 = unpack('V', $__astroCompiler_M, $t25)[1];
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 1);
$t26 = $l5 + 44; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l5 + 40; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l10 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l5 + 32; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l5 + 36; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C3376::f3376(unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], $l3, 1, 1195044);
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t30 = $l5 + 44; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l10 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 40; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l9 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5 + 32; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 36; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C3376::f3376(unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1], $l4, $l11, 1195044);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t34 = ($l2 === 0);
if ($t34) { break 6; }
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l1 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l11 = unpack('V', $__astroCompiler_M, $t36)[1];
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 2);
$t37 = $l5 + 44; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l9 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l5 + 40; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l10 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l5 + 32; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 36; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C3376::f3376(unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1], $l3, 2, 1195044);
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t41 = $l5 + 44; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l10 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l5 + 40; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l5 + 32; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l5 + 36; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C3376::f3376(unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1], $l4, $l11, 1195044);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t45 = ($l2 === 0);
if ($t45) { break 5; }
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l4 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l11 = unpack('V', $__astroCompiler_M, $t47)[1];
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 3);
$t48 = $l5 + 44; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l9 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l5 + 40; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l10 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l5 + 32; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l5 + 36; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C3376::f3376(unpack('V', $__astroCompiler_M, $t50)[1], unpack('V', $__astroCompiler_M, $t51)[1], $l3, 3, 1195044);
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t52 = $l5 + 44; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l10 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l5 + 40; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l9 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l5 + 32; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l5 + 36; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C3376::f3376(unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1], $l4, $l11, 1195044);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t56 = ($l2 === 0);
if ($t56) { break 4; }
$t57 = $l1 + 4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l4 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l1 + 8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l11 = unpack('V', $__astroCompiler_M, $t58)[1];
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 4);
$t59 = $l5 + 44; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l9 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 40; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l10 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l5 + 32; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l5 + 36; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
C3376::f3376(unpack('V', $__astroCompiler_M, $t61)[1], unpack('V', $__astroCompiler_M, $t62)[1], $l3, 4, 1195044);
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t63 = $l5 + 44; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l10 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l5 + 40; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l9 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l5 + 32; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l5 + 36; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
C3376::f3376(unpack('V', $__astroCompiler_M, $t65)[1], unpack('V', $__astroCompiler_M, $t66)[1], $l4, $l11, 1195044);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t67 = ($l2 === 0);
if ($t67) { break 3; }
$t68 = $l1 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l6 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l1 + 8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l11 = unpack('V', $__astroCompiler_M, $t69)[1];
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, $l4);
$t70 = $l5 + 44; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l9 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l5 + 40; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l10 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l5 + 32; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l5 + 36; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C3376::f3376(unpack('V', $__astroCompiler_M, $t72)[1], unpack('V', $__astroCompiler_M, $t73)[1], $l3, $l4, 1195044);
C7164::f7164(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t74 = $l5 + 44; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l10 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l5 + 40; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l9 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l5 + 32; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l5 + 36; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
C3376::f3376(unpack('V', $__astroCompiler_M, $t76)[1], unpack('V', $__astroCompiler_M, $t77)[1], $l6, $l11, 1195044);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = $l0 + 8; $t79 = 0; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = 4294967296; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
break 2;
} while (false);
$t82 = $l5 + 20; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0 + 8; $t86 = ($l7 - $l10) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
