<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5443 {
public static function f5443($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 168, $l1);
$t0 = $l0 + 321; $t1 = 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 3);
if ($t3) { break 1; }
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C5433::f5433($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
break 2;
} while (false);
$t5 = C5424::f5424(($l1 + 8) & 0xFFFFFFFF);
C5907::f5907($l0, $t5);
} while (false);
do {
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
C5524::f5524($l0, $l1);
} while (false);
$t8 = $l0 + 321; $t9 = 0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
