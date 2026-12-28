<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4963 {
public static function f4963($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C4754::f4754($l1);
C5201::f5201($l4, 1140940, 2);
C4748::f4748($l1);
C4747::f4747($l4, 40);
C4845::f4845($l1, ($l0 + 8) & 0xFFFFFFFF);
C4747::f4747($l4, 41);
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$l6 = $l5;
do {
do {
do {
do {
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = ord($__astroCompiler_M[$t3]);
$t4 = $l7;
if ($t4) { break 1; }
C4748::f4748($l1);
$t5 = $l0 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4866::f4866($l1, unpack('V', $__astroCompiler_M, $t5)[1], $l2);
$t6 = $l0 + 24; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 255);
if ($t7) { break 2; }
break 3;
} while (false);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = 24;
do {
do {
do {
do {
$t8 = (($l7 & 255) + 4294967289) & 0xFFFFFFFF;
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 4; } elseif ($t8 === 2) { break 1; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 1; } elseif ($t8 === 5) { break 7; } elseif ($t8 === 6) { break 7; } elseif ($t8 === 7) { break 7; } elseif ($t8 === 8) { break 7; } elseif ($t8 === 9) { break 3; } elseif ($t8 === 10) { break 3; } else { break 7; }
} while (false);
$l8 = 32;
break 3;
} while (false);
$t9 = $l6 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$l6 = ($l8 + 24) & 0xFFFFFFFF;
$t10 = $l8 + 24; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l7 = ord($__astroCompiler_M[$t10]);
$t11 = ($l7 === 255);
if ($t11) { break 4; }
continue 3;
} while (false);
$l8 = 16;
} while (false);
$t12 = $l6 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + $l8) & 0xFFFFFFFF;
$t13 = $l6; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l7 = ord($__astroCompiler_M[$t13]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4748::f4748($l1);
C6306::f6306(($l3 + 8) & 0xFFFFFFFF, $l5);
$t14 = $l3 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
C4747::f4747($l4, 123);
C4749::f4749($l1);
do {
$t16 = $l1 + 217; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17) { break 1; }
$t18 = $l1 + 392; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 392; $t20 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
C4742::f4742($l5, $l1, $l2);
$t21 = $l1 + 400; $t22 = 0; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
C6306::f6306($l3, $l5);
do {
$t23 = $l1 + 217; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ord($__astroCompiler_M[$t23]);
if ($t24) { break 1; }
$t25 = $l1 + 392; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 392; $t27 = ((unpack('V', $__astroCompiler_M, $t25)[1]) + 4294967295) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
C4745::f4745($l1);
C4747::f4747($l4, 125);
$t28 = $l0 + 24; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 255);
if ($t29) { break 3; }
break 2;
} while (false);
C4865::f4865($l1, $l5, 0, $l2);
$t30 = $l0 + 24; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t30])) === 255);
if ($t31) { break 3; }
C4745::f4745($l1);
break 3;
} while (false);
C4748::f4748($l1);
break 2;
} while (false);
C4749::f4749($l1);
} while (false);
$t32 = $l0 + 24; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 255);
if ($t33) { break 2; }
C4741::f4741($l1);
C4754::f4754($l1);
C5201::f5201($l4, 1140942, 4);
do {
do {
$t34 = $l0 + 24; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l8 = ord($__astroCompiler_M[$t34]);
$t35 = ($l8 === 10);
if ($t35) { break 1; }
$t36 = ($l8 === 0);
if ($t36) { break 2; }
C4865::f4865($l1, ($l0 + 24) & 0xFFFFFFFF, 1, $l2);
break 4;
} while (false);
C4769::f4769($l1);
$t37 = $l0 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l0 = unpack('V', $__astroCompiler_M, $t37)[1];
continue 2;
} while (false);
break;
}
C4748::f4748($l1);
$t38 = $l0 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C4866::f4866($l1, unpack('V', $__astroCompiler_M, $t38)[1], $l2);
C4749::f4749($l1);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
