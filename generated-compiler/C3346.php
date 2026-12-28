<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3346 {
public static function f3346($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = __divu($l1, 3);
do {
do {
$t0 = ($l1 <= 3221225471);
if ($t0) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
do {
$l3 = ($l1 - (__mul32($l3, 3))) & 0xFFFFFFFF;
$t1 = $l3;
if ($t1) { break 1; }
$l1 = 1;
break 2;
} while (false);
do {
$t2 = $l2;
if ($t2) { break 1; }
$l1 = 1;
$l4 = ((($l3 === 1)) ? 2 : 3) | $l4;
break 2;
} while (false);
$l1 = (int)(($l4 !== 4294967292));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
} while (false);
$t3 = $l0 + 4; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
