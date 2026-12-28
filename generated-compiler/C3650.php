<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3650 {
public static function f3650($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 31);
if ($t1) { break 1; }
C4082::f4082(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = C3678::f3678($l1, ($l2 + 8) & 0xFFFFFFFF);
$t3 = $l0 + 4; $t4 = $t2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
break 2;
} while (false);
C4412::f4412(($l0 + 4) & 0xFFFFFFFF, $l1);
$l3 = 1;
} while (false);
$t5 = $l0; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = (($l4 & 256) !== 0);
if ($t8) { break 1; }
$t9 = (((($l4 & 0xFFFFFFFF)) & 255) === 59);
if ($t9) { break 2; }
} while (false);
C3527::f3527($l0, $l1);
break 2;
} while (false);
C3604::f3604($l1);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
