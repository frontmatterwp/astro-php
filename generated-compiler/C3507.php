<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3507 {
public static function f3507($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$l5 = 0;
$t1 = ($l3 !== $l1);
if ($t1) { break 2; }
$t2 = C11702::f11702($l2, $l0, $l3);
$l5 = (int)(($t2 === 0));
break 2;
} while (false);
C11803::f11803(($l4 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
C3498::f3498(($l4 + 4) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
} while (false);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
