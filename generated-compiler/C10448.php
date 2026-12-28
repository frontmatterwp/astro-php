<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10448 {
public static function f10448($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('P', $__astroCompiler_M, $t2)[1];
C9022::f9022($l2);
break 2;
} while (false);
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('P', $__astroCompiler_M, $t3)[1];
C7432::f7432($l1);
} while (false);
$t4 = $l0; $t5 = $l3; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
