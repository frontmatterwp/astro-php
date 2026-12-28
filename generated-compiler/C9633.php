<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9633 {
public static function f9633($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l1 < 2)) ? 2 : (($l1 + 4294967294) & 0xFFFFFFFF);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
C9610::f9610($l0);
} while (false);
return;
} while (false);
C9473::f9473(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
