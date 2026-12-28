<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4152 {
public static function f4152($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 !== 93);
if ($t2) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
do {
$t3 = ($l0 === 120);
if ($t3) { break 1; }
$t4 = ($l0 === 127);
if ($t4) { break 2; }
$t5 = $l1 + 12; $t6 = 108; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; $t8 = ($l1 + 7) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C11769::f11769(1050272, ($l1 + 8) & 0xFFFFFFFF, 1129824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
break 2;
} while (false);
$l0 = 2;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
