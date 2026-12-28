<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3028 {
public static function f3028($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1297::f1297(($l5 + 8) & 0xFFFFFFFF, ($l0 + 12) & 0xFFFFFFFF, $l1, $l6, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C3130::f3130($l0, $l1, $l2, $l3, $l4);
$t3 = C3134::f3134($l0, $l6, 1106796);
$l0 = $t3;
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
