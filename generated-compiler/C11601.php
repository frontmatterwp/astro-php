<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11601 {
public static function f11601($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 <= (((unpack('V', $__astroCompiler_M, $t1)[1]) - $l3) & 0xFFFFFFFF));
if ($t3) { break 1; }
C11530::f11530($l0, $l3, $l2, 1, 1);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
break 2;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
} while (false);
$t6 = ($l2 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t7)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t8 = $l0 + 8; $t9 = ($l3 + $l2) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
