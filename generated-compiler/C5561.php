<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5561 {
public static function f5561($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 0);
if ($t2) { break 1; }
C5426::f5426($l0, 170, $l2);
C5561::f5561($l0, ($l2 + 8) & 0xFFFFFFFF);
C5438::f5438($l0, ($l2 + 16) & 0xFFFFFFFF);
C5445::f5445($l0);
return;
} while (false);
C5438::f5438($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
