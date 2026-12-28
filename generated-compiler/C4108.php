<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4108 {
public static function f4108($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l2 = 1;
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 === 113);
if ($t2) { break 1; }
$t3 = ($l0 !== 124);
if ($t3) { break 2; }
$l2 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
$t4 = $l1 + 12; $t5 = 108; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 8; $t7 = ($l1 + 7) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C11769::f11769(1050335, ($l1 + 8) & 0xFFFFFFFF, 1129808);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
