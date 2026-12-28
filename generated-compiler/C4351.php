<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4351 {
public static function f4351($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3985::f3985($l1, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$l2 = ($l3 & 0xFFFFFFFF);
$t1 = C3619::f3619($l2);
$t2 = $t1;
if ($t2) { break 1; }
$l0 = 0;
$t3 = (($l2 & 255) !== 109);
if ($t3) { break 2; }
} while (false);
$l0 = (int)((($l3 & 256) === 0));
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
