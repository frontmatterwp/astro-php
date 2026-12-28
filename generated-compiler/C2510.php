<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2510 {
public static function f2510($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C716::f716($l2, $l3, 1096046, 17);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = C716::f716($l2, $l3, 1096063, 17);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
$t6 = C6184::f6184(($l0 + 8) & 0xFFFFFFFF);
} while (false);
return 7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
