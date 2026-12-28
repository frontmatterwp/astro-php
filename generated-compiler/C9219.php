<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9219 {
public static function f9219($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 4;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 > 4);
if ($t1) { break 1; }
$t2 = ($l2 === 2);
if ($t2) { break 2; }
break 3;
} while (false);
C7468::f7468(($l0 + 4) & 0xFFFFFFFF);
$l1 = 12;
} while (false);
C7468::f7468(($l0 + $l1) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
