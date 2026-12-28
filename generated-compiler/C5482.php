<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5482 {
public static function f5482($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 48, $l1);
C5427::f5427($l0, 0, ($l1 + 44) & 0xFFFFFFFF);
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 === 255);
if ($t1) { break 1; }
do {
$t2 = ($l2 !== 64);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5538::f5538($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
break 2;
} while (false);
$t4 = C5466::f5466(($l1 + 8) & 0xFFFFFFFF);
C5452::f5452($l0, $t4);
} while (false);
do {
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 255);
if ($t6) { break 1; }
C5452::f5452($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 255);
if ($t8) { break 1; }
C5452::f5452($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
C5472::f5472($l0, $l1);
C5428::f5428($l0);
do {
$t9 = $l0 + 322; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 1);
if ($t10) { break 1; }
C5861::f5861($l1, 0, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
