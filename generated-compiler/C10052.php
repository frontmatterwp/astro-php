<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10052 {
public static function f10052($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0.0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = (((int)(($l2 >= (0.0)))) === 0);
if ($t1) { break 1; }
$t2 = (((int)(($l2 <= (255.0)))) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = (((int)(($l2 >= (0.0)))) === 0);
if ($t4) { break 1; }
$t5 = (((int)(($l2 <= (255.0)))) === 0);
if ($t5) { break 1; }
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('g', $__astroCompiler_M, $t6)[1];
$t7 = (((int)(($l2 >= (0.0)))) === 0);
if ($t7) { break 1; }
$l1 = (int)(($l2 <= (255.0)));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
