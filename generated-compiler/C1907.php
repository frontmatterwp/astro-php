<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1907 {
public static function f1907($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2021::f2021($l0, unpack('V', $__astroCompiler_M, $t0)[1]);
C1908::f1908($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t1 = $l1 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 3);
if ($t4) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 1);
if ($t7) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
