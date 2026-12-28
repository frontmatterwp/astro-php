<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11638 {
public static function f11638($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C11803::f11803($l5, $l1, $l2, $l3, $l4);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11639::f11639(($l5 + 68) & 0xFFFFFFFF, $l5);
$t0 = $l5 + 68; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { continue 1; }
break;
}
do {
do {
do {
$t2 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
$t3 = $l5 + 72; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
break 2;
} while (false);
$l4 = $l2;
} while (false);
$t4 = $l0 + 4; $t5 = ($l2 - $l4) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = ($l1 + $l4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
