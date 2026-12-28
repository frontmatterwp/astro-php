<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11569 {
public static function f11569($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = ($l5 === 255);
if ($t3) { break 1; }
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 47; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 17; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 40; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l1 + 9; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 32; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
} while (false);
$t13 = $l2 + 8; $t14 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l2 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 32; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 9; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 40; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 17; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 47; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 24; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 30; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l6 = ord($__astroCompiler_M[$t28]);
$t29 = $l2 + 30; $t30 = $l6; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l1 + 29; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l7 = ord($__astroCompiler_M[$t31]);
$t32 = $l2 + 29; $t33 = $l7; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l1 + 28; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l8 = ord($__astroCompiler_M[$t34]);
$t35 = $l2 + 28; $t36 = $l8; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
do {
do {
$t37 = ($l8 !== 2);
if ($t37) { break 1; }
do {
$t38 = $l3;
if ($t38) { break 1; }
$l3 = 0;
break 3;
} while (false);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t39 = (($l4 + $l1) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ((ord($__astroCompiler_M[$t39])) !== 47);
if ($t40) { break 1; }
$l5 = 1;
break 3;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t41 = ($l3 !== $l1);
if ($t41) { continue 1; }
break;
}
$l5 = 0;
$l1 = $l3;
} while (false);
do {
do {
$t42 = $l1;
if ($t42 === 0) { break 2; } elseif ($t42 === 1) { break 1; } else { break 5; }
} while (false);
$t43 = $l4; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) !== 46);
if ($t44) { break 4; }
} while (false);
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
$t45 = ($l3 < $l1);
if ($t45) { break 2; }
$l4 = ($l4 + $l1) & 0xFFFFFFFF;
$l3 = ($l3 - $l1) & 0xFFFFFFFF;
$t46 = $l3;
if ($t46) { continue 1; }
break;
}
$l3 = 0;
break 2;
} while (false);
C11770::f11770($l1, $l3, $l3, 1235224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = $l2 + 4; $t48 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2; $t50 = $l4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
$t51 = (($l7 & 255) !== 2);
if ($t51) { break 1; }
$l7 = ((int)(($l8 < 2))) & $l6;
do {
do {
$t52 = ($l8 > 1);
if ($t52) { break 1; }
do {
do {
$t53 = $l6 & 1;
if ($t53) { break 1; }
break 2;
} while (false);
$t54 = ($l3 <= $l7);
if ($t54) { break 4; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11580::f11580(($l2 + 32) & 0xFFFFFFFF, $l2);
$t55 = $l2 + 36; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = ((ord($__astroCompiler_M[$t55])) !== 255);
if ($t56) { break 5; }
$t57 = $l2 + 32; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l5 = unpack('V', $__astroCompiler_M, $t57)[1];
$l1 = ($l3 - $l5) & 0xFFFFFFFF;
$t58 = ($l3 < $l5);
if ($t58) { break 4; }
$t59 = $l2 + 4; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l3 = $l1;
$t61 = ($l1 > $l7);
if ($t61) { continue 1; }
break;
}
$l3 = $l1;
break 4;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = $l3;
do {
do {
do {
do {
$t62 = $l3;
if ($t62 === 0) { break 4; } elseif ($t62 === 1) { break 1; } else { break 2; }
} while (false);
$l1 = 0;
$t63 = $l4; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = ((ord($__astroCompiler_M[$t63])) === 46);
if ($t64) { break 2; }
break 3;
} while (false);
$l1 = 0;
$t65 = $l4; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = ((ord($__astroCompiler_M[$t65])) !== 46);
if ($t66) { break 2; }
$t67 = $l4 + 1; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ((ord($__astroCompiler_M[$t67])) !== 47);
if ($t68) { break 2; }
} while (false);
$l1 = 1;
} while (false);
$t69 = ($l3 <= $l1);
if ($t69) { break 4; }
C11580::f11580(($l2 + 32) & 0xFFFFFFFF, $l2);
$t70 = $l2 + 36; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = ((ord($__astroCompiler_M[$t70])) !== 255);
if ($t71) { break 4; }
$t72 = $l2 + 32; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l5 = unpack('V', $__astroCompiler_M, $t72)[1];
$l1 = ($l3 - $l5) & 0xFFFFFFFF;
$t73 = ($l3 < $l5);
if ($t73) { break 3; }
$t74 = $l2 + 4; $t75 = $l1; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l3 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t76 = ($l3 <= $l7);
if ($t76) { break 2; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11580::f11580(($l2 + 32) & 0xFFFFFFFF, $l2);
$t77 = $l2 + 36; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ((ord($__astroCompiler_M[$t77])) !== 255);
if ($t78) { break 3; }
$t79 = $l2 + 32; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l5 = unpack('V', $__astroCompiler_M, $t79)[1];
$l1 = ($l3 - $l5) & 0xFFFFFFFF;
$t80 = ($l3 < $l5);
if ($t80) { break 2; }
$t81 = $l2 + 4; $t82 = $l1; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l3 = $l1;
$t83 = ($l1 > $l7);
if ($t83) { continue 1; }
break;
}
$l3 = $l1;
break 2;
} while (false);
C11770::f11770(0, $l1, $l3, 1235176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t84 = $l0 + 4; $t85 = $l3; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0; $t87 = $l4; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
