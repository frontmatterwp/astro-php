<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3981 {
public static function f3981($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3980::f3980(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = C3791::f3791(($l0 + 48) & 0xFFFFFFFF);
$l4 = $t2;
$t3 = ($l4 === 4294967295);
if ($t3) { break 1; }
$t4 = C3816::f3816($l4, $l3, $l2);
$l2 = $t4;
break 2;
} while (false);
$t5 = C3779::f3779($l3, $l2);
$l2 = $t5;
} while (false);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $l2);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
