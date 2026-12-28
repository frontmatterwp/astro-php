<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C719 {
public static function f719($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 4294967268) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ((($l2 + 28) & 0xFFFFFFFF) !== $l3);
if ($t2) { break 1; }
$s0 = 255;
return $s0;
} while (false);
$t3 = $l0 + 4; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
$l5 = ($l2 + 4294967268) & 0xFFFFFFFF;
$l2 = $l5;
$t6 = ($l4 !== 30);
if ($t6) { continue 1; }
break;
}
$t7 = (($l5 + 29) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
return ord($__astroCompiler_M[$t7]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
