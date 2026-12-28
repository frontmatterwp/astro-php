<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5578 {
public static function f5578($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 71, $l1);
C5921::f5921($l1, $l0);
C5493::f5493($l0, ($l1 + 8) & 0xFFFFFFFF);
C5565::f5565($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
C5431::f5431($l0, $l1);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
