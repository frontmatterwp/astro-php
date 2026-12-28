<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5731 {
public static function f5731($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = 2;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ($l2 <= (((unpack('V', $__astroCompiler_M, $t0)[1]) - $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = C5732::f5732($l0, $l1, $l2);
$l3 = $t2 & 255;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
