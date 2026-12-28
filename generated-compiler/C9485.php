<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9485 {
public static function f9485($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = ($l0 + 4) & 0xFFFFFFFF;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
C9280::f9280($l1);
C9279::f9279(($l0 + 36) & 0xFFFFFFFF);
return;
} while (false);
C7408::f7408($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
