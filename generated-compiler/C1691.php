<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1691 {
public static function f1691($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3263::f3263(($l0 + 852) & 0xFFFFFFFF, $l0, $l0);
do {
$t0 = $l0 + 644; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 680; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 80; $t4 = 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
