<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2454 {
public static function f2454($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
$t0 = C2496::f2496($l0, $l1);
$l1 = $t0 & 255;
$l2 = (1 << ($l1 & 31)) & 0xFFFFFFFF;
$t1 = $l2 & 47;
if ($t1) { break 1; }
$t2 = (($l2 & 192) === 0);
if ($t2) { break 2; }
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = ord($__astroCompiler_M[$t3]);
$t4 = ($l2 === 4);
if ($t4) { break 2; }
$t5 = ($l2 === 10);
if ($t5) { break 2; }
$l1 = 7;
$t6 = ($l2 === 23);
if ($t6) { break 3; }
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$s0 = 4;
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C5963::f5963(unpack('V', $__astroCompiler_M, $t7)[1]);
return ($t8) ? 7 : 4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
