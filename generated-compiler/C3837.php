<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3837 {
public static function f3837($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3823::f3823(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = 41;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C716::f716($l2, $l3, 1114115, 2);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = C716::f716($l2, $l3, 1114117, 5);
$l0 = ($t4) ? 77 : 4;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
