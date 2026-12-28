<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1295 {
public static function f1295($l0, $l1, $l2, $l3) {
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
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = $l5 & (($l2 & 0xFFFFFFFF));
$l10 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = (($l7 + $l6) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l11 = unpack('P', $__astroCompiler_M, $t2)[1];
$l2 = $l11 ^ $l10;
$t3 = $l4 + 8; $t4 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214($l4, ($l4 + 8) & 0xFFFFFFFF);
$t5 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 1);
if ($t6) { break 2; }
$t7 = $l4 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = ($l7 - ((((((unpack('V', $__astroCompiler_M, $t7)[1]) + $l6) & 0xFFFFFFFF) & $l5) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = (($l9 + 4294967292) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== $l3);
if ($t9) { continue 1; }
break;
}
$t10 = $l0 + 4; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l9; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 3;
} while (false);
do {
$t14 = ((($l11 & ($l11 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t14) { break 1; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l6 = (($l8 + $l6) & 0xFFFFFFFF) & $l5;
continue 2;
} while (false);
break;
}
$t15 = $l0; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
