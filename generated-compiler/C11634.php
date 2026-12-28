<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11634 {
public static function f11634($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = __import_wasi_snapshot_preview1_random_get($l1, $l2);
$l2 = $t0;
$t1 = $l0 + 2; $t2 = $l2; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l0; $t4 = (int)(($l2 !== 0)); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
