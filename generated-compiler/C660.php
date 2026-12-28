<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C660 {
public static function f660($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = __divu((($l2 - $l1) & 0xFFFFFFFF), 24);
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C132::f132($l0, ($l3 - ((unpack('V', $__astroCompiler_M, $t0)[1]) ? ($l3 >> (1 & 31)) : 0)) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF);
C625::f625($l1, $l2, $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
