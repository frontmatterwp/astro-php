<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3838 {
public static function f3838($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3823::f3823(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C716::f716($l0, $l2, 1113513, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 23;
break 2;
} while (false);
do {
$t4 = C716::f716($l0, $l2, 1114122, 9);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 26;
break 2;
} while (false);
do {
$t6 = C716::f716($l0, $l2, 1114131, 1);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 25;
break 2;
} while (false);
do {
$t8 = C716::f716($l0, $l2, 1114132, 9);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 80;
break 2;
} while (false);
do {
$t10 = C716::f716($l0, $l2, 1114141, 5);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 24;
break 2;
} while (false);
do {
$t12 = C716::f716($l0, $l2, 1114146, 4);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 57;
break 2;
} while (false);
do {
$t14 = C716::f716($l0, $l2, 1114150, 8);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l0 = 81;
break 2;
} while (false);
do {
$t16 = C716::f716($l0, $l2, 1114158, 8);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l0 = 58;
break 2;
} while (false);
$t18 = C716::f716($l0, $l2, 1113988, 1);
$l0 = ($t18) ? 59 : 4;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
