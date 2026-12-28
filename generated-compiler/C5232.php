<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5232 {
public static function f5232($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C11867::f11867($l4, $l3, 0, $l1, 0);
C11867::f11867(($l4 + 16) & 0xFFFFFFFF, $l3, 0, $l2, 0);
$t0 = $l4 + 24; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l4; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l1 = __add64($l3, (unpack('P', $__astroCompiler_M, $t1)[1]));
$t2 = $l0 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0; $t6 = __add64((((int)(__ltu64($l1, $l3)))), (unpack('P', $__astroCompiler_M, $t4)[1])); if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
