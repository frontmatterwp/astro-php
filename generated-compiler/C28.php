<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C28 {
public static function f28($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C29::f29($l0, $l1);
return;
} while (false);
$t2 = $l0; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
