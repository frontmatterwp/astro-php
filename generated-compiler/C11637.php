<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11637 {
public static function f11637($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 & 33554432;
if ($t1) { break 1; }
do {
$t2 = $l2 & 67108864;
if ($t2) { break 1; }
$t3 = C11852::f11852($l0, $l1);
$s0 = $t3;
return $s0;
} while (false);
$t4 = C11838::f11838($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C11843::f11843($l0, $l1);
return $t5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
