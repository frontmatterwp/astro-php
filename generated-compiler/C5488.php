<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5488 {
public static function f5488($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 59, $l1);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C5473::f5473($l0, unpack('V', $__astroCompiler_M, $t0)[1]);
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 === 0);
if ($t2) { break 1; }
C5426::f5426($l0, 60, $l2);
C5427::f5427($l0, 512, ($l2 + 40) & 0xFFFFFFFF);
do {
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 255);
if ($t4) { break 1; }
C5906::f5906($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l2 + 32; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5473::f5473($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
C5428::f5428($l0);
C5445::f5445($l0);
} while (false);
do {
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
C5473::f5473($l0, $l1);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
