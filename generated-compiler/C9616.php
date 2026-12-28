<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9616 {
public static function f9616($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$l1 = (($l1 > 1)) ? (($l1 + 4294967294) & 0xFFFFFFFF) : 9;
$t1 = ($l1 > 27);
if ($t1) { break 1; }
$t2 = (((205524543 >> ($l1 & 31)) & 1) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 1220172; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
C7468::f7468(($l0 + (ord($__astroCompiler_M[$t3]))) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
