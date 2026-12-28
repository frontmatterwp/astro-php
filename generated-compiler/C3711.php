<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3711 {
public static function f3711($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$l2 = (($l1 >> (3 & 31)) + ((int)((($l1 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l0 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$t3 = $l0; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l0; $t5 = __add64(((__shru64(($l4 ^ -1), 7)) & 72340172838076673), ($l4 | 9187201950435737471)); if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = ($l1 < 8);
if ($t6) { break 1; }
$t7 = $l3; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = (($l3 + $l1) & 0xFFFFFFFF); $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
return;
} while (false);
do {
$t10 = ($l1 === 0);
if ($t10) { break 1; }
__copy($__astroCompiler_M, ($l3 + 8) & 0xFFFFFFFF, $l3, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
