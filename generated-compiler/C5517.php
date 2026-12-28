<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5517 {
public static function f5517($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 16, $l1);
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = C6159::f6159(($l1 + 8) & 0xFFFFFFFF, 1153500, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 108; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C5779::f5779(($l0 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1]);
$l2 = $t5;
$t6 = $l2; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$t7 = $l2; $t8 = ((ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8))) | 1024; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
} while (false);
C5452::f5452($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
C5524::f5524($l0, $l2);
} while (false);
C5450::f5450($l0, ($l1 + 20) & 0xFFFFFFFF);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
