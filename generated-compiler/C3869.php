<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3869 {
public static function f3869($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 64; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 60; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 56; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t5 = ($l4 >= $l5);
if ($t5) { break 1; }
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$t6 = ($l7 === $l3);
if ($t6) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t7 = $l7; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l7 = ord($__astroCompiler_M[$t7]);
$t8 = $l7 + 1132736; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$l8 = ($l5 + 32) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t10 = ($l6 !== 32);
if ($t10) { break 1; }
$l5 = $l8;
continue 5;
} while (false);
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$l9 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l9;
$t11 = $l7; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l7 = ord($__astroCompiler_M[$t11]);
$t12 = $l7 + 1132736; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l6 = ($l9 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$t14 = $l0 + 56; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 48; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C4495::f4495(($l2 & 0xFFFFFFFF), ($l3 - (unpack('V', $__astroCompiler_M, $t16)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t17);
$s0 = 0;
return $s0;
} while (false);
$l6 = ($l5 + $l6) & 0xFFFFFFFF;
do {
do {
do {
$t18 = ($l7 === 42);
if ($t18) { break 1; }
$t19 = ($l7 !== 226);
if ($t19) { break 2; }
do {
$t20 = $l6 + 1; if ($t20 < 0 || $t20 + 2 > $__astroCompiler_N) __oob($t20);
$t21 = ((((ord($__astroCompiler_M[$t20]) | (ord($__astroCompiler_M[$t20 + 1]) << 8))) & 65279) !== 43136);
if ($t21) { break 1; }
$t22 = $l0 + 64; $t23 = $l2; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$l1 = ($l1 & -65281) | 256;
$t24 = $l0 + 72; $t25 = $l1; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
} while (false);
$l6 = ($l6 + 2) & 0xFFFFFFFF;
break 3;
} while (false);
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t26 = ($l7 === $l3);
if ($t26) { break 2; }
$t27 = $l7; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) !== 47);
if ($t28) { break 2; }
$l7 = ($l6 + 2) & 0xFFFFFFFF;
$t29 = $l0 + 56; $t30 = $l7; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 48; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
C4496::f4496(($l0 + 176) & 0xFFFFFFFF, ($l2 & 0xFFFFFFFF), ($l7 - $l6) & 0xFFFFFFFF, 1, $l6, ($l3 - $l6) & 0xFFFFFFFF);
$s0 = 2;
return $s0;
} while (false);
$t32 = $l0 + 64; $t33 = $l2; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l0 + 72; $t35 = ($l1 & -65281) | 256; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = C4497::f4497($l0, ($l6 + 1) & 0xFFFFFFFF);
$s0 = $t36 & 255;
return $s0;
} while (false);
$l5 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
