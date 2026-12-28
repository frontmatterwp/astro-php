<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1339 {
public static function f1339($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C1337::f1337($l0);
C1215::f1215($l0, $l2, $l3);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
