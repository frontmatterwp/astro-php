<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10225 {
public static function f10225($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) !== 1);
if ($t2) { break 1; }
$l3 = 0;
do {
$t3 = ($l2 !== 1);
if ($t3) { break 1; }
$t4 = C7497::f7497(($l1 + 4) & 0xFFFFFFFF, ($l0 + 4) & 0xFFFFFFFF);
$l3 = $t4;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return (int)(($l2 === 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
