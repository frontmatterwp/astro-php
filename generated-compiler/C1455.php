<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1455 {
public static function f1455($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = ($l3 === 254);
if ($t2) { break 1; }
$l3 = (int)(($l3 !== 255));
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = ((__divu((((unpack('V', $__astroCompiler_M, $t4)[1]) - $l2) & 0xFFFFFFFF), 24)) + $l3) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t5 = $l2;
if ($t5) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = __divu((((unpack('V', $__astroCompiler_M, $t6)[1]) - $l2) & 0xFFFFFFFF), 24);
} while (false);
C2403::f2403($l0, ($l3 + 1) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
