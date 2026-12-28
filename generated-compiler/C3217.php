<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3217 {
public static function f3217($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
C3171::f3171($l0);
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 40; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C157::f157(unpack('V', $__astroCompiler_M, $t2)[1], $l1, unpack('V', $__astroCompiler_M, $t3)[1]);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
