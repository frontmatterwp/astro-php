<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9427 {
public static function f9427($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l1 > 54)) ? (($l1 + 4294967241) & 0xFFFFFFFF) : 1;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
C9022::f9022(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9296::f9296(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9296::f9296($l0);
C9296::f9296(($l0 + 8) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
