<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3617 {
public static function f3617($l0) {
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
C3618::f3618($l0, 39);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = (($l3 & 256) !== 0);
if ($t1) { break 1; }
$t2 = C3619::f3619(($l3 & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
C3604::f3604($l0);
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = (int)(((ord($__astroCompiler_M[$t4])) === 148));
} while (false);
C3614::f3614($l0, $l1);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
