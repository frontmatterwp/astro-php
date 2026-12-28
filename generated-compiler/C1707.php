<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1707 {
public static function f1707($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
C1708::f1708($l0, $l1, $l2);
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ((($l3 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t1) { break 1; }
do {
do {
$t2 = $l3;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1647::f1647($l0, unpack('V', $__astroCompiler_M, $t3)[1], $l2);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1664::f1664($l0, unpack('V', $__astroCompiler_M, $t4)[1], $l2);
return;
} while (false);
C1667::f1667($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
