<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3626 {
public static function f3626($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
C3604::f3604($l0);
$l1 = 0;
do {
$t0 = $l0 + 297; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0])) & 1;
if ($t1) { break 1; }
$t2 = C3601::f3601($l0, 75);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = C3619::f3619(($l2 & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l1 = (int)((($l2 & 256) === 0));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
