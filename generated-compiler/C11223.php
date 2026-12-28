<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11223 {
public static function f11223($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 > 4)) ? (($l4 + 4294967291) & 0xFFFFFFFF) : 3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 8; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 5; } else { break 8; }
} while (false);
C11222::f11222(($l2 + 8) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('g', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
break 7;
} while (false);
C11222::f11222(($l2 + 48) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('g', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
C11222::f11222(($l2 + 40) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('g', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
C11222::f11222(($l2 + 32) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t8 = ($l3 !== 1);
if ($t8) { break 5; }
$t9 = (($l4 & 1) === 0);
if ($t9) { break 5; }
$l3 = 1;
$t10 = $l2 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (((unpack('V', $__astroCompiler_M, $t10)[1]) & 1) === 0);
if ($t11) { break 5; }
$t12 = ($l5 != $l6);
if ($t12) { break 5; }
$t13 = $l2 + 36; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l6 == (unpack('g', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 6; }
break 5;
} while (false);
C11222::f11222(($l2 + 64) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t15 = $l2 + 64; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 68; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('g', $__astroCompiler_M, $t16)[1];
C11222::f11222(($l2 + 56) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t17 = $l2 + 60; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 56; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = (($l3 & (unpack('V', $__astroCompiler_M, $t18)[1])) & 1) ? ((($l5 == (unpack('g', $__astroCompiler_M, $t17)[1]))) ? $l3 : 0) : 0;
break 5;
} while (false);
$l3 = 1;
$l5 = 1.0;
break 4;
} while (false);
C11222::f11222(($l2 + 72) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t19 = $l2 + 76; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('g', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 72; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
break 3;
} while (false);
$t21 = $l1 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l3 === 0);
if ($t22) { break 1; }
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
C11222::f11222(($l2 + 24) & 0xFFFFFFFF, $l4);
$t24 = $l2 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) !== 1);
if ($t25) { break 1; }
$t26 = $l2 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('g', $__astroCompiler_M, $t26)[1];
$l1 = ((__mul32($l3, 12)) + 4294967284) & 0xFFFFFFFF;
$l3 = ($l4 + 12) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t27 = $l1;
if ($t27) { break 1; }
$l3 = 1;
break 4;
} while (false);
C11222::f11222(($l2 + 16) & 0xFFFFFFFF, $l3);
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('V', $__astroCompiler_M, $t28)[1]) !== 1);
if ($t29) { break 2; }
$l1 = ($l1 + 4294967284) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$t30 = $l2 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ((unpack('g', $__astroCompiler_M, $t30)[1]) == $l5);
if ($t31) { continue 1; }
break;
}
} while (false);
$l3 = 0;
} while (false);
$t32 = $l0 + 4; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
__stb($__astroCompiler_M, $t32, pack('g', $t33));
$t34 = $l0; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
