<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10207 {
public static function f10207($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
$t0 = $l2 + 136; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l2 + 172; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 32; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = ord($__astroCompiler_M[$t3]);
} while (false);
C7458::f7458($l0, $l1, $l2, $l3 & 1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
