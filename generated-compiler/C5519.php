<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5519 {
public static function f5519($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 321; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 321; $t2 = (ord($__astroCompiler_M[$t0])) & 253; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$l3 = ($l2 + 16) & 0xFFFFFFFF;
$l4 = ($l2 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) + 4294967248) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
C5426::f5426($l0, 13, $l2);
C5452::f5452($l0, $l4);
C5452::f5452($l0, $l3);
break 3;
} while (false);
C5426::f5426($l0, 14, $l2);
C5452::f5452($l0, $l4);
C5438::f5438($l0, $l3);
break 2;
} while (false);
C5426::f5426($l0, 15, $l2);
C5452::f5452($l0, $l4);
C5531::f5531($l0, $l3);
$t6 = $l0 + 322; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
C5868::f5868($l2, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
