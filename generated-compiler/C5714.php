<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5714 {
public static function f5714($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 20);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$l2 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l3 = ($l0 + $l2) & 0xFFFFFFFF;
$t3 = C5662::f5662($l3, $l1);
$t4 = ($t3 === 0);
if ($t4) { continue 1; }
break;
}
$t5 = (($l3 + 16) & 0xFFFFFFFF); $t6 = 1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
