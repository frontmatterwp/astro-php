<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1598 {
public static function f1598($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 48; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 36; $t5 = 0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
} while (false);
C3240::f3240($l0, $l1, $l2);
C3241::f3241(($l0 + 456) & 0xFFFFFFFF, $l1, $l2);
C3242::f3242(($l0 + 984) & 0xFFFFFFFF, $l1, $l2);
C3243::f3243(($l0 + 852) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
