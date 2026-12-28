<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4566 {
public static function f4566($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$l1 = ($l0 + 4294967194) & 0xFFFFFFFF;
$t1 = ($l1 > 7);
if ($t1) { break 1; }
$t2 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 193;
if ($t2) { break 2; }
} while (false);
$t3 = ($l0 === 143);
if ($t3) { break 1; }
$l1 = (int)(($l0 === 166));
$t4 = $l1;
if ($t4) { break 1; }
$s0 = $l1 | (((int)((((($l0 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l0 + 4294967292) & 0xFFFFFFFF) & 255) < 88))));
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
