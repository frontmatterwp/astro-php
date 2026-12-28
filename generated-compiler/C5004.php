<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5004 {
public static function f5004($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C4759::f4759(($l0 + 8) & 0xFFFFFFFF, $l1, 19, 0);
do {
$t2 = $l0 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
C4771::f4771($l3, $l1, $l2);
} while (false);
C5002::f5002(($l0 + 20) & 0xFFFFFFFF, $l1, $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
