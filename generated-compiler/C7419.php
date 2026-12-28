<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7419 {
public static function f7419($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 1; $t1 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l3; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = $l6 + 2; $t4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l6 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = ($l6 + 32) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = $l6 + 76; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l6 + 68; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 72; $t12 = ($l6 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 64; $t14 = ($l6 + 2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C7420::f7420(($l6 + 28) & 0xFFFFFFFF, $l2, 16, 0, ($l6 + 64) & 0xFFFFFFFF);
do {
do {
$t15 = $l6 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 4294967294);
if ($t16) { break 1; }
$t17 = ($l4 === 0);
if ($t17) { break 4; }
C7408::f7408(($l6 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
C7421::f7421(($l6 + 4) & 0xFFFFFFFF, $l7);
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11460::f11460(($l6 + 64) & 0xFFFFFFFF, $l2);
do {
$t18 = $l6 + 64; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 4294967295);
if ($t19) { break 1; }
$t20 = $l6 + 20; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 20; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l6 + 12; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 12; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l6 + 4; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 4; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l0; $t30 = 4294967294; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C7422::f7422(($l6 + 64) & 0xFFFFFFFF);
break 5;
} while (false);
$t31 = $l6 + 68; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = (unpack('V', $__astroCompiler_M, $t31)[1]); if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = unpack('V', $__astroCompiler_M, $t32)[1];
C7422::f7422(($l6 + 64) & 0xFFFFFFFF);
$t33 = ($l5 === 16);
if ($t33) { continue 2; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, $l0, ($l6 + 28) & 0xFFFFFFFF, 36);
C7423::f7423(($l6 + 4) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
