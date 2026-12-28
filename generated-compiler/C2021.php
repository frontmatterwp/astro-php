<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2021 {
public static function f2021($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = C6139::f6139(($l1 + 8) & 0xFFFFFFFF);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 224) & 0xFFFFFFFF;
$t4 = C1091::f1091($l1);
$t5 = C1092::f1092($t3, $t4);
$t6 = $t5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
C2896::f2896(($l0 + 4) & 0xFFFFFFFF, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
