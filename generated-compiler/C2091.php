<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2091 {
public static function f2091($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 + 4294967269) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
do {
do {
do {
$t2 = ($l2 + 4294967284) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 9; } elseif ($t2 === 3) { break 3; } else { break 1; }
} while (false);
do {
$t3 = ($l2 + 4294967248) & 0xFFFFFFFF;
if ($t3 === 0) { break 7; } elseif ($t3 === 1) { break 1; } else { break 9; }
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 7; }
break 8;
} while (false);
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = unpack('V', $__astroCompiler_M, $t6)[1];
if ($t7) { break 7; }
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C3170::f3170($l0, $l1, unpack('V', $__astroCompiler_M, $t8)[1]);
break 7;
} while (false);
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = unpack('V', $__astroCompiler_M, $t9)[1];
if ($t10) { break 6; }
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C3166::f3166($l0, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
break 6;
} while (false);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C3032::f3032($l0, $l1, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
return;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l2 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 20; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) !== 6);
if ($t18) { break 4; }
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 27);
if ($t20) { break 4; }
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C3033::f3033($l0, $l1, unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
return;
} while (false);
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = unpack('V', $__astroCompiler_M, $t23)[1];
if ($t24) { break 3; }
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C3169::f3169($l0, $l1, unpack('V', $__astroCompiler_M, $t25)[1]);
break 3;
} while (false);
$t26 = $l0 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = unpack('V', $__astroCompiler_M, $t26)[1];
if ($t27) { break 2; }
$t28 = $l0 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C3161::f3161($l0, $l1, unpack('V', $__astroCompiler_M, $t28)[1]);
break 2;
} while (false);
$t29 = $l0 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C3159::f3159($l0, $l1, unpack('V', $__astroCompiler_M, $t29)[1]);
} while (false);
C2333::f2333($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
