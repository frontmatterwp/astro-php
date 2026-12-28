<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4145 {
public static function f4145($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3612::f3612($l1, $l0);
C3604::f3604($l0);
$l2 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 === 130);
if ($t1) { break 1; }
$t2 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t2) { break 1; }
$t3 = C4612::f4612($l0);
$l2 = $t3;
} while (false);
C3614::f3614($l0, $l1);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
