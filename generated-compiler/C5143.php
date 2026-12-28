<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5143 {
public static function f5143($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
do {
do {
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$l11 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t9 = ($l11 >= $l1);
if ($t9) { break 2; }
} while (false);
$t10 = ($l10 < $l2);
if ($t10) { break 2; }
$t11 = ($l10 > $l1);
if ($t11) { break 2; }
$l1 = (int)(($l2 === 0));
$l11 = ($l0 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$l10 = $l2;
$t12 = ($l10 === $l11);
if ($t12) { break 1; }
do {
$t13 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l2 !== $l9);
if ($t14) { break 1; }
$t15 = $l1 & 1;
if ($t15) { break 4; }
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ((((unpack('V', $__astroCompiler_M, $t16)[1]) - $l2) & 0xFFFFFFFF) > 35);
if ($t18) { break 1; }
C5181::f5181($l3, 36);
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
$t20 = $l3 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = (((unpack('V', $__astroCompiler_M, $t20)[1]) + $l2) & 0xFFFFFFFF); $t22 = 44; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t23 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$l0 = ($l2 - $l9) & 0xFFFFFFFF;
$l8 = ($l0 + 35) & 0xFFFFFFFF;
$t25 = ((((unpack('V', $__astroCompiler_M, $t23)[1]) - $l1) & 0xFFFFFFFF) >= $l8);
if ($t25) { break 1; }
C5181::f5181($l3, $l8);
$t26 = $l3 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
} while (false);
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l8 = ((unpack('V', $__astroCompiler_M, $t27)[1]) + $l1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t28 = ($l2 === $l9);
if ($t28) { break 2; }
$t29 = $l8; $t30 = 59; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
$l8 = 0;
$l9 = $l2;
break 2;
} while (false);
return;
} while (false);
$t31 = $l3 + 8; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
} while (false);
$l1 = $l8;
$l2 = ($l10 + 24) & 0xFFFFFFFF;
$t33 = $l10 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('V', $__astroCompiler_M, $t33)[1];
C5142::f5142($l3, $l8, $l1);
$l1 = 0;
$t34 = $l10 + 16; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l0 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l0 === 4294967295);
if ($t35) { continue 1; }
C5142::f5142($l3, $l0, $l4);
$t36 = $l10 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l12 = unpack('V', $__astroCompiler_M, $t36)[1];
C5142::f5142($l3, $l12, $l7);
$t37 = $l10 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l13 = unpack('V', $__astroCompiler_M, $t37)[1];
C5142::f5142($l3, $l13, $l6);
$l1 = 0;
$l7 = $l12;
$l6 = $l13;
$l4 = $l0;
$t38 = $l10 + 20; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l10 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l10 === 4294967295);
if ($t39) { continue 1; }
C5142::f5142($l3, $l10, $l5);
$l5 = $l10;
$l7 = $l12;
$l6 = $l13;
$l4 = $l0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l11, $l1, 1142992);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l2, $l10, $l1, 1143008);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
