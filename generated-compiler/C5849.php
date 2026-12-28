<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5849 {
public static function f5849($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 20; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 104; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 220; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 224; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 44; $t6 = ($l1 + 204) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 40; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 36; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 32; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l5 = ($l0 + 16) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
do {
do {
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l3 = ord($__astroCompiler_M[$t14]);
$t15 = ($l3 + 4294967250) & 0xFFFFFFFF;
if ($t15 === 0) { break 5; } elseif ($t15 === 1) { break 5; } elseif ($t15 === 2) { break 5; } elseif ($t15 === 3) { break 5; } elseif ($t15 === 4) { break 5; } elseif ($t15 === 5) { continue 6; } elseif ($t15 === 6) { continue 6; } elseif ($t15 === 7) { continue 6; } elseif ($t15 === 8) { continue 6; } elseif ($t15 === 9) { break 5; } elseif ($t15 === 10) { continue 6; } elseif ($t15 === 11) { break 2; } else { break 1; }
} while (false);
$t16 = ($l3 === 255);
if ($t16) { break 6; }
$t17 = ($l3 === 80);
if ($t17) { break 2; }
$t18 = ($l3 === 68);
if ($t18) { break 2; }
$t19 = $l3;
if ($t19) { continue 5; }
do {
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l3 === 0);
if ($t21) { break 1; }
do {
$t22 = $l2 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) !== 4294967295);
if ($t23) { break 1; }
C5843::f5843(($l2 + 20) & 0xFFFFFFFF, $l1);
$t24 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
} while (false);
$t25 = $l0 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 24; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C5397::f5397($l2, $l3, unpack('V', $__astroCompiler_M, $t25)[1], $l4, ($l4 + (((unpack('V', $__astroCompiler_M, $t27)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 2);
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C5815::f5815(unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
$l3 = $t32;
break 4;
} while (false);
$t33 = $l0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C5811::f5811(unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
$l3 = $t35;
break 3;
} while (false);
$t36 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) === 0);
if ($t37) { continue 4; }
$t38 = C5662::f5662($l5, ($l4 + 16) & 0xFFFFFFFF);
$t39 = ($t38 === 0);
if ($t39) { continue 4; }
break 5;
} while (false);
do {
$t40 = $l5; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) === 0);
if ($t41) { break 1; }
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = C5819::f5819(unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1]);
$l3 = $t44;
break 2;
} while (false);
$t45 = $l0; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = C5811::f5811(unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
$l3 = $t47;
} while (false);
C5648::f5648($l1, $l3);
break 3;
} while (false);
$t48 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = unpack('V', $__astroCompiler_M, $t48)[1];
if ($t49) { continue 1; }
break;
}
} while (false);
C5385::f5385(($l2 + 20) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
