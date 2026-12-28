<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5050 {
public static function f5050($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('e', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 8; $t4 = $l5; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__stb($__astroCompiler_M, $t3, pack('e', $t4));
do {
do {
do {
do {
$t5 = $l3 & 4;
if ($t5) { break 1; }
$t6 = ($l5 != $l5);
if ($t6) { break 2; }
do {
do {
do {
do {
$l6 = abs($l5);
$t7 = ($l6 == (INF));
if ($t7) { break 1; }
$t8 = ((unpack('q', pack('e', $l5))[1]) > -1);
if ($t8) { break 2; }
$t9 = (($l2 & 255) > 17);
if ($t9) { break 3; }
C4762::f4762($l1, 1, 1);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 45);
C4872::f4872($l1, $l6);
break 8;
} while (false);
$t10 = $l1 + 217; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 1);
if ($t11) { break 3; }
$t12 = (($l2 & 255) <= 15);
if ($t12) { break 3; }
$t13 = $l4 + 20; $t14 = ($l4 + 8) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 6;
} while (false);
C4754::f4754($l1);
C4872::f4872($l1, $l5);
break 6;
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l0, 1142067, 2);
C4872::f4872($l1, $l6);
C4747::f4747($l0, 41);
break 5;
} while (false);
do {
do {
$t15 = ((unpack('q', pack('e', $l5))[1]) < 0);
if ($t15) { break 1; }
$t16 = $l4 + 20; $t17 = ($l4 + 8) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = $l4 + 20; $t19 = ($l4 + 8) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = (($l2 & 255) > 17);
if ($t20) { break 4; }
} while (false);
C4811::f4811(($l4 + 20) & 0xFFFFFFFF, $l1);
break 4;
} while (false);
C6140::f6140(($l4 + 20) & 0xFFFFFFFF, $l0);
C3367::f3367($l4, ($l4 + 20) & 0xFFFFFFFF);
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l4 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
C4707::f4707(($l4 + 20) & 0xFFFFFFFF);
break 3;
} while (false);
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1142069, 3);
break 2;
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l0, 40);
C4811::f4811(($l4 + 20) & 0xFFFFFFFF, $l1);
C4747::f4747($l0, 41);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
