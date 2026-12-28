<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4053 {
public static function f4053($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
C4054::f4054($l0, $l1, $l2, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
