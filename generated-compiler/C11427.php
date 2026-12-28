<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11427 {
public static function f11427($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t1 = (($l2 > $l1)) ? 0 : $l2;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 2; } else { break 3; }
} while (false);
C11425::f11425($l0);
return;
} while (false);
C11428::f11428(($l0 + 4) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
