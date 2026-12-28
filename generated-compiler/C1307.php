<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1307 {
public static function f1307($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = $l4 & (($l1 & 0xFFFFFFFF));
$l8 = __mul64(((__shru64($l1, 25)) & 127), 72340172838076673);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = (($l0 + $l5) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('P', $__astroCompiler_M, $t2)[1];
$l1 = $l9 ^ $l8;
$t3 = $l3 + 8; $t4 = (($l1 ^ -1) & (__add64($l1, -72340172838076673))) & -9187201950435737472; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214($l3, ($l3 + 8) & 0xFFFFFFFF);
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 1);
if ($t6) { break 2; }
$t7 = $l3 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = ((($l0 - ((((((unpack('V', $__astroCompiler_M, $t7)[1]) + $l5) & 0xFFFFFFFF) & $l4) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== $l2);
if ($t9) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$t10 = ((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t10) { break 1; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l5 = (($l6 + $l5) & 0xFFFFFFFF) & $l4;
continue 2;
} while (false);
break;
}
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
