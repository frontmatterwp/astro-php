<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3754 {
public static function f3754($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = __divu((((unpack('V', $__astroCompiler_M, $t3)[1]) - $l3) & 0xFFFFFFFF), 96);
$t4 = ($l2 === 0);
if ($t4) { break 2; }
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = ((__divu((((unpack('V', $__astroCompiler_M, $t5)[1]) - $l2) & 0xFFFFFFFF), 96)) + $l3) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t6 = $l2;
if ($t6) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = __divu((((unpack('V', $__astroCompiler_M, $t7)[1]) - $l2) & 0xFFFFFFFF), 96);
} while (false);
$t8 = $l0 + 8; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = 4294967296; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
