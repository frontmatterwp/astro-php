<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4981 {
public static function f4981($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 33);
if ($t2) { break 1; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]) + 68; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 206; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (((ord($__astroCompiler_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141556, 27);
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
C4745::f4745($l1);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1142006, 6);
do {
do {
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 31);
if ($t11) { break 1; }
C4769::f4769($l1);
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) + 4294967264) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 3; } elseif ($t14 === 3) { break 4; } elseif ($t14 === 4) { break 5; } elseif ($t14 === 5) { break 6; } elseif ($t14 === 6) { break 7; } elseif ($t14 === 7) { break 8; } elseif ($t14 === 8) { break 9; } else { break 1; }
} while (false);
C4971::f4971($l5, $l1, $l2);
break 9;
} while (false);
C4984::f4984($l5, $l1, $l2);
break 8;
} while (false);
C4925::f4925($l5, $l1, $l2);
break 7;
} while (false);
C4972::f4972($l5, $l1, $l2);
break 6;
} while (false);
C4973::f4973($l5, $l1, $l2);
break 5;
} while (false);
C4974::f4974($l5, $l1, $l2);
break 4;
} while (false);
C4975::f4975($l5, $l1, $l2);
break 3;
} while (false);
C4976::f4976($l5, $l1, $l2);
break 2;
} while (false);
C4977::f4977($l5, $l1, $l2);
} while (false);
do {
do {
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l5 = ord($__astroCompiler_M[$t15]);
$t16 = ($l5 + 4294967264) & 0xFFFFFFFF;
if ($t16 === 0) { break 4; } elseif ($t16 === 1) { break 2; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 4; } else { break 1; }
} while (false);
$t17 = ($l5 === 40);
if ($t17) { break 3; }
} while (false);
C4749::f4749($l1);
$t18 = $l1 + 400; $t19 = 0; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
break 3;
} while (false);
do {
$t20 = $l0 + 72; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 0);
if ($t21) { break 1; }
C4769::f4769($l1);
C5201::f5201($l4, 1141706, 4);
} while (false);
C4748::f4748($l1);
C4747::f4747($l4, 123);
do {
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$t22 = C2729::f2729($l5);
$t23 = $t22;
if ($t23) { break 1; }
C4748::f4748($l1);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l5);
do {
$t24 = $l3 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l5 === 0);
if ($t25) { break 1; }
$t26 = $l3 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
C5057::f5057($l6, $l1, $l2);
$l6 = ($l6 + 88) & 0xFFFFFFFF;
$l5 = ((__mul32($l5, 88)) + 4294967208) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t27 = ($l5 === 0);
if ($t27) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C5057::f5057($l6, $l1, $l2);
$l5 = ($l5 + 4294967208) & 0xFFFFFFFF;
$l6 = ($l6 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4748::f4748($l1);
} while (false);
C4747::f4747($l4, 125);
$t28 = $l0 + 60; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 2);
if ($t29) { break 1; }
C4748::f4748($l1);
C5201::f5201($l4, 1142021, 4);
C4748::f4748($l1);
C4887::f4887($l1, ($l0 + 32) & 0xFFFFFFFF, 0);
} while (false);
C4880::f4880($l1);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
