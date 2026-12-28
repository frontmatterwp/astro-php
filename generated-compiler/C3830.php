<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3830 {
public static function f3830($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = ($l0 + 176) & 0xFFFFFFFF;
$l3 = ($l0 + 64) & 0xFFFFFFFF;
$l4 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l1 + 12; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$t3 = $l0 + 60; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) >= $l5);
if ($t4) { break 1; }
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t6 = ($l8 === $l6);
if ($t6) { break 2; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l8 = ord($__astroCompiler_M[$t7]);
$t8 = $l8 + 1132480; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t10 = $l0 + 56; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 64; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 48; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$l5 = ($l6 - $l7) & 0xFFFFFFFF;
C3799::f3799($l2, unpack('V', $__astroCompiler_M, $t12)[1], $l5, $l7, $l5);
break 7;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l7 === 32);
if ($t14) { break 3; }
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l6;
$t15 = $l8; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l8 = ord($__astroCompiler_M[$t15]);
$t16 = $l8 + 1132480; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t18 = $l1 + 12; $t19 = $l5; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = ($l8 !== 226);
if ($t20) { break 3; }
$t21 = $l1 + 28; $t22 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 24; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 20; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 16; $t28 = ($l1 + 12) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = C3798::f3798(($l1 + 16) & 0xFFFFFFFF);
$l5 = $t29;
$t30 = $l1 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l7 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l5 === 0);
if ($t31) { break 4; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
$l5 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0 + 64; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 48; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l0 + 52; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
C3799::f3799($l2, unpack('V', $__astroCompiler_M, $t32)[1], ($l5 - $l7) & 0xFFFFFFFF, $l7, ((unpack('V', $__astroCompiler_M, $t34)[1]) - $l7) & 0xFFFFFFFF);
$t35 = $l1 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = ((unpack('V', $__astroCompiler_M, $t35)[1]) + 1) & 0xFFFFFFFF;
} while (false);
$t36 = $l0 + 56; $t37 = $l7; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = (($l0 + 73) & 0xFFFFFFFF); $t39 = 1; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return 2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
