<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3558 {
public static function f3558($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l10 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l1, $l2);
$l2 = 0;
$t1 = $l4 + 24; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 4; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 28; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = 4;
$l6 = $l3 & 255;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l7 = ord($__astroCompiler_M[$t8]);
$t9 = ($l6 === $l7);
if ($t9) { break 2; }
$t10 = ($l7 < 2);
if ($t10) { break 2; }
$t11 = $l1 + 312; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = unpack('V', $__astroCompiler_M, $t11)[1];
if ($t12) { break 2; }
C3559::f3559(($l4 + 8) & 0xFFFFFFFF, $l1);
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l8 = ord($__astroCompiler_M[$t14]);
do {
$t15 = $l4 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($l2 !== (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 1; }
$t17 = C2393::f2393(($l4 + 16) & 0xFFFFFFFF, $l2, 1);
$t18 = (($t17 & 255) !== 2);
if ($t18) { break 4; }
$t19 = $l4 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
} while (false);
$l9 = ($l5 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = $l9 + 4; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l9; $t24 = $l8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t25 = $l4 + 20; $t26 = $l2; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3553::f3553($l1, $l3, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
$t27 = $l4 + 24; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l4 + 16; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
