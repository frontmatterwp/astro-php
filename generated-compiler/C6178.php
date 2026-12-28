<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6178 {
public static function f6178($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 1;
do {
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = C6110::f6110((((ord($__astroCompiler_M[$t2])) === 31)) ? 0 : (($l0 + 8) & 0xFFFFFFFF));
$l1 = $t3;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
