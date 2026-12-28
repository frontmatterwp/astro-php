<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1300 {
public static function f1300($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 16; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l7 = __mul64(((__shru64($l1, 25)) & 127), 72340172838076673);
$t2 = $l3 + 20; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l2 = $l4 & (($l1 & 0xFFFFFFFF));
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = (($l0 + $l2) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('P', $__astroCompiler_M, $t6)[1];
$l1 = $l8 ^ $l7;
$t7 = $l3 + 24; $t8 = (($l1 ^ -1) & (__add64($l1, -72340172838076673))) & -9187201950435737472; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) !== 1);
if ($t10) { break 2; }
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = (((unpack('V', $__astroCompiler_M, $t11)[1]) + $l2) & 0xFFFFFFFF) & $l4;
$t12 = C1301::f1301(($l3 + 16) & 0xFFFFFFFF, $l6);
$t13 = ($t12 === 0);
if ($t13) { continue 1; }
break;
}
$l0 = ((($l0 - (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t14 = ((($l8 & ($l8 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t14) { break 1; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = (($l2 + $l5) & 0xFFFFFFFF) & $l4;
continue 2;
} while (false);
break;
}
$l0 = 0;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
