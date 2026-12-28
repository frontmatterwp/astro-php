<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3076 {
public static function f3076($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = ((((unpack('V', $__astroCompiler_M, $t2)[1]) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l1 = ord($__astroCompiler_M[$t4]);
$l2 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t5 = ($l2 > 27);
if ($t5) { break 2; }
$t6 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 201330689) === 0);
if ($t6) { break 2; }
break 4;
} while (false);
$t7 = $l1;
if ($t7) { break 3; }
break 2;
} while (false);
$t8 = ($l1 + 4294967173) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 1; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
C3077::f3077($l0, 32);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
