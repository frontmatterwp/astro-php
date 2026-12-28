<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11594 {
public static function f11594($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 43;
do {
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t0 = ($l0 > 74);
if ($t0) { break 1; }
$t1 = $l0 + 1236156; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = ord($__astroCompiler_M[$t1]);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
