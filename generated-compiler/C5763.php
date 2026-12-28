<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5763 {
public static function f5763($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t1 = ($l1 < $l2);
if ($t1) { break 1; }
do {
$t2 = $l0 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l1 <= (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
C5809::f5809($l0, $l1);
} while (false);
return;
} while (false);
C11812::f11812(1148456, 17, 1149512);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
