<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7268 {
public static function f7268($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
C7269::f7269($l0, ($l2 - $l1) & 0xFFFFFFFF);
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = ($l0 + 4) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = (int)(($l4 > 1004));
$l6 = ($l5) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l3;
$l4 = ($l5) ? $l4 : 1004;
$l7 = ($l0 + (($l5) ? 8 : 0)) & 0xFFFFFFFF;
$t2 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t3 = ($l5 < $l4);
if ($t3) { break 1; }
$t4 = $l7; $t5 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l1 === $l2);
if ($t6) { break 4; }
$l5 = ($l1 + 1) & 0xFFFFFFFF;
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l4 = ord($__astroCompiler_M[$t7]);
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l1 > 1004);
if ($t9) { break 1; }
$l6 = $l0;
$l8 = $l3;
do {
$t10 = ($l1 !== 1004);
if ($t10) { break 1; }
C7270::f7270($l0);
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l8 = unpack('V', $__astroCompiler_M, $t12)[1];
$l6 = $l7;
} while (false);
$t13 = (($l8 + $l1) & 0xFFFFFFFF); $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l6; $t17 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = $l5;
continue 2;
} while (false);
do {
$t18 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l6 !== $l1);
if ($t19) { break 1; }
C7270::f7270($l0);
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l6 = unpack('V', $__astroCompiler_M, $t20)[1];
} while (false);
$t21 = $l7; $t22 = ($l6 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (((unpack('V', $__astroCompiler_M, $t23)[1]) + $l6) & 0xFFFFFFFF); $t25 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$l1 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t26 = ($l1 === $l2);
if ($t26) { break 1; }
$t27 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = (($l6 + $l5) & 0xFFFFFFFF); $t29 = ord($__astroCompiler_M[$t27]); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t30 = $l7; $t31 = $l5; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
