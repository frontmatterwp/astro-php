<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11664 {
public static function f11664($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = C11663::f11663($l0);
$l3 = $t0;
$t1 = ($l3 !== 10);
if ($t1) { break 1; }
$l4 = 4294967196;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 2; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5) { break 2; }
$t6 = $l2 + 12; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 2; }
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 2; }
$t12 = $l2 + 12; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l4 = ($l4 + 2) & 0xFFFFFFFF;
$t14 = $l4;
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = C11663::f11663($l0);
$l3 = $t15;
$t16 = ($l3 !== 10);
if ($t16) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l3 === 0);
if ($t18) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l0 + 4; $t22 = (($l5 === $l4)) ? (($l4 + 1) & 0xFFFFFFFF) : $l5; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = ($l5 !== $l4);
if ($t23) { continue 1; }
break;
}
$l4 = $l3 | 2147483648;
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l0; $t26 = (($l5 === $l3)) ? $l4 : $l5; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = C11660::f11660($l0, $l4, 1239368, $l1, (unpack('V', $__astroCompiler_M, $t27)[1]) ^ 128);
$l3 = $t28;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t29 = $l0 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l0 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l0 + 4; $t32 = (($l5 === $l4)) ? (($l4 + 4294967295) & 0xFFFFFFFF) : $l5; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = ($l5 !== $l4);
if ($t33) { continue 1; }
break;
}
$t34 = ($l3 === 0);
if ($t34) { break 1; }
$t35 = ($l3 !== 27);
if ($t35) { break 3; }
} while (false);
$t36 = C11663::f11663($l0);
$l3 = $t36;
$t37 = ($l3 === 10);
if ($t37) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
