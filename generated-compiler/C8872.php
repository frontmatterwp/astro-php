<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8872 {
public static function f8872($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
C9149::f9149($l0, $l3, $l2);
return;
} while (false);
C9016::f9016($l0, $l3, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
