<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11452 {
public static function f11452($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + $l1) & 0xFFFFFFFF;
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 >= $l2);
if ($t2) { break 1; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + $l1) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$s0 = ord($__astroCompiler_M[$t4]);
return $s0;
} while (false);
C11779::f11779($l1, $l2, 1228312);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
