<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11580 {
public static function f11580($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 30; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$l4 = ((int)(($l2 < 2))) & $l3;
do {
do {
$t2 = ($l2 <= 1);
if ($t2) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
$t3 = (($l3 & 1) === 0);
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
do {
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2;
if ($t6 === 0) { break 4; } elseif ($t6 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 46);
if ($t8) { break 1; }
$l2 = 0;
break 4;
} while (false);
$l2 = 0;
$t9 = $l3 + 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 47);
if ($t10) { break 2; }
break 3;
} while (false);
$l2 = 0;
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 46);
if ($t12) { break 2; }
} while (false);
$l2 = 1;
} while (false);
do {
do {
do {
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l5 > $l2);
if ($t14) { break 1; }
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$l6 = ($l1 + $l5) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t16 = ($l5 !== $l2);
if ($t16) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l4 = 0;
$l3 = $l5;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l1 + $l2) & 0xFFFFFFFF;
$t17 = (($l7 + 4294967295) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) === 47);
if ($t18) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t19 = ($l2 !== $l3);
if ($t19) { continue 1; }
break;
}
$l3 = 0;
break 2;
} while (false);
$l5 = ($l2 - $l4) & 0xFFFFFFFF;
$t20 = ($l5 > $l2);
if ($t20) { break 2; }
$l3 = 1;
$l6 = $l7;
} while (false);
$l4 = 255;
$l1 = ($l2 - $l5) & 0xFFFFFFFF;
$t21 = $l1;
if ($t21 === 0) { break 6; } elseif ($t21 === 1) { break 2; } elseif ($t21 === 2) { break 3; } else { break 5; }
} while (false);
C11770::f11770($l5, $l2, $l2, 1235192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = $l6; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 46);
if ($t23) { break 4; }
break 3;
} while (false);
$t24 = $l6; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 46);
if ($t25) { break 2; }
$l4 = 8;
$t26 = $l6 + 1; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) !== 46);
if ($t27) { break 2; }
break 3;
} while (false);
C11770::f11770($l5, $l2, $l2, 1235208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 9;
} while (false);
$t28 = $l0 + 12; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 8; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l4; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = ($l3 + $l1) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
