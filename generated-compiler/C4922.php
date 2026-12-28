<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4922 {
public static function f4922($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4759::f4759(($l0 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4771::f4771(unpack('V', $__astroCompiler_M, $t0)[1], $l1, $l3);
do {
$t1 = $l1 + 217; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 0);
if ($t2) { break 1; }
C4769::f4769($l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
