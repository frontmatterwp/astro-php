<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6209 {
public static function f6209($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C6210::f6210($l0, $l1);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
