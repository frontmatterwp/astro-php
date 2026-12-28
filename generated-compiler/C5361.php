<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5361 {
public static function f5361($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = ($l1 < 15);
if ($t0) { break 1; }
$t1 = ($l1 <= 536870911);
if ($t1) { break 2; }
$l2 = 0;
break 3;
} while (false);
$l2 = (($l2 < 2)) ? 7 : 3;
$l1 = ((((($l2 > $l1)) ? $l2 : $l1) < 4)) ? 4 : ((($l1 & 8) + 8) & 0xFFFFFFFF);
$l2 = 1;
break 2;
} while (false);
$l2 = 1;
$l1 = (1 << (((32 - (__clz32((((__divu((($l1 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
} while (false);
$t2 = $l0 + 4; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
