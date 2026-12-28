<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3755 {
public static function f3755($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l8 = unpack('V', $__astroCompiler_M, $t0)[1];
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l10 = (0 - $l8) & 0xFFFFFFFF;
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l11 = unpack('V', $__astroCompiler_M, $t1)[1];
$l12 = ($l5 - $l11) & 0xFFFFFFFF;
$t2 = $l1 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l13 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l21 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l14 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l15 = ($l6) ? 0 : $l13;
$l16 = ($l6) ? $l8 : ((($l8 > $l13)) ? $l8 : $l13);
$l17 = (($l16 > $l5)) ? $l16 : $l5;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l13 = ($l7 + $l14) & 0xFFFFFFFF;
$t5 = ($l13 < $l3);
if ($t5) { break 1; }
$t6 = $l1 + 20; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l13 = 0;
break 6;
} while (false);
do {
do {
$t8 = (($l2 + $l13) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (((__shru64($l21, (ord($__astroCompiler_M[$t8])))) & 1) === 0);
if ($t9) { break 1; }
$l18 = ($l2 + $l14) & 0xFFFFFFFF;
$l13 = $l16;
break 2;
} while (false);
$l14 = ($l14 + $l5) & 0xFFFFFFFF;
$t10 = $l1 + 20; $t11 = $l14; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6;
if ($t12) { continue 2; }
break 4;
} while (false);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = ($l17 === $l13);
if ($t13) { break 2; }
$l19 = ($l18 + $l13) & 0xFFFFFFFF;
$l20 = ($l4 + $l13) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t14 = $l20; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = $l19; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t14])) !== (ord($__astroCompiler_M[$t15])));
if ($t16) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l9;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t17 = ($l15 < (($l13 + 1) & 0xFFFFFFFF));
if ($t17) { break 1; }
$l13 = ($l14 + $l5) & 0xFFFFFFFF;
$t18 = $l1 + 20; $t19 = $l13; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
do {
$t20 = $l6;
if ($t20) { break 1; }
$t21 = $l1 + 28; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$t23 = $l0 + 8; $t24 = $l13; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 4; $t26 = $l14; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l13 = 1;
break 8;
} while (false);
$t27 = ($l13 >= $l5);
if ($t27) { break 4; }
$l19 = ($l18 + $l13) & 0xFFFFFFFF;
$l20 = ($l4 + $l13) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t28 = $l20; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l19; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ((ord($__astroCompiler_M[$t28])) === (ord($__astroCompiler_M[$t29])));
if ($t30) { continue 1; }
break;
}
$l14 = ($l11 + $l14) & 0xFFFFFFFF;
$t31 = $l1 + 20; $t32 = $l14; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l6;
if ($t33) { continue 2; }
$l13 = $l12;
break 5;
} while (false);
$l19 = ($l10 + $l14) & 0xFFFFFFFF;
$l14 = ($l19 + $l13) & 0xFFFFFFFF;
$t34 = $l1 + 20; $t35 = $l14; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6;
if ($t36) { continue 1; }
break;
}
$l14 = ($l19 + $l13) & 0xFFFFFFFF;
break 2;
} while (false);
C11779::f11779($l13, $l5, 1113880);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = 0;
} while (false);
$t37 = $l1 + 28; $t38 = $l13; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t39 = $l0; $t40 = $l13; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
