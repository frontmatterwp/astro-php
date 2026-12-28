<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5433 {
public static function f5433($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 169, $l1);
C5509::f5509($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C5525::f5525($l0, $l2);
} while (false);
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 2);
if ($t3) { break 1; }
C5561::f5561($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 === 0);
if ($t5) { break 1; }
C5524::f5524($l0, $l1);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
