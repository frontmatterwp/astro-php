<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3466 {
public static function f3466($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967292) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C3473::f3473($l0, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 24) & 0xFFFFFFFF);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
