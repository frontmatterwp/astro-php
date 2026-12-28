<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5491 {
public static function f5491($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } else { break 1; }
} while (false);
C5538::f5538($l0, $l2);
return;
} while (false);
C5522::f5522($l0, $l2, 4);
return;
} while (false);
C5520::f5520($l0, $l2);
return;
} while (false);
C5539::f5539($l0, $l2);
return;
} while (false);
C5540::f5540($l0, $l2);
return;
} while (false);
C5541::f5541($l0, $l2);
return;
} while (false);
C5542::f5542($l0, $l2);
return;
} while (false);
C5426::f5426($l0, 164, $l2);
C5427::f5427($l0, 32, ($l2 + 64) & 0xFFFFFFFF);
C5543::f5543($l0, ($l2 + 16) & 0xFFFFFFFF);
C5428::f5428($l0);
do {
$t3 = $l0 + 322; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
C5544::f5544($l2, $l0);
} while (false);
C5445::f5445($l0);
return;
} while (false);
C5545::f5545($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
