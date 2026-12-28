<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11587 {
public static function f11587($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l5 = ($l4 + 12) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t1 = C11643::f11643(2, $l2, $l3);
$l6 = $t1;
$t2 = ($l6 !== 4294967295);
if ($t2) { break 1; }
$t3 = 0 + 1280612; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = 0 + 1280488; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 1234680);
if ($t5) { break 1; }
C11836::f11836(1234680);
} while (false);
$t6 = $l4 + 11; $t7 = 0; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l4 + 9; $t9 = 0; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l4 + 12; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 8; $t13 = 0; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = C11821::f11821();
$t15 = $t14 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (__indirect(unpack('V', $__astroCompiler_M, $t15)[1], 'I32->I32'))($l6);
$t17 = $t16;
if ($t17) { break 4; }
$l6 = ($l4 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$t18 = $l4 + 8; $t19 = 255; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l4 + 12; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l6;
if ($t22) { break 2; }
$l6 = 1235424;
} while (false);
$t23 = $l6; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
break 6;
} while (false);
do {
$t26 = ($l3 < $l6);
if ($t26) { break 1; }
$l2 = ($l2 + $l6) & 0xFFFFFFFF;
$l3 = ($l3 - $l6) & 0xFFFFFFFF;
break 3;
} while (false);
C11770::f11770($l6, $l3, $l3, 1236140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l4 + 8; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) !== 3);
if ($t28) { break 1; }
C11860::f11860($l5);
} while (false);
$t29 = $l3;
if ($t29) { continue 1; }
break;
}
} while (false);
$t30 = $l0; $t31 = 255; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
