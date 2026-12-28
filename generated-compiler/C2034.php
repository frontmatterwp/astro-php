<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2034 {
public static function f2034($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
C1984::f1984($l0, ($l1 + 8) & 0xFFFFFFFF);
C1836::f1836($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
$t3 = C2041::f2041($l1);
C1984::f1984($l0, $t3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
