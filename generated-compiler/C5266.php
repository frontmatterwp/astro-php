<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5266 {
public static function f5266($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = __mul64((__shru64($l1, 25)), 72340172838076673);
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = $l5 & (($l1 & 0xFFFFFFFF));
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = (($l0 + $l6) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('P', $__astroCompiler_M, $t3)[1];
$l1 = $l4 ^ $l3;
$l1 = (($l1 ^ -1) & (__add64($l1, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = (int)(($l1 === 0));
$t4 = $l2;
if ($t4) { break 2; }
$l9 = ((((((__ctz64($l1)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l5;
$t5 = (((($l0 + (__mul32(((0 - $l9) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l7 === (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 3; }
$l1 = (__add64($l1, -1)) & $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = ((($l4 & ($l4 << (1 & 63))) & -9187201950435737472) === 0);
if ($t7) { break 2; }
} while (false);
$s0 = ($l2) ? 0 : (($l0 + (__mul32(((0 - $l9) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF);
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
