<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11660 {
public static function f11660($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = C11659::f11659(1, ($l5 + 12) & 0xFFFFFFFF);
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l6 = 28;
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) > 999999999);
if ($t3) { break 2; }
} while (false);
$t4 = C11713::f11713($l0, $l1, $l2, $l3, 2);
$l3 = $t4;
$l6 = (0 - $l3) & 0xFFFFFFFF;
$l6 = (($l3 !== 4294967223)) ? (((($l3 & 4294967279) !== 4294967269)) ? 0 : $l6) : $l6;
} while (false);
$t5 = $l5 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C11659::f11659(unpack('V', $__astroCompiler_M, $t5)[1], 0);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
