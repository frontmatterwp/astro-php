<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9119 {
public static function f9119($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
C9427::f9427(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9414::f9414($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
