<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10063 {
public static function f10063($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = (int)(($l3 === 4294967294));
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 ^ ((int)(($l5 === 4294967294)));
if ($t2) { break 1; }
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = C11011::f11011(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C9829::f9829(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l2 = (int)((($l5 & $l3) === 4294967295));
$t7 = ($l3 === 4294967295);
if ($t7) { break 1; }
$t8 = ($l5 === 4294967295);
if ($t8) { break 1; }
$t9 = C11011::f11011($l0, $l1);
$l2 = $t9;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
