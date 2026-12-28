<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11520 {
public static function f11520($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 & 33554432;
if ($t2) { break 1; }
do {
$t3 = $l2 & 67108864;
if ($t3) { break 1; }
$t4 = C11842::f11842($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C11855::f11855($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C11816::f11816($l0, $l1);
return $t6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
