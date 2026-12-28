<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10896 {
public static function f10896($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$l3 = ($l1 + 4294967248) & 0xFFFFFFFF;
$t0 = (($l3 & 255) < 10);
if ($t0) { break 1; }
do {
$t1 = (((($l1 + 4294967199) & 0xFFFFFFFF) & 255) < 6);
if ($t1) { break 1; }
$l3 = ($l1 + 4294967241) & 0xFFFFFFFF;
$l2 = (int)((((($l1 + 4294967225) & 0xFFFFFFFF) & 255) < 250));
break 2;
} while (false);
$l3 = ($l1 + 4294967209) & 0xFFFFFFFF;
} while (false);
$t2 = $l0 + 1; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l0; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
