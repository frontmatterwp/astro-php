<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2523 {
public static function f2523($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
$t2 = C2030::f2030($l0);
C2524::f2524($t2, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
