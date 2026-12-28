<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2018 {
public static function f2018($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C1013::f1013((((ord($__astroCompiler_M[$t0])) === 2)) ? 0 : (($l1 + 44) & 0xFFFFFFFF));
C1845::f1845($l0, ($l1 + 56) & 0xFFFFFFFF);
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l2 = ord($__astroCompiler_M[$t2]);
$t3 = ($l2 === 2);
if ($t3) { break 1; }
$t4 = $l1 + 48; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
$t5 = (($l2 & 1) === 0);
if ($t5) { break 1; }
C1898::f1898($l0, $l1);
break 2;
} while (false);
C2018::f2018($l0, $l1);
} while (false);
do {
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l1 === (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l0; $t10 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
