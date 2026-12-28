<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7296 {
public static function f7296($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3;
$l3 = (int)(($l3 > 4));
$l4 = ($l3) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $t2;
$t3 = ($l1 < $l4);
if ($t3) { break 1; }
C11779::f11779($l1, $l4, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return ((($l3) ? (unpack('V', $__astroCompiler_M, $t4)[1]) : $l0) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
