<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6600 {
public static function f6600($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = C6459::f6459(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = ($l3 === 0);
if ($t5) { break 3; }
$t6 = C6601::f6601($l4, $l3);
$t7 = $t6;
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = $l3;
if ($t8) { break 2; }
} while (false);
$t9 = $l0 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$l2 = (int)((($l3 | $l4) === 0));
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$t12 = ($l4 === 0);
if ($t12) { break 1; }
$t13 = C6459::f6459(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$l2 = $t13;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
