<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3621 {
public static function f3621($l0) {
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
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = (($l3 & 256) !== 0);
if ($t1) { break 1; }
$t2 = (((($l3 & 0xFFFFFFFF)) & 255) !== 75);
if ($t2) { break 1; }
C3604::f3604($l0);
$t3 = $l0 + 297; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = (int)((((ord($__astroCompiler_M[$t3])) & 1) === 0));
} while (false);
C3614::f3614($l0, $l1);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
