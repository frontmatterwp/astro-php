<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1751 {
public static function f1751($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1752::f1752($l0, $l1, $l2);
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
C1753::f1753($l0, $l1, $l2);
return;
} while (false);
C1754::f1754($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
