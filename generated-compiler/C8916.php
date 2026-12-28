<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8916 {
public static function f8916($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C7378::f7378($l2, 1204976, 1);
$t1 = $l3 + 12; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = C9689::f9689(($l3 + 12) & 0xFFFFFFFF, $l0, $l1);
$l1 = $t3;
$t4 = $l1;
if ($t4) { break 1; }
$t5 = C7378::f7378($l2, 1204976, 1);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
