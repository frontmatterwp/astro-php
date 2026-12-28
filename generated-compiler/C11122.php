<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11122 {
public static function f11122($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l4 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 3; }
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l6 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 4; } elseif ($t3 === 3) { break 6; } elseif ($t3 === 4) { break 3; } else { break 1; }
} while (false);
$t4 = $l6; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C10103::f10103(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$l3 = $t6;
break 6;
} while (false);
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = (int)(((unpack('g', $__astroCompiler_M, $t7)[1]) == (unpack('g', $__astroCompiler_M, $t8)[1])));
break 5;
} while (false);
$t9 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$l0 = (($l1 > 4)) ? (($l1 + 4294967291) & 0xFFFFFFFF) : 3;
$t11 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l0 !== ((($l1 > 4)) ? (($l1 + 4294967291) & 0xFFFFFFFF) : 3));
if ($t13) { break 4; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t14 = $l0;
if ($t14 === 0) { break 6; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 3; } elseif ($t14 === 4) { break 4; } elseif ($t14 === 5) { break 8; } elseif ($t14 === 6) { break 5; } elseif ($t14 === 7) { break 6; } elseif ($t14 === 8) { break 6; } elseif ($t14 === 9) { break 7; } else { break 6; }
} while (false);
$t15 = $l2 + 8; $t16 = ($l4 + 4) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 12; $t18 = ($l5 + 4) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = C11191::f11191(($l2 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l3 = $t19;
break 12;
} while (false);
$t20 = $l2 + 8; $t21 = ($l4 + 4) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 12; $t23 = ($l5 + 4) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = C11191::f11191(($l2 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l3 = $t24;
break 11;
} while (false);
$t25 = C11122::f11122($l4, $l5);
$t26 = ($t25 === 0);
if ($t26) { break 10; }
$l0 = ($l4 + 24) & 0xFFFFFFFF;
$l1 = ($l5 + 24) & 0xFFFFFFFF;
$t27 = C11122::f11122(($l4 + 12) & 0xFFFFFFFF, ($l5 + 12) & 0xFFFFFFFF);
$t28 = $t27;
if ($t28) { continue 8; }
break 10;
} while (false);
$t29 = $l4 + 28; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = $l5 + 28; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t29])) !== (ord($__astroCompiler_M[$t30])));
if ($t31) { break 9; }
$l0 = ($l4 + 16) & 0xFFFFFFFF;
$l1 = ($l5 + 16) & 0xFFFFFFFF;
$t32 = C11122::f11122(($l4 + 4) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF);
$t33 = $t32;
if ($t33) { continue 7; }
break 9;
} while (false);
$t34 = C11122::f11122(($l4 + 4) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF);
$t35 = ($t34 === 0);
if ($t35) { break 8; }
break 4;
} while (false);
$l1 = ($l5 + 4) & 0xFFFFFFFF;
$l0 = ($l4 + 4) & 0xFFFFFFFF;
continue 5;
} while (false);
$t36 = $l2 + 8; $t37 = ($l4 + 4) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 12; $t39 = ($l5 + 4) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = C11191::f11191(($l2 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l3 = $t40;
break 6;
} while (false);
$t41 = C11122::f11122(($l4 + 4) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF);
$t42 = ($t41 === 0);
if ($t42) { break 5; }
} while (false);
$l0 = ($l4 + 16) & 0xFFFFFFFF;
$l1 = ($l5 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t43 = C11250::f11250($l6, $l5);
$t44 = ($t43 === 0);
if ($t44) { break 2; }
$t45 = C11250::f11250(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l3 = $t45;
break 2;
} while (false);
$t46 = $l6; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l5; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ((unpack('g', $__astroCompiler_M, $t46)[1]) != (unpack('g', $__astroCompiler_M, $t47)[1]));
if ($t48) { break 1; }
$t49 = C11250::f11250(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l3 = $t49;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
