<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9430 {
public static function f9430($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
C7468::f7468(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C8996::f8996($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
