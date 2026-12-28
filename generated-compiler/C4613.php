<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4613 {
public static function f4613($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$l1 = 1;
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = C716::f716($l2, $l0, 1117574, 4);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = C716::f716($l2, $l0, 1117578, 4);
$t8 = $t7;
if ($t8) { break 1; }
$t9 = C716::f716($l2, $l0, 1117582, 2);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = C716::f716($l2, $l0, 1117584, 3);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = C716::f716($l2, $l0, 1117587, 5);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = C716::f716($l2, $l0, 1117592, 2);
$t16 = $t15;
if ($t16) { break 1; }
$t17 = C716::f716($l2, $l0, 1117594, 3);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = C716::f716($l2, $l0, 1117597, 5);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = C716::f716($l2, $l0, 1117602, 4);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = C716::f716($l2, $l0, 1115905, 4);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = C716::f716($l2, $l0, 1117606, 5);
$t26 = $t25;
if ($t26) { break 1; }
$t27 = C716::f716($l2, $l0, 1116098, 6);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = C716::f716($l2, $l0, 1117611, 5);
$t30 = $t29;
if ($t30) { break 1; }
$t31 = C716::f716($l2, $l0, 1117616, 3);
$l1 = $t31;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
