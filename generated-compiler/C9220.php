<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9220 {
public static function f9220($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C9219::f9219($l0);
C9218::f9218(($l0 + 20) & 0xFFFFFFFF);
return;
} while (false);
C9006::f9006(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
