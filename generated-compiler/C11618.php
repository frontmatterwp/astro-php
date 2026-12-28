<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11618 {
public static function f11618($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 <= (((unpack('V', $__astroCompiler_M, $t0)[1]) - $l3) & 0xFFFFFFFF));
if ($t2) { break 1; }
C11530::f11530($l0, $l3, $l2, 1, 1);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
break 2;
} while (false);
$t4 = ($l2 === 0);
if ($t4) { break 2; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t6)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t7 = $l0 + 8; $t8 = ($l3 + $l2) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
