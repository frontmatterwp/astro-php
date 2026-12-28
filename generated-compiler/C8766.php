<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8766 {
public static function f8766($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2 + 228; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
C9151::f9151($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 3;
} while (false);
C10181::f10181($l0, ($l1 + 1) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
$t4 = C10290::f10290($l1);
$t5 = $l3 + 12; $t6 = $t4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
__stb($__astroCompiler_M, $t5, pack('g', $t6));
C9151::f9151($l0, ($l3 + 12) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
