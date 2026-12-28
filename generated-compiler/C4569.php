<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4569 {
public static function f4569($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$t1 = ($l0 === 108);
if ($t1) { break 1; }
$t2 = ($l0 === 166);
if ($t2) { break 1; }
$l1 = ((int)((((($l0 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l0 + 4294967292) & 0xFFFFFFFF) & 255) < 88)));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
