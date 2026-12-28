<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C88 {
public static function f88($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = ($l1 > 16);
if ($t0) { break 1; }
$l3 = 0;
$t1 = ($l1 !== 16);
if ($t1) { break 2; }
$t2 = C11702::f11702(1083431, $l0, 16);
$l3 = (int)(($t2 === 0));
break 2;
} while (false);
C11803::f11803(($l2 + 16) & 0xFFFFFFFF, $l0, $l1, 1083431, 16);
C89::f89(($l2 + 4) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
