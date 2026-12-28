<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11786 {
public static function f11786($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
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
$l13 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = $l1 & 63;
$l1 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 1265408; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8));
$l5 = $l4 >> (11 & 31);
do {
$t3 = $l1 + 1265410; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$l1 = ((ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8))) & 2047;
$l6 = $l4 & 2047;
$t4 = ((($l1 - $l6) & 0xFFFFFFFF) === 0);
if ($t4) { break 1; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = ($l6 - $l1) & 0xFFFFFFFF;
$l1 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l6 + $l1) & 0xFFFFFFFF;
$t5 = ($l4 === 1308);
if ($t5) { break 4; }
$t6 = ($l2 === $l1);
if ($t6) { break 2; }
$t7 = ($l1 === 768);
if ($t7) { break 3; }
do {
$t8 = (($l7 + $l1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l9 = ord($__astroCompiler_M[$t8]);
$t9 = (($l4 + 1265538) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l4 = ord($__astroCompiler_M[$t9]);
$t10 = ($l9 !== ($l4 & 255));
if ($t10) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t11 = ((($l8 + $l1) & 0xFFFFFFFF) === 0);
if ($t11) { break 5; }
continue 2;
} while (false);
break;
}
$l5 = ($l5 - ((int)(($l9 < ($l4 & 255))))) & 0xFFFFFFFF;
break 3;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
C11779::f11779(768, 768, 1266848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l0 + 7) & 0xFFFFFFFF;
$l2 = ($l4 + $l5) & 0xFFFFFFFF;
$l10 = $l3;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t12 = ((($l1 + 1) & 0xFFFFFFFF) >= 769);
if ($t12) { break 1; }
$t13 = (((($l4 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l12 = __add64(((ord($__astroCompiler_M[$t13])) << ($l10 & 63)), $l11);
$l11 = __divu64($l12, 10);
$l13 = __add64($l12, (__mul64($l11, -10)));
$t14 = ((($l5 + $l1) & 0xFFFFFFFF) < 768);
if ($t14) { break 2; }
$t15 = ($l13 === 0);
if ($t15) { break 3; }
$t16 = $l0 + 776; $t17 = 1; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
break 3;
} while (false);
C11779::f11779($l1, 768, 1258048);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = (((($l2 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t19 = $l13; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t20 = ($l1 !== 4294967295);
if ($t20) { continue 1; }
break;
}
do {
$t21 = __ltu64($l12, 10);
if ($t21) { break 1; }
$l1 = ($l5 + 7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = $l11;
$l11 = __divu64($l12, 10);
$l13 = __add64($l12, (__mul64($l11, -10)));
do {
do {
$t22 = ((($l1 + 4294967288) & 0xFFFFFFFF) < 768);
if ($t22) { break 1; }
$t23 = ($l13 === 0);
if ($t23) { break 2; }
$t24 = $l0 + 776; $t25 = 1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
break 2;
} while (false);
$t26 = (($l0 + $l1) & 0xFFFFFFFF); $t27 = $l13; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t28 = !__ltu64($l12, 10);
if ($t28) { continue 1; }
break;
}
} while (false);
$t29 = $l0 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + $l5) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + $l5) & 0xFFFFFFFF;
$l1 = (($l5 < 768)) ? $l5 : 768;
$t33 = $l0; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = ($l5 === 0);
if ($t35) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t36 = ($l1 > 768);
if ($t36) { break 1; }
$t37 = (((($l0 + $l1) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) === 0);
if ($t38) { break 2; }
break 4;
} while (false);
C11779::f11779(($l1 + 4294967295) & 0xFFFFFFFF, 768, 1258032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t39 = $l0; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1;
if ($t41) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
