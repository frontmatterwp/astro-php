<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11602 {
public static function f11602($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C11587::f11587(($l3 + 8) & 0xFFFFFFFF, $l3, $l1, $l2);
do {
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 === 255);
if ($t1) { break 1; }
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 3);
if ($t3) { break 1; }
C11860::f11860(($l0 + 4) & 0xFFFFFFFF);
} while (false);
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l2 !== 255));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
