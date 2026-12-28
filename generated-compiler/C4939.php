<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4939 {
public static function f4939($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4938::f4938(($l0 + 8) & 0xFFFFFFFF, $l1, $l0);
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C4867::f4867($l1);
C4940::f4940(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
