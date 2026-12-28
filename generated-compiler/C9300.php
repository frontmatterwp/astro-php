<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9300 {
public static function f9300($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 1; } else { break 2; }
} while (false);
C8980::f8980(($l0 + 8) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C7468::f7468(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C8980::f8980(($l0 + 8) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
