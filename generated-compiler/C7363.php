<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7363 {
public static function f7363($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = __mul64($l1, 24);
$l1 = ($l2 & 0xFFFFFFFF);
do {
do {
do {
$t0 = ((((__shru64($l2, 32)) & 0xFFFFFFFF)) === 0);
if ($t0) { break 1; }
$l3 = 1;
$l4 = 8;
$l5 = 0;
$l6 = 4;
break 2;
} while (false);
$l4 = 4;
$l3 = 0;
$l5 = (int)(($l1 > 2147483644));
$l7 = ($l5) ? 0 : 4;
do {
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l1 = $l7;
$l3 = 1;
break 3;
} while (false);
$l6 = 8;
$l5 = $l1;
$l1 = $l7;
} while (false);
$t2 = (($l0 + $l6) & 0xFFFFFFFF); $t3 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} while (false);
$t4 = (($l0 + $l4) & 0xFFFFFFFF); $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
