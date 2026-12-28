<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2470 {
public static function f2470($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l2;
$t2 = ($l4 === $l3);
if ($t2) { break 2; }
$l2 = ($l4 + 4) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = C2468::f2468($l1, $l4);
$t6 = $t5 + 12; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (((ord($__astroCompiler_M[$t6])) & 4) === 0);
if ($t7) { continue 1; }
break;
}
} while (false);
return (int)(($l4 !== $l3));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
