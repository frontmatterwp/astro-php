<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4764 {
public static function f4764($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l2 = 1140712;
$l3 = 6;
$l4 = 1140708;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 20; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
$t2 = $l6;
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 7; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 3; } else { break 5; }
} while (false);
$l4 = 1140710;
break 4;
} while (false);
$l4 = 1140711;
break 3;
} while (false);
$l2 = 1140722;
break 4;
} while (false);
$l4 = 1140709;
} while (false);
C4762::f4762($l1, 1, $l6);
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, $l4, 1);
$t5 = $l5 + 20; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
$t6 = $l1 + 397; $t7 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1 + 396; $t9 = 1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l1 + 168; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 364; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 3;
} while (false);
$l2 = 1140718;
$l3 = 4;
} while (false);
C4754::f4754($l1);
$t13 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l5 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, $l2, $l3);
C4748::f4748($l1);
$t15 = $l5 + 20; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l4 = ord($__astroCompiler_M[$t15]);
} while (false);
do {
$t16 = (($l4 & 255) !== 6);
if ($t16) { break 1; }
$t17 = $l1 + 217; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = (ord($__astroCompiler_M[$t17])) & 1;
if ($t18) { break 1; }
$t19 = $l5 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 2);
if ($t20) { break 1; }
$t21 = $l5 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (unpack('V', $__astroCompiler_M, $t21)[1]) + 8; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('e', $__astroCompiler_M, $t22)[1];
$t23 = ($l7 != (INF));
if ($t23) { break 1; }
$t24 = ((unpack('q', pack('e', $l7))[1]) < 0);
if ($t24) { break 1; }
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1139799, 3);
C4748::f4748($l1);
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = (unpack('V', $__astroCompiler_M, $t25)[1]); if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
C4759::f4759(($l5 + 8) & 0xFFFFFFFF, $l1, 17, ord($__astroCompiler_M[$t26]));
C4747::f4747($l4, 41);
return;
} while (false);
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = (unpack('V', $__astroCompiler_M, $t27)[1]); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
C4759::f4759(($l5 + 8) & 0xFFFFFFFF, $l1, 17, ord($__astroCompiler_M[$t28]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
