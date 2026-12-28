<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9805 {
public static function f9805($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11462::f11462(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0; $t3 = 4294967295; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = (($l4 & 60) === 24);
if ($t6) { break 1; }
$t7 = ($l4 > 27);
if ($t7) { break 2; }
break 4;
} while (false);
C9819::f9819(($l2 + 80) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 80; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967294);
if ($t9) { break 3; }
C7410::f7410(($l2 + 48) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF);
$t10 = $l2 + 48; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l4 === 4294967295);
if ($t11) { break 3; }
$t12 = $l2 + 76; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 28; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 68; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 20; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l2 + 60; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 12; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l2 + 52; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 4; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l0; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 2;
} while (false);
C7582::f7582($l0, $l3);
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 24; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
} while (false);
C7422::f7422(($l2 + 16) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
return;
} while (false);
C7422::f7422(($l2 + 16) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
