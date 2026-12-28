<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1195 {
public static function f1195($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = 255;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ($l3 !== $l4);
if ($t2) { break 1; }
break 3;
} while (false);
$l6 = ($l3 + 48) & 0xFFFFFFFF;
$t3 = $l1; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$t5 = (($l3 + 45) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 255);
if ($t6) { break 1; }
$t7 = (($l3 + 46) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8) { break 1; }
$l7 = 0;
$t9 = (($l3 + 47) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 1);
if ($t10) { break 2; }
} while (false);
$t11 = C6197::f6197(($l3 + 24) & 0xFFFFFFFF);
$l7 = $t11;
} while (false);
$l3 = $l6;
$t12 = ($l7 === 0);
if ($t12) { continue 1; }
break;
}
$t13 = $l7 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l7 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 40; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l7 + 8; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 32; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
C3177::f3177(($l2 + 24) & 0xFFFFFFFF, $l4, $l6, ($l2 + 32) & 0xFFFFFFFF, $l3);
$t22 = $l2 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
C3422::f3422(($l2 + 32) & 0xFFFFFFFF, $l7);
C1075::f1075(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, $l3);
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C2753::f2753(($l2 + 8) & 0xFFFFFFFF, 49, $l6, 7, unpack('V', $__astroCompiler_M, $t23)[1], $l3);
$l5 = 6;
$t24 = $l2 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
} while (false);
$t25 = $l0 + 4; $t26 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l5; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
