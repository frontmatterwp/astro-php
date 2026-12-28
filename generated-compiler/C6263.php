<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6263 {
public static function f6263($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
C6264::f6264($l0, $l1, $l2);
return;
} while (false);
$t2 = $l0 + 28; $t3 = 2; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
