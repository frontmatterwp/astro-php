<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3397 {
public static function f3397($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = __mul64(((__shru64($l1, 25)) & 127), 72340172838076673);
$t4 = $l4 + 20; $t5 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$l3 = $l2 & (($l1 & 0xFFFFFFFF));
$t7 = $l4 + 16; $t8 = ($l4 + 8) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = (($l0 + $l3) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('P', $__astroCompiler_M, $t10)[1];
$l1 = $l8 ^ $l7;
$t11 = $l4 + 24; $t12 = (($l1 ^ -1) & (__add64($l1, -72340172838076673))) & -9187201950435737472; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214($l4, ($l4 + 24) & 0xFFFFFFFF);
$t13 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) !== 1);
if ($t14) { break 2; }
$t15 = $l4 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = (((unpack('V', $__astroCompiler_M, $t15)[1]) + $l3) & 0xFFFFFFFF) & $l2;
$t16 = C3399::f3399(($l4 + 16) & 0xFFFFFFFF, $l6);
$t17 = ($t16 === 0);
if ($t17) { continue 1; }
break;
}
$l0 = ($l0 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 28))) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t18 = ((($l8 & ($l8 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t18) { break 1; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l3 = (($l3 + $l5) & 0xFFFFFFFF) & $l2;
continue 2;
} while (false);
break;
}
$l0 = 0;
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
