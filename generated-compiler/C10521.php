<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10521 {
public static function f10521($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967294));
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = $l2 & ((int)(($l3 === 4294967294)));
do {
$t2 = $l2;
if ($t2) { break 1; }
$t3 = ($l3 === 4294967294);
if ($t3) { break 1; }
$t4 = C10998::f10998($l0, $l1);
$l4 = $t4;
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
