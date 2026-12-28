<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4919 {
public static function f4919($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = (($l2 & 255) > 3);
if ($t2) { break 1; }
C4760::f4760(($l4 + 12) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l0, 40);
C4760::f4760(($l4 + 12) & 0xFFFFFFFF, $l1);
C4747::f4747($l0, 41);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
