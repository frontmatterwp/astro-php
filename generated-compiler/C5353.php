<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5353 {
public static function f5353($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 > $l2);
if ($t1) { break 1; }
C5354::f5354($l0, $l1);
return;
} while (false);
C5355::f5355($l0, ($l1 - $l2) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
