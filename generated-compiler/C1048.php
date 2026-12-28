<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1048 {
public static function f1048($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 << (5 & 31)) & 0xFFFFFFFF;
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l0 === $l3);
if ($t2) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l2 + 4; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + $l4) & 0xFFFFFFFF;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t6 = (($l6 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (((unpack('V', $__astroCompiler_M, $t6)[1]) & (unpack('V', $__astroCompiler_M, $t7)[1])) !== 4294967295);
if ($t8) { continue 1; }
break;
}
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 8; $t11 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
