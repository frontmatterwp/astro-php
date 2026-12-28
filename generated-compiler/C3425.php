<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3425 {
public static function f3425($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 95);
if ($t2) { break 1; }
C3390::f3390(($l3 + 8) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, ($l2 + 4294967295) & 0xFFFFFFFF, 95);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$l5 = ($l4 + $l1) & 0xFFFFFFFF;
$l6 = ($l2 - $l1) & 0xFFFFFFFF;
$l2 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ((($l1 + $l2) & 0xFFFFFFFF) === 0);
if ($t5) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t6 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (((((ord($__astroCompiler_M[$t6])) + 4294967238) & 0xFFFFFFFF) & 255) > 245);
if ($t7) { continue 1; }
break;
}
$l8 = 1;
$t8 = ($l2 !== 4294967295);
if ($t8) { break 2; }
$l9 = $l1;
break 4;
} while (false);
$l8 = 1;
$l9 = 0;
$t9 = ($l1 === 0);
if ($t9) { break 3; }
$l2 = $l4;
$l4 = 1;
break 2;
} while (false);
$l9 = ((($l1 + $l2) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l1 = $l2 ^ 4294967295;
$l2 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t10 = ($l1 > 10);
if ($t10) { break 2; }
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l5 = ord($__astroCompiler_M[$t11]);
$t12 = ($l5 === 48);
if ($t12) { break 2; }
do {
$t13 = ($l1 !== 1);
if ($t13) { break 1; }
$t14 = ($l5 + 4294967253) & 0xFFFFFFFF;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 3; } else { break 1; }
} while (false);
$l7 = (int)(($l5 === 43));
$l5 = ($l2 + $l7) & 0xFFFFFFFF;
do {
do {
$l2 = ($l1 - $l7) & 0xFFFFFFFF;
$t15 = ($l2 < 9);
if ($t15) { break 1; }
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l2 === 0);
if ($t16) { break 3; }
$l10 = __mul64($l8, 10);
$t17 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
if ($t17) { break 5; }
$t18 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l1 = ((ord($__astroCompiler_M[$t18])) + 4294967248) & 0xFFFFFFFF;
$t19 = ($l1 > 9);
if ($t19) { break 5; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l8 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t20 = ($l8 >= $l1);
if ($t20) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l2 === 0);
if ($t21) { break 2; }
$t22 = $l5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l1 = ((ord($__astroCompiler_M[$t22])) + 4294967248) & 0xFFFFFFFF;
$t23 = ($l1 > 9);
if ($t23) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l8 = ($l1 + (__mul32($l8, 10))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = ($l8 === 1);
if ($t24) { break 2; }
} while (false);
do {
$t25 = C3393::f3393($l0, $l4, $l9);
$l2 = $t25;
$t26 = ($l2 === 0);
if ($t26) { break 1; }
do {
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l6 > $l1);
if ($t28) { break 1; }
$t29 = ($l6 !== $l1);
if ($t29) { break 3; }
$t30 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ($l8 <= (unpack('V', $__astroCompiler_M, $t30)[1]));
if ($t31) { break 3; }
} while (false);
$t32 = $l2 + 4; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l5 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l1 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l2 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l9 > $l2);
if ($t39) { break 1; }
$l2 = ($l2 - $l9) & 0xFFFFFFFF;
$t40 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ($l2 < (unpack('V', $__astroCompiler_M, $t40)[1]));
if ($t41) { break 1; }
$t42 = $l1 + 16; $t43 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 2;
} while (false);
$t44 = C7214::f7214($l5, 1, $l9);
$l2 = $t44;
$t45 = ($l2 === 0);
if ($t45) { break 2; }
} while (false);
do {
$t46 = ($l9 === 0);
if ($t46) { break 1; }
__copy($__astroCompiler_M, $l2, $l4, $l9);
} while (false);
C3426::f3426(($l3 + 20) & 0xFFFFFFFF, $l0, $l2, $l9, $l8, $l6);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
