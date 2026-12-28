<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5956 {
public static function f5956($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l17 = 0;
$l7 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l4 < 16);
if ($t0) { break 1; }
$l8 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l1 + 24) & 0xFFFFFFFF;
$l10 = 1;
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l11 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = $l7 + 44; $t5 = $l9; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l7 + 40; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = $l6;
if ($t8) { break 1; }
$l10 = 1;
break 4;
} while (false);
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l12 = unpack('V', $__astroCompiler_M, $t9)[1];
$l13 = (($l12 > $l6)) ? $l12 : $l6;
$l14 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l17 = unpack('P', $__astroCompiler_M, $t10)[1];
$l10 = 0;
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t11) { break 8; }
do {
$t12 = C5950::f5950(($l7 + 40) & 0xFFFFFFFF);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
C799::f799(($l7 + 16) & 0xFFFFFFFF, $l2, $l3, $l4, 1153972);
$t14 = $l7 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l7 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C5951::f5951(($l7 + 8) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l7 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (((unpack('V', $__astroCompiler_M, $t16)[1]) & 1) === 0);
if ($t17) { break 9; }
$t18 = $l7 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l2 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + $l2) & 0xFFFFFFFF;
$t19 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t19) { break 9; }
} while (false);
$l1 = ($l2 + $l8) & 0xFFFFFFFF;
$t20 = ($l1 >= $l4);
if ($t20) { break 6; }
$l9 = $l6;
do {
$t21 = (($l3 + $l1) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = (((__shru64($l17, (ord($__astroCompiler_M[$t21])))) & 1) === 0);
if ($t22) { break 1; }
$l15 = ($l3 + $l2) & 0xFFFFFFFF;
$l9 = $l2 ^ 4294967295;
$l1 = $l12;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t23 = ($l13 !== $l1);
if ($t23) { break 1; }
$l1 = $l14;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l1 === 4294967295);
if ($t24) { break 14; }
$t25 = ($l14 >= $l6);
if ($t25) { break 3; }
$l9 = ($l2 + $l1) & 0xFFFFFFFF;
$t26 = ($l9 >= $l4);
if ($t26) { break 2; }
$l9 = ($l15 + $l1) & 0xFFFFFFFF;
$l16 = ($l5 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t27 = $l16; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = $l9; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t27])) === (ord($__astroCompiler_M[$t28])));
if ($t29) { continue 1; }
break;
}
$l9 = $l11;
break 6;
} while (false);
C11779::f11779($l9, $l4, 1154036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l6, 1154020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = ((($l2 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t30) { break 2; }
do {
$t31 = (($l5 + $l1) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = (($l15 + $l1) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t31])) !== (ord($__astroCompiler_M[$t32])));
if ($t33) { break 1; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l2 = (0 - $l9) & 0xFFFFFFFF;
continue 3;
} while (false);
$l1 = ($l12 + $l2) & 0xFFFFFFFF;
C11779::f11779((($l4 > $l1)) ? $l4 : $l1, $l4, 1154004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l9 + $l2) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5945::f5945($l7, ($l1 + 40) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t34 = $l7 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l2 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l10 = unpack('V', $__astroCompiler_M, $t35)[1];
break 7;
} while (false);
$t36 = $l7 + 44; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l7 + 40; $t39 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l6;
if ($t40) { break 2; }
} while (false);
$l2 = 0;
break 5;
} while (false);
$l14 = ($l6 - $l11) & 0xFFFFFFFF;
$t41 = $l1 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l16 = unpack('V', $__astroCompiler_M, $t41)[1];
$l12 = (1 - $l16) & 0xFFFFFFFF;
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$l17 = unpack('P', $__astroCompiler_M, $t42)[1];
$l10 = 0;
$l2 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t43 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t43) { break 4; }
do {
do {
$t44 = C5950::f5950(($l7 + 40) & 0xFFFFFFFF);
$t45 = $t44;
if ($t45) { break 1; }
$l13 = (($l16 > $l10)) ? $l16 : $l10;
break 2;
} while (false);
C799::f799(($l7 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, 1154052);
$t46 = $l7 + 32; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l7 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C5951::f5951(($l7 + 24) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t46)[1], unpack('V', $__astroCompiler_M, $t47)[1]);
$t48 = $l7 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = (((unpack('V', $__astroCompiler_M, $t48)[1]) & 1) === 0);
if ($t49) { break 5; }
$l10 = 0;
$l13 = $l16;
$t50 = $l7 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = ((unpack('V', $__astroCompiler_M, $t50)[1]) + $l2) & 0xFFFFFFFF;
$t51 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t51) { break 9; }
} while (false);
do {
$l1 = ($l2 + $l8) & 0xFFFFFFFF;
$t52 = ($l1 < $l4);
if ($t52) { break 1; }
C11779::f11779($l1, $l4, 1154068);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t53 = (($l3 + $l1) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$t54 = (((__shru64($l17, (ord($__astroCompiler_M[$t53])))) & 1) === 0);
if ($t54) { break 1; }
$l15 = (($l13 > $l6)) ? $l13 : $l6;
$l9 = ($l3 + $l2) & 0xFFFFFFFF;
$l1 = $l13;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t55 = ($l15 !== $l1);
if ($t55) { break 1; }
$l1 = $l16;
break 3;
} while (false);
$t56 = ((($l2 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t56) { break 6; }
$t57 = (($l5 + $l1) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = (($l9 + $l1) & 0xFFFFFFFF); if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$t59 = ((ord($__astroCompiler_M[$t57])) !== (ord($__astroCompiler_M[$t58])));
if ($t59) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t60 = ($l1 <= $l10);
if ($t60) { break 3; }
$t61 = ($l1 >= $l6);
if ($t61) { break 9; }
$l15 = ($l2 + $l1) & 0xFFFFFFFF;
$t62 = ($l15 >= $l4);
if ($t62) { break 2; }
do {
$t63 = (($l5 + $l1) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = (($l9 + $l1) & 0xFFFFFFFF); if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t63])) !== (ord($__astroCompiler_M[$t64])));
if ($t65) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = $l14;
$l1 = $l11;
break 4;
} while (false);
C11779::f11779($l15, $l4, 1154116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = ($l10 >= $l6);
if ($t66) { break 7; }
do {
$l9 = ($l2 + $l10) & 0xFFFFFFFF;
$t67 = ($l9 >= $l4);
if ($t67) { break 1; }
$l15 = ($l5 + $l10) & 0xFFFFFFFF;
$l10 = $l14;
$l1 = $l11;
$t68 = $l15; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$t69 = (($l3 + $l9) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = ((ord($__astroCompiler_M[$t68])) === (ord($__astroCompiler_M[$t69])));
if ($t70) { break 11; }
break 3;
} while (false);
C11779::f11779($l9, $l4, 1154148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l12 + $l1) & 0xFFFFFFFF;
$l10 = 0;
} while (false);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
continue 3;
} while (false);
$l2 = ($l2 + $l6) & 0xFFFFFFFF;
$l10 = 0;
continue 2;
} while (false);
break;
}
$l1 = ($l13 + $l2) & 0xFFFFFFFF;
C11779::f11779((($l4 > $l1)) ? $l4 : $l1, $l4, 1154084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l6, 1154100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l10, $l6, 1154132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
break 4;
} while (false);
C11779::f11779($l1, $l4, 1153988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1;
break 2;
} while (false);
} while (false);
$t71 = $l0; $t72 = $l10; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 4; $t74 = $l2; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$__astroCompiler_G0 = ($l7 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
