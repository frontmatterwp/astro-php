<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C625 {
public static function f625($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l0 === $l1);
if ($t0) { break 1; }
$l1 = __divu((($l1 - $l0) & 0xFFFFFFFF), 24);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (($l0 + 4) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C721::f721($l2, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t4 = $l1;
if ($t4) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
