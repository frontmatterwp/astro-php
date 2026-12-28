<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7464 {
public static function f7464($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C7465::f7465(($l0 + 16) & 0xFFFFFFFF, $l1);
$t3 = C7466::f7466($l0, $t2, $l1);
$l0 = $t3;
return ($l0) ? (($l0 + 4294967268) & 0xFFFFFFFF) : 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
