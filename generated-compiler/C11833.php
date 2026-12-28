<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11833 {
public static function f11833($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = !__ltu64($l8, $l7);
if ($t0) { break 1; }
$t1 = !__ltu64($l8, (__sub64($l7, $l8)));
if ($t1) { break 6; }
do {
$t2 = !__ltu64($l6, (__sub64($l7, $l6)));
if ($t2) { break 1; }
$t3 = !__ltu64((__sub64($l7, ($l6 << (1 & 63)))), ($l8 << (1 & 63)));
if ($t3) { break 6; }
} while (false);
$t4 = !__ltu64($l8, $l6);
if ($t4) { break 9; }
$l8 = __sub64($l6, $l8);
$t5 = __ltu64($l8, (__sub64($l7, $l8)));
if ($t5) { break 9; }
$t6 = ($l3 > $l2);
if ($t6) { break 7; }
$l9 = ($l1 + $l3) & 0xFFFFFFFF;
$t7 = $l3;
if ($t7) { break 2; }
$l10 = 49;
break 3;
} while (false);
$t8 = $l0; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
return;
} while (false);
$l10 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l9 + $l10) & 0xFFFFFFFF;
$t10 = (($l11 + 4294967295) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 57);
if ($t11) { break 2; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t12 = ((($l3 + $l10) & 0xFFFFFFFF) === 0);
if ($t12) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t13 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l5; $t15 = ((ord($__astroCompiler_M[$t13])) + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$l10 = (0 - $l10) & 0xFFFFFFFF;
$t16 = ($l10 === 0);
if ($t16) { break 3; }
__fill($__astroCompiler_M, $l11, 48, $l10);
break 3;
} while (false);
$t17 = $l1; $t18 = 49; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$l10 = 48;
$l11 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t19 = ($l11 === 0);
if ($t19) { break 1; }
__fill($__astroCompiler_M, ($l1 + 1) & 0xFFFFFFFF, 48, $l11);
} while (false);
$l4 = __s16_32((($l4 + 1) & 0xFFFFFFFF) & 65535);
$t20 = (__s32($l4) <= __s32((__s16_32($l5 & 65535))));
if ($t20) { break 1; }
$t21 = ($l3 >= $l2);
if ($t21) { break 1; }
$t22 = $l9; $t23 = $l10; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t24 = ($l3 <= $l2);
if ($t24) { break 4; }
C11770::f11770(0, $l3, $l2, 1279744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = ($l3 <= $l2);
if ($t25) { break 3; }
C11770::f11770(0, $l3, $l2, 1279776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l0; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
return;
} while (false);
C11770::f11770(0, $l3, $l2, 1279760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l0 + 8; $t29 = $l4; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255);
$t30 = $l0 + 4; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
return;
} while (false);
$t34 = $l0; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
