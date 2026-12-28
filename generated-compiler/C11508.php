<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11508 {
public static function f11508($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l1; $t2 = 48; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
do {
do {
do {
$t3 = ($l2 === 1);
if ($t3) { break 1; }
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 0;
$t4 = $l1 + 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l7 = ord($__astroCompiler_M[$t4]);
$t5 = ($l7 + 4294967253) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 2; } else { break 3; }
} while (false);
C11779::f11779(1, 1, 1233548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l4; $t7 = 48; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$l6 = 1;
} while (false);
$l8 = 1;
$l9 = 0;
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = $l5;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = $l9;
$l13 = $l14;
do {
$l14 = $l8;
$t8 = ($l2 !== $l14);
if ($t8) { break 1; }
$l11 = $l2;
break 6;
} while (false);
$l9 = 1;
$l8 = ($l14 + 1) & 0xFFFFFFFF;
$t9 = (($l1 + $l14) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l15 = ord($__astroCompiler_M[$t9]);
$t10 = ($l15 === 46);
if ($t10) { continue 1; }
break;
}
$t11 = ($l15 === 101);
if ($t11) { break 3; }
$l5 = 1;
$l14 = $l13;
$l9 = $l12;
$t12 = $l11;
if ($t12) { continue 1; }
$l5 = 0;
$l14 = $l13;
$l9 = $l12;
$t13 = ($l15 === 48);
if ($t13) { continue 1; }
$l16 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l5 = 1;
$l14 = $l13;
$l9 = $l12;
$l10 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(0, 0, 1233532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
do {
do {
do {
do {
$t14 = (($l10 & 1) === 0);
if ($t14) { break 1; }
$l15 = ($l16 + $l3) & 0xFFFFFFFF;
$l9 = (($l11 < $l2)) ? $l11 : $l2;
$l8 = ($l12 & 1) ? $l13 : $l9;
$l13 = ((int)(($l8 > $l16))) & ((int)(($l8 <= $l15)));
$l10 = ($l15 + $l13) & 0xFFFFFFFF;
$t15 = ($l10 >= $l9);
if ($t15) { break 4; }
$t16 = (($l1 + $l10) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) >= 53);
if ($t17) { break 2; }
break 3;
} while (false);
$t18 = $l0 + 8; $t19 = 0; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l0 + 4; $t21 = 1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
return;
} while (false);
$l5 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l15 = (int)(((((((($l3 + $l13) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) >= $l2));
$l9 = $l10;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l9 === 0);
if ($t24) { break 3; }
do {
$t25 = $l15;
if ($t25) { break 1; }
do {
$l12 = ($l5 + $l9) & 0xFFFFFFFF;
$t26 = $l12; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l13 = ord($__astroCompiler_M[$t26]);
$t27 = ($l13 === 46);
if ($t27) { break 1; }
$t28 = ($l13 !== 57);
if ($t28) { break 4; }
$t29 = $l12; $t30 = 48; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
} while (false);
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779(($l9 + 4294967295) & 0xFFFFFFFF, $l2, 1233564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = (((($l1 + $l9) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); $t32 = ($l13 + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
break 2;
} while (false);
$l9 = $l10;
} while (false);
do {
do {
$t33 = ($l9 < $l8);
if ($t33) { break 1; }
$l15 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l12 = (int)(((($l9 + 4294967295) & 0xFFFFFFFF) >= $l2));
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t34 = $l9;
if ($t34) { break 1; }
$l9 = 0;
break 5;
} while (false);
do {
$t35 = $l12;
if ($t35) { break 1; }
$l13 = ($l15 + $l9) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t36 = $l13; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ((ord($__astroCompiler_M[$t36])) + 4294967250) & 0xFFFFFFFF;
if ($t37 === 0) { break 5; } elseif ($t37 === 1) { break 3; } elseif ($t37 === 2) { continue 2; } else { break 3; }
} while (false);
break;
}
C11779::f11779(($l9 + 4294967295) & 0xFFFFFFFF, $l2, 1233580);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l13 = (($l9 > $l2)) ? $l9 : $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t38 = ($l8 !== $l9);
if ($t38) { break 1; }
$l9 = $l8;
break 3;
} while (false);
do {
$t39 = ($l13 === $l9);
if ($t39) { break 1; }
$t40 = (($l1 + $l9) & 0xFFFFFFFF); $t41 = 48; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779($l13, $l2, 1233708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l9;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l10 = (int)(($l14 < $l2));
$t42 = ($l10 === 0);
if ($t42) { break 1; }
$l3 = ($l2 - $l11) & 0xFFFFFFFF;
do {
$t43 = ($l9 === $l11);
if ($t43) { break 1; }
$l14 = 0;
$l13 = ($l2 - $l9) & 0xFFFFFFFF;
$l15 = (($l13 > $l2)) ? 0 : $l13;
$l12 = (($l3 > $l2)) ? 0 : $l3;
$l13 = ($l11 - $l2) & 0xFFFFFFFF;
$l5 = ($l1 + $l11) & 0xFFFFFFFF;
$l16 = ($l1 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t44 = ((($l13 + $l14) & 0xFFFFFFFF) === 0);
if ($t44) { break 2; }
$t45 = ($l12 === $l14);
if ($t45) { break 4; }
$t46 = ($l15 === $l14);
if ($t46) { break 5; }
$t47 = (($l5 + $l14) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = (($l16 + $l14) & 0xFFFFFFFF); $t49 = ord($__astroCompiler_M[$t47]); if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = ($l9 + $l3) & 0xFFFFFFFF;
} while (false);
$t50 = ($l6 === 0);
if ($t50) { break 4; }
$t51 = $l4; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = ((ord($__astroCompiler_M[$t51])) === 48);
if ($t52) { break 3; }
break 6;
} while (false);
C11779::f11779(($l11 + $l14) & 0xFFFFFFFF, $l2, 1233596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(($l9 + $l14) & 0xFFFFFFFF, $l2, 1233612);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = ($l2 < 3);
if ($t53) { break 2; }
$t54 = $l1 + 2; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$t55 = ((ord($__astroCompiler_M[$t54])) === 46);
if ($t55) { break 3; }
$t56 = $l4; $t57 = $l7; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t58 = ($l14 < $l2);
if ($t58) { break 5; }
C11770::f11770(1, $l13, $l2, 1233644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t59 = $l1; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = ((ord($__astroCompiler_M[$t59])) !== 48);
if ($t60) { break 1; }
$t61 = $l4; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) === 46);
if ($t62) { break 1; }
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t63 = ($l14 < $l2);
if ($t63) { break 5; }
C11770::f11770(1, $l13, $l2, 1233676);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t64 = ($l13 <= $l2);
if ($t64) { break 3; }
C11770::f11770(0, $l13, $l2, 1233692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(2, 2, 1233628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t65 = $l1; $t66 = $l7; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = ($l13 <= $l2);
if ($t67) { break 1; }
C11770::f11770(0, $l13, $l2, 1233660);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l1;
$l14 = $l13;
} while (false);
$t68 = $l0 + 4; $t69 = $l14; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0 + 9; $t73 = $l10; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
$t74 = $l0 + 8; $t75 = (int)(($l8 < $l9)); if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
