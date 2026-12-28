<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5542 {
public static function f5542($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
C5426::f5426($l0, 163, $l1);
C5923::f5923($l1, $l0);
$l2 = ($l1 + 12) & 0xFFFFFFFF;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C5509::f5509($l0, $l2);
break 2;
} while (false);
C5564::f5564($l0, $l2);
} while (false);
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = C1013::f1013((((ord($__astroCompiler_M[$t2])) === 2)) ? 0 : (($l1 + 44) & 0xFFFFFFFF));
C5427::f5427($l0, ($t3) ? 33 : 32, ($l1 + 56) & 0xFFFFFFFF);
do {
$t4 = $l1 + 44; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = ord($__astroCompiler_M[$t4]);
$t5 = ($l2 === 2);
if ($t5) { break 1; }
$t6 = $l1 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
$t7 = (($l2 & 1) === 0);
if ($t7) { break 1; }
C5543::f5543($l0, $l3);
break 2;
} while (false);
C5542::f5542($l0, $l3);
} while (false);
C5428::f5428($l0);
do {
$t8 = $l0 + 322; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 1);
if ($t9) { break 1; }
C5886::f5886($l1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
