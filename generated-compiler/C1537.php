<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1537 {
public static function f1537($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l3 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$l4 = (int)(($l2 < $l0));
$t2 = ((($l4) ? $l2 : $l0) < 6);
if ($t2) { break 1; }
$l5 = (0 - $l0) & 0xFFFFFFFF;
$l6 = ($l1 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t3 = $l6 + 16; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 64; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 56; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l6; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 48; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$l7 = __mul32($l2, 24);
$l8 = ($l1 + (__mul32($l0, 4294967272))) & 0xFFFFFFFF;
$l9 = $l2;
$l4 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l8 + (__mul32($l4, 24))) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l10 = unpack('P', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 48; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l1; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('P', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 56; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 8; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l1 + 16; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l12 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 64; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 16; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l3 + 48; $t25 = $l10; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 56; $t27 = $l11; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l3 + 64; $t29 = $l12; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = ($l4 >= $l0);
if ($t30) { break 2; }
$l1 = ($l1 + $l7) & 0xFFFFFFFF;
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l4 = ($l5 + $l4) & 0xFFFFFFFF;
$t31 = $l4;
if ($t31) { break 1; }
$t32 = $l3 + 64; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l6 + 16; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 56; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l6 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 48; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l6; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$l5 = (($l9 > 1)) ? $l9 : 1;
$l7 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t41 = ($l7 === $l5);
if ($t41) { break 5; }
$l9 = ($l6 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t42 = $l9 + 16; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 64; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l9 + 8; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 56; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l9; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 48; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$l4 = ($l7 + $l2) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l6 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t51 = $l1; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$l10 = unpack('P', $__astroCompiler_M, $t51)[1];
$t52 = $l3 + 48; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l1; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l1 + 8; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$l11 = unpack('P', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 56; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l1 + 8; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l1 + 16; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l12 = unpack('P', $__astroCompiler_M, $t59)[1];
$t60 = $l3 + 64; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l1 + 16; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l3 + 48; $t64 = $l10; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 56; $t66 = $l11; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l3 + 64; $t68 = $l12; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
do {
$t69 = ($l4 >= $l0);
if ($t69) { break 1; }
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
continue 2;
} while (false);
$l4 = ($l4 - $l0) & 0xFFFFFFFF;
$t70 = ($l4 !== $l7);
if ($t70) { continue 1; }
break;
}
$t71 = $l3 + 64; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l9 + 16; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 56; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l9 + 8; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 48; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l9; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = (($l4 < $l9)) ? $l4 : $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l1 + (__mul32(((0 - $l0) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
$l2 = __mul32($l2, 24);
$l7 = ($l6 + $l2) & 0xFFFFFFFF;
do {
$t80 = $l4;
if ($t80) { break 1; }
do {
$l4 = __mul32($l0, 24);
$l0 = (int)(($l4 === 0));
$t81 = $l0;
if ($t81) { break 1; }
__copy($__astroCompiler_M, ($l3 + 48) & 0xFFFFFFFF, $l6, $l4);
} while (false);
do {
$t82 = ($l2 === 0);
if ($t82) { break 1; }
__copy($__astroCompiler_M, $l6, $l1, $l2);
} while (false);
$t83 = $l0;
if ($t83) { break 2; }
__copy($__astroCompiler_M, $l7, ($l3 + 48) & 0xFFFFFFFF, $l4);
break 2;
} while (false);
do {
$l4 = (int)(($l2 === 0));
$t84 = $l4;
if ($t84) { break 1; }
__copy($__astroCompiler_M, ($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$l1 = __mul32($l0, 24);
$t85 = ($l1 === 0);
if ($t85) { break 1; }
__copy($__astroCompiler_M, $l7, $l6, $l1);
} while (false);
$t86 = $l4;
if ($t86) { break 1; }
__copy($__astroCompiler_M, $l6, ($l3 + 48) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
