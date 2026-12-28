<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C214 {
public static function f214($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === $l6);
if ($t4) { break 1; }
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$l10 = (($l6 - $l5) & 0xFFFFFFFF) >> (2 & 31);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$l1 = 1;
do {
$t10 = C629::f629($l9, $l0, 1083324);
$t11 = $t10; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
do {
$t13 = $l6; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 1);
if ($t14) { break 1; }
$t15 = $l6 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l11 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l11 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C630::f630(($l2 + 4) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF);
$t17 = C631::f631(($l2 + 4) & 0xFFFFFFFF, 1084724);
$l1 = $t17;
C140::f140(($l2 + 4) & 0xFFFFFFFF);
$t18 = ($l1 === 0);
if ($t18) { break 1; }
$t19 = $l8 + 450; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = (ord($__astroCompiler_M[$t19])) & 1;
if ($t20) { break 1; }
$l1 = 1;
$t21 = C632::f632($l11);
$t22 = $t21;
if ($t22) { break 2; }
} while (false);
$t23 = $l6; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l1 = (int)(((ord($__astroCompiler_M[$t23])) === 7));
} while (false);
$t24 = (($l7 + $l3) & 0xFFFFFFFF); $t25 = $l1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t26 = $l10;
if ($t26) { continue 1; }
break;
}
} while (false);
$t27 = $l4; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
