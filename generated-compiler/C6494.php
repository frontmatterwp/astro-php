<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6494 {
public static function f6494($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = C6429::f6429(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 40; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l0 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = ($l3 === 0);
if ($t5) { break 3; }
$t6 = C6365::f6365(($l0 + 40) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t7 = $t6;
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = $l3;
if ($t8) { break 2; }
} while (false);
$t9 = $l1 + 44; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = ord($__astroCompiler_M[$t9]);
do {
do {
$t10 = $l0 + 44; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l4 = ord($__astroCompiler_M[$t10]);
$t11 = ($l4 === 2);
if ($t11) { break 1; }
$t12 = (($l3 & 255) === 2);
if ($t12) { break 1; }
$t13 = C6737::f6737(($l0 + 44) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 2; }
break 3;
} while (false);
$t15 = ($l4 !== 2);
if ($t15) { break 2; }
$t16 = (($l3 & 255) !== 2);
if ($t16) { break 2; }
} while (false);
$t17 = C6284::f6284(($l0 + 52) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$l2 = $t17;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
