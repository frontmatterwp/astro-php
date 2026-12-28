<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6167 {
public static function f6167($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C6135::f6135(((unpack('V', $__astroCompiler_M, $t2)[1]) + 24) & 0xFFFFFFFF, 1160736);
$l0 = $t3;
$t4 = $l0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 6);
if ($t5) { break 1; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
