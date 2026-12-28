<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10066 {
public static function f10066($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967294));
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l3 ^ ((int)(((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967294)));
if ($t2) { break 1; }
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = C10103::f10103(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C9829::f9829(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = C11012::f11012($l0, $l1);
$l2 = $t7;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
