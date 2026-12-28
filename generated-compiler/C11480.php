<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11480 {
public static function f11480($l0, $l1) {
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
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l9 = -1.0;
do {
do {
do {
do {
$t0 = C11454::f11454($l1);
$t1 = (($t0 & 255) + 4294967253) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l9 = 1.0;
$l4 = 0;
break 3;
} while (false);
$l9 = 1.0;
} while (false);
$l4 = 1;
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 1) & 0xFFFFFFFF;
$t4 = $l1 + 20; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} while (false);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$l10 = 0.0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = C11454::f11454($l1);
$l6 = (($t7 + 4294967248) & 0xFFFFFFFF) & 255;
$t8 = ($l6 > 9);
if ($t8) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t9 = $l1 + 20; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l10 = ($l10 * (10.0)) + ((float)$l6);
$t11 = ($l3 < $l5);
if ($t11) { continue 1; }
break;
}
} while (false);
$l7 = 1;
$l11 = 0.0;
do {
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t12 = ($l6 >= $l5);
if ($t12) { break 1; }
$t13 = C11454::f11454($l1);
$t14 = (($t13 & 255) !== 46);
if ($t14) { break 1; }
$l7 = 1;
$t15 = C11452::f11452($l1, 1);
$t16 = (((($t15 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t16) { break 1; }
$t17 = $l1 + 20; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l11 = 0.0;
$l12 = 0.1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t19 = C11454::f11454($l1);
$l6 = (($t19 + 4294967248) & 0xFFFFFFFF) & 255;
$t20 = ($l6 <= 9);
if ($t20) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t21 = $l1 + 20; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l11 = $l11 + ($l12 * ((float)$l6));
$t23 = ($l5 === $l3);
if ($t23) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l12 = $l12 * (0.1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = 0;
} while (false);
$l11 = $l9 * ($l10 + $l11);
do {
do {
do {
do {
do {
do {
do {
$t24 = ($l6 >= $l5);
if ($t24) { break 1; }
$t25 = C11454::f11454($l1);
$t26 = ((($t25 | 32) & 255) !== 101);
if ($t26) { break 1; }
do {
$t27 = C11452::f11452($l1, 1);
$t28 = (((($t27 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t28) { break 1; }
$t29 = ((($l3 + 2) & 0xFFFFFFFF) >= $l5);
if ($t29) { break 2; }
do {
$t30 = C11452::f11452($l1, 1);
$t31 = (($t30 & 255) + 4294967253) & 0xFFFFFFFF;
if ($t31 === 0) { break 1; } elseif ($t31 === 1) { break 3; } elseif ($t31 === 2) { break 1; } else { break 3; }
} while (false);
$t32 = C11452::f11452($l1, 2);
$t33 = (((($t32 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t33) { break 1; }
$t34 = ($l7 === 0);
if ($t34) { break 3; }
break 4;
} while (false);
$t35 = $l1 + 20; $t36 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l10 = -1.0;
$l12 = 1.0;
do {
do {
do {
$t37 = C11454::f11454($l1);
$t38 = (($t37 & 255) + 4294967253) & 0xFFFFFFFF;
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 3; } elseif ($t38 === 2) { break 2; } else { break 3; }
} while (false);
$l10 = 1.0;
} while (false);
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t39 = $l1 + 20; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l12 = $l10;
} while (false);
$l10 = 0.0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t41 = C11454::f11454($l1);
$l3 = (($t41 + 4294967248) & 0xFFFFFFFF) & 255;
$t42 = ($l3 > 9);
if ($t42) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t43 = $l1 + 20; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l10 = ($l10 * (10.0)) + ((float)$l3);
$t45 = ($l6 < $l5);
if ($t45) { continue 1; }
break;
}
} while (false);
$t46 = C11693::f11693(10.0, $l12 * $l10);
$l11 = $l11 * $t46;
$l7 = 0;
break 4;
} while (false);
$t47 = $l7;
if ($t47) { break 2; }
} while (false);
$l7 = 0;
$l6 = $l3;
break 2;
} while (false);
$l7 = 1;
$t48 = (((int)(($l11 >= (2147483647.0)))) === 0);
if ($t48) { break 2; }
$l8 = 2147483647;
break 3;
} while (false);
break 3;
} while (false);
do {
$t49 = (((int)(($l11 <= (-2147483648.0)))) === 0);
if ($t49) { break 1; }
$l8 = 2147483648;
break 2;
} while (false);
do {
do {
$l10 = __fmin((__fmax($l11, (-2147483648.0))), (2147483647.0));
$t50 = (((int)(((abs($l10)) < (2147483648.0)))) === 0);
if ($t50) { break 1; }
$l6 = __trunc_s32($l10);
break 2;
} while (false);
$l6 = 2147483648;
} while (false);
$l8 = (($l11 != $l11)) ? 0 : $l6;
} while (false);
$l6 = $l3;
} while (false);
do {
do {
$t51 = ($l6 >= $l5);
if ($t51) { break 1; }
$t52 = C11454::f11454($l1);
$t53 = (($t52 & 255) !== 37);
if ($t53) { break 1; }
$t54 = $l0 + 16; $t55 = $l4; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l0 + 8; $t57 = $l8; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 4; $t59 = $l7; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0; $t61 = 10; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 20; $t63 = ($l6 + 1) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 12; $t65 = __f32((__fdiv($l11, (100.0)))); if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
__stb($__astroCompiler_M, $t64, pack('g', $t65));
break 2;
} while (false);
$l13 = __f32($l11);
do {
$t66 = C11482::f11482($l1);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = $l0 + 12; $t69 = $l13; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
__stb($__astroCompiler_M, $t68, pack('g', $t69));
$t70 = $l0 + 16; $t71 = $l4; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$t72 = $l0 + 8; $t73 = $l8; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0 + 4; $t75 = $l7; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = 9; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
break 2;
} while (false);
C11483::f11483(($l2 + 8) & 0xFFFFFFFF, $l1);
$t78 = $l2 + 8; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$l14 = unpack('P', $__astroCompiler_M, $t78)[1];
$t79 = $l0 + 16; $t80 = $l13; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
__stb($__astroCompiler_M, $t79, pack('g', $t80));
$t81 = $l0 + 20; $t82 = $l4; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 8; $t84 = $l14; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0 + 4; $t86 = $l8; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0; $t88 = $l7; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
