<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5908 {
public static function f5908($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 118, $l1);
C5909::f5909($l1, $l0);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } else { break 1; }
} while (false);
C5438::f5438($l0, $l2);
break 3;
} while (false);
C5509::f5509($l0, $l2);
break 2;
} while (false);
C5510::f5510($l0, $l2);
} while (false);
do {
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 255);
if ($t4) { break 1; }
C5452::f5452($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
