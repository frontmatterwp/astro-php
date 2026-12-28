<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6193 {
public static function f6193($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ((($l1 + 4294967264) & 0xFFFFFFFF) < 9);
if ($t1) { break 1; }
$t2 = ((($l1 + 4294967232) & 0xFFFFFFFF) < 6);
if ($t2) { break 2; }
$s0 = 0;
return $s0;
} while (false);
$t3 = C6110::f6110($l0);
$s0 = $t3;
return $s0;
} while (false);
$t4 = C6176::f6176($l0);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
