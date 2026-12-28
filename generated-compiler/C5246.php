<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5246 {
public static function f5246($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = ($l1 === 1);
if ($t0) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l2 = ($l2 - ((int)(($l2 !== 0)))) & 0xFFFFFFFF;
$l1 = ($l2 ^ 4294967295) >> (31 & 31);
$l2 = (1 << (((32 - (__clz32($l2))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
} while (false);
$t1 = $l0 + 4; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
