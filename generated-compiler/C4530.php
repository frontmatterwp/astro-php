<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4530 {
public static function f4530($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l7 + 15; $t1 = $l4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t3 = ($l8 >= $l2);
if ($t3) { break 1; }
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$t5 = ($l10 === $l9);
if ($t5) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t6 = $l10; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l10 = ord($__astroCompiler_M[$t6]);
$t7 = $l10 + 1133248; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 0);
if ($t8) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t9 = $l0 + 56; $t10 = $l9; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 64; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C3777::f3777(unpack('V', $__astroCompiler_M, $t11)[1], ($l9 - (unpack('V', $__astroCompiler_M, $t12)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t13);
$l5 = 1;
break 4;
} while (false);
$l11 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t14 = ($l4 !== 32);
if ($t14) { break 1; }
$l2 = $l11;
continue 3;
} while (false);
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l9;
$t15 = $l10; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l10 = ord($__astroCompiler_M[$t15]);
$t16 = $l10 + 1133248; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
break;
}
$l4 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l2 + $l4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t18 = ($l10 !== 36);
if ($t18) { break 1; }
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$t19 = $l0 + 52; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ($l10 === (unpack('V', $__astroCompiler_M, $t19)[1]));
if ($t20) { break 10; }
$t21 = $l10; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) !== 123);
if ($t22) { break 10; }
do {
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l2 = unpack('V', $__astroCompiler_M, $t24)[1];
$l10 = ($l4 - $l3) & 0xFFFFFFFF;
$t25 = ((((unpack('V', $__astroCompiler_M, $t23)[1]) - $l2) & 0xFFFFFFFF) >= $l10);
if ($t25) { break 1; }
C7213::f7213($l1, $l10);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = unpack('V', $__astroCompiler_M, $t26)[1];
} while (false);
do {
$t27 = ($l10 === 0);
if ($t27) { break 1; }
__copy($__astroCompiler_M, $l2, $l3, $l10);
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = ((unpack('V', $__astroCompiler_M, $t28)[1]) + $l10) & 0xFFFFFFFF;
$t29 = $l1 + 4; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l3 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t31 = $l1 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
$l2 = ($l4 - $l3) & 0xFFFFFFFF;
$t33 = ((((unpack('V', $__astroCompiler_M, $t31)[1]) - $l9) & 0xFFFFFFFF) >= $l2);
if ($t33) { break 1; }
C7213::f7213($l1, $l2);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('V', $__astroCompiler_M, $t34)[1];
} while (false);
do {
$t35 = ($l2 === 0);
if ($t35) { break 1; }
__copy($__astroCompiler_M, $l9, $l3, $l2);
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l2 = ((unpack('V', $__astroCompiler_M, $t36)[1]) + $l2) & 0xFFFFFFFF;
$t37 = $l1 + 4; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l3 = ($l4 + 1) & 0xFFFFFFFF;
do {
$t39 = ($l10 + 4294967204) & 0xFFFFFFFF;
if ($t39 === 0) { break 6; } elseif ($t39 === 1) { break 4; } elseif ($t39 === 2) { break 4; } elseif ($t39 === 3) { break 4; } elseif ($t39 === 4) { break 1; } else { break 3; }
} while (false);
$l5 = $l6;
} while (false);
$t40 = $l0 + 56; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 15; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
C4526::f4526($l0, ord($__astroCompiler_M[$t42]), $l4, ($l2 - $l4) & 0xFFFFFFFF);
break 9;
} while (false);
$t44 = ($l10 === 13);
if ($t44) { break 2; }
} while (false);
do {
$t45 = $l3; if ($t45 < 0 || $t45 + 2 > $__astroCompiler_N) __oob($t45);
$l10 = (ord($__astroCompiler_M[$t45]) | (ord($__astroCompiler_M[$t45 + 1]) << 8));
$t46 = ($l10 !== 48575);
if ($t46) { break 1; }
$t47 = $l0 + 75; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = (ord($__astroCompiler_M[$t47])) & 1;
if ($t48) { break 4; }
} while (false);
$l9 = $l10 >> (8 & 31);
do {
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((((unpack('V', $__astroCompiler_M, $t49)[1]) - $l2) & 0xFFFFFFFF) > 2);
if ($t50) { break 1; }
C7213::f7213($l1, 3);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l2 = unpack('V', $__astroCompiler_M, $t51)[1];
} while (false);
$t52 = $l2 + 2; $t53 = $l9; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l2 + 1; $t55 = $l10; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l2; $t57 = 239; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$l10 = 3;
break 4;
} while (false);
$t58 = $l0 + 52; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = ($l3 === (unpack('V', $__astroCompiler_M, $t58)[1]));
if ($t59) { break 5; }
do {
$t60 = $l3; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = ((ord($__astroCompiler_M[$t60])) !== 10);
if ($t61) { break 1; }
$l4 = $l3;
break 6;
} while (false);
do {
$t62 = $l1 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = ($l2 !== (unpack('V', $__astroCompiler_M, $t62)[1]));
if ($t63) { break 1; }
C7217::f7217($l1);
$t64 = $l1 + 4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l2 = unpack('V', $__astroCompiler_M, $t64)[1];
} while (false);
$t65 = $l2; $t66 = 10; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l1 + 4; $t69 = ((unpack('V', $__astroCompiler_M, $t67)[1]) + 1) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 5;
} while (false);
$t70 = $l0 + 56; $t71 = $l3; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C3794::f3794($l0, $l1, 1, ($l7 + 15) & 0xFFFFFFFF);
$t72 = $l0 + 56; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l10 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = (__s32((($l10 - $l3) & 0xFFFFFFFF)) <= __s32(4294967295));
if ($t73) { break 3; }
$l4 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l3 = $l10;
break 4;
} while (false);
do {
$t74 = $l1 + 8; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((((unpack('V', $__astroCompiler_M, $t74)[1]) - $l2) & 0xFFFFFFFF) > 6);
if ($t75) { break 1; }
C7213::f7213($l1, 7);
$t76 = $l1 + 4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l2 = unpack('V', $__astroCompiler_M, $t76)[1];
} while (false);
$t77 = 0 + 1116882; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l2 + 3; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = 0 + 1116879; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l2; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l10 = 7;
} while (false);
$t83 = $l1 + 4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l1 + 4; $t85 = ((unpack('V', $__astroCompiler_M, $t83)[1]) + $l10) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l3 = ($l4 + 3) & 0xFFFFFFFF;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
C11753::f11753(1116916, 48, 1116964);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l4 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
