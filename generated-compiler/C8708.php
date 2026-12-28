<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8708 {
public static function f8708($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C7413::f7413($l0, $l1, $l2);
return;
} while (false);
C8874::f8874($l0, $l2, 1206194, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
