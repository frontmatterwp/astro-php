<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5245 {
public static function f5245($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
do {
do {
do {
$t0 = ($l1 <= 1073741823);
if ($t0) { break 1; }
$l1 = 1;
$l3 = 8;
$l4 = 0;
$l5 = 4;
break 2;
} while (false);
$l3 = 4;
$l1 = 0;
$l4 = (int)(($l2 > 2147483644));
$l6 = ($l4) ? 0 : 4;
do {
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l2 = $l6;
$l1 = 1;
break 3;
} while (false);
$l5 = 8;
$l4 = $l2;
$l2 = $l6;
} while (false);
$t2 = (($l0 + $l5) & 0xFFFFFFFF); $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} while (false);
$t4 = (($l0 + $l3) & 0xFFFFFFFF); $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
