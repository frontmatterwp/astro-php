<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2750 {
public static function f2750($l0, $l1, $l2) {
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
$l13 = 0;
$l14 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 15; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l4 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = C2615::f2615($l4, ($l3 + 15) & 0xFFFFFFFF);
$l11 = $t2;
$l12 = __mul64((__shru64($l11, 25)), 72340172838076673);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$l6 = $l5 & (($l11 & 0xFFFFFFFF));
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$l8 = 0;
$l9 = $l2 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = (($l7 + $l6) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l13 = unpack('P', $__astroCompiler_M, $t5)[1];
$l14 = $l13 ^ $l12;
$l14 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l14 === 0);
if ($t6) { break 2; }
do {
$l10 = ($l7 - (((((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l5) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = (($l10 + 4294967280) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === $l9);
if ($t8) { break 1; }
$l14 = (__add64($l14, -1)) & $l14;
continue 2;
} while (false);
break;
}
$t9 = $l0 + 4; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l10; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l2 = 255;
break 2;
} while (false);
$t13 = ((($l13 & ($l13 << (1 & 63))) & -9187201950435737472) === 0);
if ($t13) { break 2; }
C1278::f1278($l1, 1, $l4);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l11; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
} while (false);
$t18 = $l0 + 12; $t19 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l6 = (($l6 + $l8) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
