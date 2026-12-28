<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5305 {
public static function f5305($l0, $l1) {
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
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C736::f736(($l0 + 16) & 0xFFFFFFFF, $l1);
$l2 = $t2;
$l3 = __mul64((__shru64($l2, 25)), 72340172838076673);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$l6 = $l5 & (($l2 & 0xFFFFFFFF));
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = (($l0 + $l6) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('P', $__astroCompiler_M, $t6)[1];
$l2 = $l4 ^ $l3;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = (int)(($l2 === 0));
$t7 = $l1;
if ($t7) { break 2; }
$l9 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l5;
$t8 = (((($l0 - (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ($l7 === (unpack('V', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 3; }
$l2 = (__add64($l2, -1)) & $l2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = ((($l4 & ($l4 << (1 & 63))) & -9187201950435737472) === 0);
if ($t10) { break 2; }
} while (false);
$s0 = ($l1) ? 0 : (((($l1) ? 0 : (($l0 - (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF);
return $s0;
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l6 = (($l6 + $l8) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
