<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3283 {
public static function f3283($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0 + 400; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
do {
$t2 = $l0 + 402; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
$t4 = C2881::f2881($l2);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
C3303::f3303($l0, $l1, $l2);
} while (false);
$t6 = $l0 + 403; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 2; }
} while (false);
return;
} while (false);
C3304::f3304(($l0 + 376) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
