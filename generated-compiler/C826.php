<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C826 {
public static function f826($l0, $l1) {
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
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
$t0 = $l1 + 37; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
break 2;
} while (false);
do {
$t2 = $l1 + 36; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
$t4 = $l1 + 36; $t5 = 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
C826::f826(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4;
if ($t9) { break 3; }
} while (false);
$l3 = 0;
$t10 = $l1 + 37; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 1);
if ($t11) { break 2; }
} while (false);
$l5 = ($l1 + 20) & 0xFFFFFFFF;
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$l10 = ($l9 + $l4) & 0xFFFFFFFF;
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('V', $__astroCompiler_M, $t16)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t17 = ($l3 < $l4);
if ($t17) { break 1; }
$t18 = ($l3 > $l11);
if ($t18) { break 1; }
$t19 = $l8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
C11818::f11818($l2, ord($__astroCompiler_M[$t19]), $l10, ($l3 - $l4) & 0xFFFFFFFF);
do {
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) !== 1);
if ($t21) { break 1; }
$t22 = $l2 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = ((unpack('V', $__astroCompiler_M, $t22)[1]) + $l4) & 0xFFFFFFFF;
$t23 = ($l3 < $l7);
if ($t23) { break 4; }
$l12 = ($l3 - $l7) & 0xFFFFFFFF;
$l13 = ($l12 + $l6) & 0xFFFFFFFF;
$t24 = ($l13 < $l12);
if ($t24) { break 4; }
$t25 = ($l13 > $l11);
if ($t25) { break 4; }
$t26 = C11702::f11702(($l9 + $l12) & 0xFFFFFFFF, $l5, $l6);
$t27 = $t26;
if ($t27) { break 4; }
$t28 = $l1 + 16; $t29 = $l12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 32; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 32; $t32 = $l12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l4 = ($l3 - $l13) & 0xFFFFFFFF;
break 3;
} while (false);
$t33 = $l1 + 16; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
$t35 = $l1 + 37; $t36 = 1; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = $l1 + 32; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l1 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l13 = unpack('V', $__astroCompiler_M, $t38)[1];
$l4 = ((unpack('V', $__astroCompiler_M, $t37)[1]) - $l13) & 0xFFFFFFFF;
} while (false);
$l3 = ($l9 + $l13) & 0xFFFFFFFF;
break 3;
} while (false);
$t39 = $l1 + 16; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = $l0 + 4; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
