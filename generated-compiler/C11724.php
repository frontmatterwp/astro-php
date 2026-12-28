<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11724 {
public static function f11724($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = ($l1 !== 16);
if ($t0) { break 1; }
$t1 = C11717::f11717($l2);
$l1 = $t1;
break 2;
} while (false);
$l3 = 28;
$t2 = $l1 & 3;
if ($t2) { break 2; }
$l4 = $l1 >> (2 & 31);
$t3 = ($l4 === 0);
if ($t3) { break 2; }
$t4 = ((__popcnt($l4)) > 1);
if ($t4) { break 2; }
do {
$t5 = ($l2 <= ((4294967232 - $l1) & 0xFFFFFFFF));
if ($t5) { break 1; }
$s0 = 48;
return $s0;
} while (false);
$t6 = C11725::f11725((($l1 > 16)) ? $l1 : 16, $l2);
$l1 = $t6;
} while (false);
do {
$t7 = $l1;
if ($t7) { break 1; }
$s0 = 48;
return $s0;
} while (false);
$t8 = $l0; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = 0;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
