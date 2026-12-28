<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5263 {
public static function f5263($l0, $l1, $l2) {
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
$t0 = $l3 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l7 = __mul64(((__shru64($l1, 25)) & 127), 72340172838076673);
$t2 = $l3 + 20; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l2 = $l4 & (($l1 & 0xFFFFFFFF));
$t5 = $l3 + 16; $t6 = ($l3 + 12) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = (($l0 + $l2) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('P', $__astroCompiler_M, $t8)[1];
$l1 = $l8 ^ $l7;
$t9 = $l3 + 24; $t10 = (($l1 ^ -1) & (__add64($l1, -72340172838076673))) & -9187201950435737472; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214($l3, ($l3 + 24) & 0xFFFFFFFF);
$t11 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) !== 1);
if ($t12) { break 2; }
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = (((unpack('V', $__astroCompiler_M, $t13)[1]) + $l2) & 0xFFFFFFFF) & $l4;
$t14 = C5330::f5330(($l3 + 16) & 0xFFFFFFFF, $l6);
$t15 = ($t14 === 0);
if ($t15) { continue 1; }
break;
}
$l0 = ((($l0 - (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t16 = ((($l8 & ($l8 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t16) { break 1; }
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
