<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3687 {
public static function f3687($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t2 = C736::f736(($l0 + 16) & 0xFFFFFFFF, $l1);
$l7 = $t2;
$t3 = $l2 + 4; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; $t6 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l8 = __mul64(((__shru64($l7, 25)) & 127), 72340172838076673);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$l4 = $l3 & (($l7 & 0xFFFFFFFF));
$t8 = $l2 + 8; $t9 = ($l2 + 4) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = (($l1 + $l4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('P', $__astroCompiler_M, $t11)[1];
$l7 = $l9 ^ $l8;
$l7 = (($l7 ^ -1) & (__add64($l7, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = (int)(($l7 === 0));
$t12 = $l0;
if ($t12) { break 2; }
$l6 = ((((((__ctz64($l7)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF) & $l3;
$t13 = C3688::f3688(($l2 + 8) & 0xFFFFFFFF, $l6);
$t14 = $t13;
if ($t14) { break 3; }
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = ((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0);
if ($t15) { break 2; }
} while (false);
$l0 = ($l0) ? 0 : (((($l0) ? 0 : (($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF);
break 3;
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = (($l4 + $l5) & 0xFFFFFFFF) & $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
